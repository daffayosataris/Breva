<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BranchController extends Controller
{
    public function index()
    {
        // Menampilkan halaman Vue dengan membawa semua data cabang
        return Inertia::render('Branches/Index', [
            'branches' => Branch::orderBy('id', 'asc')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        Branch::create($request->all());

        return redirect()->back(); // Inertia akan otomatis me-refresh data tanpa reload page
    }

    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $branch->update($request->all());

        return redirect()->back();
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->back();
    }
}