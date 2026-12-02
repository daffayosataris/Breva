<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $branch = auth()->user()->branch;
        
        if (!$branch) {
            abort(403, 'Akses Kasir hanya untuk akun yang terdaftar di Cabang.');
        }

        // Hanya ambil menu yang AKTIF secara global, lalu cek ketersediaan di cabang
        $menus = Menu::where('is_active', true)->get()->filter(function ($menu) use ($branch) {
            $pivot = DB::table('branch_menu')
                ->where('branch_id', $branch->id)
                ->where('menu_id', $menu->id)
                ->first();
            
            // Tampilkan jika tidak ada di pivot (default true) ATAU jika is_available = 1
            return $pivot ? $pivot->is_available : true;
        })->values(); // Reset urutan array untuk Vue

        return Inertia::render('Pos/Index', [
            'menus' => $menus,
            'branch' => $branch
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'cart' => 'required|array|min:1',
            'cart.*.id' => 'required|exists:menus,id',
            'cart.*.qty' => 'required|integer|min:1',
            'cart.*.price' => 'required|integer',
            'payment_method' => 'required|string',
            'pay_amount' => 'required|integer|min:0',
        ]);

        $user = auth()->user();
        $branch = $user->branch;

        // Validasi uang cukup
        $totalAmount = collect($request->cart)->sum(fn($item) => $item['price'] * $item['qty']);
        if ($request->pay_amount < $totalAmount) {
            return back()->withErrors(['pay_amount' => 'Uang pembayaran kurang dari total belanja!']);
        }

        DB::beginTransaction();
        try {
            // Buat Invoice No (Contoh: INV-AETHER-170326-001)
            $invoiceNo = 'INV-' . strtoupper(substr(str_replace(' ', '', $branch->name), 0, 5)) . '-' . date('ymdHis');

            $transaction = Transaction::create([
                'invoice_no' => $invoiceNo,
                'branch_id' => $branch->id,
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'pay_amount' => $request->pay_amount,
                'return_amount' => $request->pay_amount - $totalAmount,
                'payment_method' => $request->payment_method,
            ]);

            foreach ($request->cart as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'menu_id' => $item['id'],
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);
            }

            DB::commit();
            return redirect()->route('pos.index')->with('success', 'Transaksi Berhasil! Invoice: ' . $invoiceNo);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal memproses transaksi.']);
        }
    }
}