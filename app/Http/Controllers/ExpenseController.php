<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    public function index()
    {
        $branch = auth()->user()->branch;
        
        if (!$branch) {
            abort(403, 'Akses ditolak. Fitur ini khusus operasional cabang.');
        }

        // Ambil data pengeluaran cabang ini
        $expenses = Expense::with('user')
            ->where('branch_id', $branch->id)
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // Hitung total PEMASUKAN hari ini dari POS
        $incomeToday = Transaction::where('branch_id', $branch->id)
            ->whereDate('created_at', Carbon::today())
            ->sum('total_amount');

        // Hitung total PENGELUARAN hari ini
        $expenseToday = Expense::where('branch_id', $branch->id)
            ->whereDate('date', Carbon::today())
            ->sum('amount');

        return Inertia::render('Expenses/Index', [
            'expenses' => $expenses,
            'incomeToday' => $incomeToday,
            'expenseToday' => $expenseToday,
            'branch' => $branch
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        Expense::create([
            'branch_id' => auth()->user()->branch_id,
            'user_id' => auth()->id(),
            'description' => $request->description,
            'amount' => $request->amount,
            'date' => $request->date,
        ]);

        return redirect()->back();
    }

    public function destroy(Expense $expense)
    {
        // Pastikan hanya bisa menghapus pengeluaran cabangnya sendiri
        if ($expense->branch_id === auth()->user()->branch_id) {
            $expense->delete();
        }
        return redirect()->back();
    }
}