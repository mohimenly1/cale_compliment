<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Inertia\Inertia;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // جلب جميع الشكاوى، الأحدث أولاً
        $complaints = Complaint::latest()->get();

        // حساب الإحصائيات
        $stats = [
            'total' => $complaints->count(),
            'new' => $complaints->where('status', 'new')->count(),
            'in_progress' => $complaints->where('status', 'in_progress')->count(),
            'resolved' => $complaints->where('status', 'resolved')->count(),
            'weekly' => $complaints->where('created_at', '>=', now()->subWeek())->count(),
            'monthly' => $complaints->where('created_at', '>=', now()->subMonth())->count(),
        ];

        return Inertia::render('Dashboard', [
            'complaints' => $complaints,
            'stats' => $stats,
        ]);
    }
}
