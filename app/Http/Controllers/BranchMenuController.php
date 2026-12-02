<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class BranchMenuController extends Controller
{
    public function index()
    {
        $branch = auth()->user()->branch;
        
        // Pastikan user punya cabang (Admin Cabang / Kasir)
        if (!$branch) {
            abort(403, 'Halaman ini hanya untuk operasional cabang.');
        }

        // Ambil menu global, lalu gabungkan dengan status ketersediaan di cabang ini
        $menus = Menu::where('is_active', true)->orderBy('category')->get()->map(function ($menu) use ($branch) {
            $pivot = DB::table('branch_menu')
                ->where('branch_id', $branch->id)
                ->where('menu_id', $menu->id)
                ->first();
            
            // Jika belum ada di pivot, anggap tersedia (true)
            $menu->is_available = $pivot ? (bool) $pivot->is_available : true; 
            return $menu;
        });

        return Inertia::render('BranchMenus/Index', [
            'menus' => $menus,
            'branchName' => $branch->name
        ]);
    }

    public function toggle(Request $request)
    {
        $branch = auth()->user()->branch;
        
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'is_available' => 'required|boolean'
        ]);

        // Update atau Masukkan data ke tabel pivot
        $branch->menus()->syncWithoutDetaching([
            $request->menu_id => ['is_available' => $request->is_available]
        ]);

        return redirect()->back();
    }
}