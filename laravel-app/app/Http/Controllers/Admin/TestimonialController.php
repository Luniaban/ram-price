<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        $query = Feedback::publishedTestimonials()->with('reviewer');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $testimonials = $query->paginate(10)->withQueryString();

        return view('admin.testimonials.index', [
            'pageTitle' => 'Manajemen Testimoni',
            'testimonials' => $testimonials,
            'search' => $search,
        ]);
    }

    public function hide(Feedback $feedback): RedirectResponse
    {
        $feedback->update([
            'status' => Feedback::STATUS_REJECTED,
            'reviewed_by' => Auth::guard('admin')->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Testimoni disembunyikan dari halaman beranda.');
    }

    public function destroy(Feedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }
}
