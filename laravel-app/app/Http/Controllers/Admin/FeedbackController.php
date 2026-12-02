<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $query = Feedback::query();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $status = $request->query('status');
        if (in_array($status, [Feedback::STATUS_PENDING, Feedback::STATUS_APPROVED, Feedback::STATUS_REJECTED], true)) {
            $query->where('status', $status);
        }

        $type = $request->query('type');
        if (in_array($type, [Feedback::TYPE_SAPA, Feedback::TYPE_MASUKAN], true)) {
            $query->where('type', $type);
        }

        $sort = $request->query('sort') === 'asc' ? 'asc' : 'desc';
        $query->orderBy('created_at', $sort);

        $feedbacks = $query->paginate(10)->withQueryString();

        return view('admin.feedbacks.index', [
            'pageTitle' => 'Feedback & Masukan',
            'feedbacks' => $feedbacks,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'type' => $type,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(Feedback $feedback): View
    {
        $feedback->load('reviewer');

        return view('admin.feedbacks.show', [
            'pageTitle' => 'Detail Masukan',
            'feedback' => $feedback,
        ]);
    }

    public function approve(Feedback $feedback): RedirectResponse
    {
        $feedback->update([
            'status' => Feedback::STATUS_APPROVED,
            'reviewed_by' => Auth::guard('admin')->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Masukan berhasil disetujui.');
    }

    public function reject(Feedback $feedback): RedirectResponse
    {
        $feedback->update([
            'status' => Feedback::STATUS_REJECTED,
            'reviewed_by' => Auth::guard('admin')->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Masukan telah ditolak dan tidak akan tampil di halaman publik.');
    }

    public function destroy(Feedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return redirect()->route('admin.feedbacks.index')
            ->with('success', 'Data masukan berhasil dihapus.');
    }
}
