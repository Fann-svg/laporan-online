<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $stats = [
                'total' => Report::count(),
                'menunggu' => Report::where('status', Report::STATUS_MENUNGGU)->count(),
                'diproses' => Report::where('status', Report::STATUS_DIPROSES)->count(),
                'selesai' => Report::where('status', Report::STATUS_SELESAI)->count(),
            ];

            $recentReports = Report::with(['user', 'category'])
                ->latest()
                ->take(5)
                ->get();

            return view('admin.dashboard', compact('stats', 'recentReports'));
        }

        $stats = [
            'total' => $user->reports()->count(),
            'diproses' => $user->reports()
                ->whereIn('status', [Report::STATUS_MENUNGGU, Report::STATUS_DIPROSES])
                ->count(),
            'selesai' => $user->reports()
                ->where('status', Report::STATUS_SELESAI)
                ->count(),
        ];

        $recentReports = $user->reports()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('masyarakat.dashboard', compact('stats', 'recentReports'));
    }
}
