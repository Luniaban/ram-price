<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    /**
     * Menyimpan masukan / sapaan pengunjung dari form Hubungi Kami ke database.
     * Status otomatis diset ke 'pending' untuk dimoderasi oleh administrator.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'topic' => ['required', 'string', 'in:sapa,masukan'],
            'message' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Isi email dengan format yang benar, misalnya nama@contoh.com.',
            'topic.required' => 'Pilih jenis pesan.',
            'topic.in' => 'Jenis pesan tidak valid.',
            'message.required' => 'Tulis pesan Anda sebelum mengirim.',
            'message.min' => 'Pesan terlalu singkat (minimal 3 karakter).',
            'message.max' => 'Pesan maksimal 2000 karakter.',
        ]);

        $name = trim((string) ($validated['name'] ?? ''));
        if ($name === '') {
            $name = 'Pengunjung RAM Prince';
        }

        $feedback = Feedback::create([
            'name' => $name,
            'email' => strtolower(trim($validated['email'])),
            'type' => $validated['topic'],
            'message' => trim($validated['message']),
            'status' => Feedback::STATUS_PENDING,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $feedback->type === Feedback::TYPE_MASUKAN
                    ? 'Masukan Anda telah diterima dan menunggu peninjauan administrator sebelum tampil di testimoni.'
                    : 'Pesan sapaan Anda telah diterima. Terima kasih sudah menghubungi kami.',
                'id' => $feedback->id,
            ], 201);
        }

        return back()->with('contact_success', 'Pesan diterima. Terima kasih sudah menghubungi kami.');
    }
}
