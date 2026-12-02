<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index()
    {
        // Memberitahu VSCode (Intelephense) bahwa $user ini adalah App\Models\User kita
        /** @var \App\Models\User $user */
        $user = auth()->user();

        // Pastikan hanya Super Admin atau CEO yang bisa mengakses
        if (!$user->hasRole(['Super Admin', 'CEO'])) {
            abort(403, 'Akses ditolak. Halaman ini khusus Manajemen Pusat.');
        }

        // Ambil semua cabang beserta total pemasukan dan pengeluarannya
        $branches = Branch::withSum('transactions as total_income', 'total_amount')
            ->withSum('expenses as total_expense', 'amount')
            ->get()->map(function ($branch) {
                // Jika null (belum ada transaksi), ubah jadi 0
                $branch->total_income = $branch->total_income ?? 0;
                $branch->total_expense = $branch->total_expense ?? 0;
                $branch->net_profit = $branch->total_income - $branch->total_expense;
                return $branch;
            });

        // Hitung Total Global
        $globalIncome = $branches->sum('total_income');
        $globalExpense = $branches->sum('total_expense');
        $globalNetProfit = $globalIncome - $globalExpense;

        return Inertia::render('Reports/Index', [
            'branches' => $branches,
            'globalIncome' => $globalIncome,
            'globalExpense' => $globalExpense,
            'globalNetProfit' => $globalNetProfit
        ]);
    }
}