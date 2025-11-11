<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AssistanceRequest;
use App\Models\Announcement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            // Admin Dashboard Statistics
            $stats = [
                'total_requests' => AssistanceRequest::count(),
                'pending_requests' => AssistanceRequest::where('status', 'Pending')->count(),
                'in_progress_requests' => AssistanceRequest::where('status', 'In Progress')->count(),
                'completed_requests' => AssistanceRequest::where('status', 'Completed')->count(),
                'rejected_requests' => AssistanceRequest::where('status', 'Rejected')->count(),
                'total_residents' => User::where('role', 'resident')->count(),
                'total_admins' => User::where('role', 'admin')->count(),
                'total_announcements' => Announcement::count(),
            ];

            // Requests by category
            $requestsByCategory = AssistanceRequest::selectRaw('category, count(*) as count')
                ->groupBy('category')
                ->orderByDesc('count')
                ->limit(5)
                ->get();

            // Recent requests
            $recentRequests = AssistanceRequest::with('user')
                ->latest()
                ->limit(10)
                ->get();

            // Monthly requests (last 6 months)
            $monthlyRequests = AssistanceRequest::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, count(*) as count')
                ->where('created_at', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            return view('dashboard', compact('stats', 'requestsByCategory', 'recentRequests', 'monthlyRequests'));
        } else {
            // Resident Dashboard
            $userRequests = AssistanceRequest::where('user_id', $user->id)
                ->latest()
                ->get();

            $stats = [
                'total_requests' => $userRequests->count(),
                'pending_requests' => $userRequests->where('status', 'Pending')->count(),
                'in_progress_requests' => $userRequests->where('status', 'In Progress')->count(),
                'completed_requests' => $userRequests->where('status', 'Completed')->count(),
            ];

            $recentAnnouncements = Announcement::with('postedBy')
                ->latest()
                ->limit(5)
                ->get();

            return view('dashboard', compact('stats', 'userRequests', 'recentAnnouncements'));
        }
    }
}
