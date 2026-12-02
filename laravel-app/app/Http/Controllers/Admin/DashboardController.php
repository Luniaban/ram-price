<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Feedback::count(),
            'pending' => Feedback::pending()->count(),
            'approved' => Feedback::approved()->count(),
            'rejected' => Feedback::rejected()->count(),
            'published_testimonials' => Feedback::publishedTestimonials()->count(),
        ];

        $recentFeedbacks = Feedback::latest()->take(6)->get();

        $recentActivities = Feedback::with('reviewer')
            ->whereNotNull('reviewed_at')
            ->latest('reviewed_at')
            ->take(6)
            ->get();

        return view('admin.dashboard.index', [
            'pageTitle' => 'Dashboard Overview',
            'stats' => $stats,
            'recentFeedbacks' => $recentFeedbacks,
            'recentActivities' => $recentActivities,
        ]);
    }
}
