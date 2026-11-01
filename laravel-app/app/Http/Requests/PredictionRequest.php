<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;

class PredictionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * All predictions are public without authentication.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'ram_generation' => ['required', 'string', 'in:DDR4,DDR5'],
            'brand_group' => [
                'required',
                'string',
                'in:A-Tech,BytecRAM,Corsair,Crucial,G.Skill,Generik,Kingston,Lainnya,Micron,OWC,Patriot,RigidRAM,SK hynix,Samsung,TeamGroup'
            ],
            'condition_group' => ['required', 'string', 'in:Baru,Bekas,Open box,Refurbished'],
            'capacity_gb' => ['required', 'numeric', 'min:1', 'max:2048'],
            'bus_speed_mhz' => ['required', 'numeric', 'min:800', 'max:12000'],
            'unit_type' => ['required', 'string', 'in:Kit (2 keping),Single'],
            'form_factor' => ['required', 'string', 'in:Desktop (UDIMM),Laptop (SODIMM),Server (RDIMM)'],
            'is_ecc' => ['nullable'],
            'kurs_idr' => ['nullable', 'numeric', 'min:1000', 'max:100000'],
        ];
    }

    /**
     * Custom validation error messages in Indonesian.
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
     * Handle failed validation for AJAX / JSON requests.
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
