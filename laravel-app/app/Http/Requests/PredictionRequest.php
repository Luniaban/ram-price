<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;

/**
 * Form Request Validasi Spesifikasi Prediksi RAM (PredictionRequest).
 *
 * Mengamankan endpoint inferensi /prediction/predict dengan validasi ketat:
 * 1. Memeriksa keberadaan 8 fitur wajib yang dibutuhkan oleh Scikit-Learn pipeline.
 * 2. Memastikan nilai kategorikal hanya berasal dari domain nilai whitelist resmi.
 * 3. Membatasi rentang numerik realistis untuk kapasitas (1 - 2048 GB) dan kecepatan bus (800 - 12000 MHz).
 * 4. Menyediakan pesan kegagalan dalam Bahasa Indonesia yang informatif.
 * 5. Mengembalikan respon JSON 422 unprocessable entity secara konsisten untuk request AJAX/Fetch.
 */
class PredictionRequest extends FormRequest
{
    /**
     * Menentukan otorisasi akses request.
     * Aplikasi ini adalah portfolio publik, sehingga seluruh pengunjung memiliki hak akses (tanpa login).
     *
     * @return bool True (akses diizinkan secara terbuka).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Mendefinisikan aturan validasi (validation rules) untuk 8 parameter input hardware.
     *
     * @return array Daftar aturan validasi.
     */
    public function rules(): array
    {
        return [
            // 1. Generasi RAM (hanya DDR4 atau DDR5 yang dilatih pada model)
            'ram_generation' => ['required', 'string', 'in:DDR4,DDR5'],

            // 2. Merek RAM (harus termasuk dalam 15 kategori grup merek yang dikenali model)
            'brand_group' => [
                'required',
                'string',
                'in:A-Tech,BytecRAM,Corsair,Crucial,G.Skill,Generik,Kingston,Lainnya,Micron,OWC,Patriot,RigidRAM,SK hynix,Samsung,TeamGroup'
            ],

            // 3. Kondisi fisik barang (4 tier pasar)
            'condition_group' => ['required', 'string', 'in:Baru,Bekas,Open box,Refurbished'],

            // 4. Kapasitas total memori dalam Gigabyte (GB)
            'capacity_gb' => ['required', 'numeric', 'min:1', 'max:2048'],

            // 5. Kecepatan transfer bus data dalam Megahertz (MHz)
            'bus_speed_mhz' => ['required', 'numeric', 'min:800', 'max:12000'],

            // 6. Konfigurasi modul (keping tunggal atau kit dua keping)
            'unit_type' => ['required', 'string', 'in:Kit (2 keping),Single'],

            // 7. Faktor bentuk perangkat (Desktop UDIMM, Laptop SODIMM, atau Server RDIMM)
            'form_factor' => ['required', 'string', 'in:Desktop (UDIMM),Laptop (SODIMM),Server (RDIMM)'],

            // 8. Error-correcting code flag (opsional, biner 0 atau 1)
            'is_ecc' => ['nullable'],

            // Parameter tambahan: Kurs konversi rujukan USD ke IDR
            'kurs_idr' => ['nullable', 'numeric', 'min:1000', 'max:100000'],
        ];
    }

    /**
     * Pesan kesalahan validasi dalam Bahasa Indonesia yang ramah pengguna.
     *
     * @return array Kamus pesan validasi.
     */
    public function messages(): array
    {
        return [
            'ram_generation.required' => 'Generasi RAM wajib dipilih.',
            'ram_generation.in' => 'Generasi RAM harus DDR4 atau DDR5.',
            'brand_group.required' => 'Merek RAM wajib dipilih.',
            'brand_group.in' => 'Merek RAM yang dipilih tidak dikenali oleh model.',
            'condition_group.required' => 'Kondisi barang wajib dipilih.',
            'condition_group.in' => 'Kondisi barang harus Baru, Bekas, Open box, atau Refurbished.',
            'capacity_gb.required' => 'Kapasitas RAM wajib diisi.',
            'capacity_gb.numeric' => 'Kapasitas RAM harus berupa angka numerik.',
            'capacity_gb.min' => 'Kapasitas RAM minimal 1 GB.',
            'capacity_gb.max' => 'Kapasitas RAM maksimal 2048 GB.',
            'bus_speed_mhz.required' => 'Kecepatan bus wajib diisi.',
            'bus_speed_mhz.numeric' => 'Kecepatan bus harus berupa angka numerik MHz.',
            'bus_speed_mhz.min' => 'Kecepatan bus minimal 800 MHz.',
            'bus_speed_mhz.max' => 'Kecepatan bus maksimal 12000 MHz.',
            'unit_type.required' => 'Konfigurasi unit wajib dipilih.',
            'unit_type.in' => 'Konfigurasi unit harus Single atau Kit (2 keping).',
            'form_factor.required' => 'Tipe perangkat (form factor) wajib dipilih.',
            'form_factor.in' => 'Tipe perangkat harus Desktop (UDIMM), Laptop (SODIMM), atau Server (RDIMM).',
            'kurs_idr.numeric' => 'Kurs IDR harus berupa angka numerik.',
            'kurs_idr.min' => 'Kurs IDR minimal Rp 1.000.',
            'kurs_idr.max' => 'Kurs IDR maksimal Rp 100.000.',
        ];
    }

    /**
     * Menangani kegagalan validasi secara khusus untuk request berbasis AJAX/JSON.
     * Mengembalikan respon HTTP 422 Unprocessable Entity berformat JSON terstruktur.
     */
    protected function failedValidation(Validator $validator)
    {
        if ($this->expectsJson() || $this->isXmlHttpRequest()) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'error' => 'Validation Error',
                    'message' => 'Spesifikasi RAM yang dimasukkan tidak valid.',
                    'details' => $validator->errors()->all(),
                    'errors' => $validator->errors()->toArray(),
                    'fields' => $validator->errors()->toArray(),
                ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY)
            );
        }

        parent::failedValidation($validator);
    }
}
