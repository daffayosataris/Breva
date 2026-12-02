<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $isSuperAdmin = $user->hasRole(['Super Admin', 'CEO']);
        $branchId = $user->branch_id;

        // 1. Data Statistik Atas
        $queryTransactions = Transaction::query();
        if (!$isSuperAdmin) {
            $queryTransactions->where('branch_id', $branchId);
        }

        $totalIncome = (clone $queryTransactions)->sum('total_amount');
        $totalTransactions = (clone $queryTransactions)->count();
        $activeBranches = Branch::where('is_active', true)->count();
        $totalEmployees = User::count();

        // 2. Data Grafik Pendapatan 7 Hari Terakhir
        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->translatedFormat('d M');

            $dailyIncome = Transaction::whereDate('created_at', $date);
            if (!$isSuperAdmin) {
                $dailyIncome->where('branch_id', $branchId);
            }
            $chartData[] = $dailyIncome->sum('total_amount');
        }

        // 3. Transaksi Terbaru (5 Teratas)
        $recentTransactions = (clone $queryTransactions)
            ->with(['branch', 'cashier'])
            ->latest()
            ->take(5)
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalIncome' => $totalIncome,
                'totalTransactions' => $totalTransactions,
                'activeBranches' => $activeBranches,
                'totalEmployees' => $totalEmployees,
            ],
            'chart' => [
                'labels' => $chartLabels,
                'data' => $chartData,
            ],
            'recentTransactions' => $recentTransactions,
        ]);
    }
}