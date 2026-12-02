<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Menu;
use App\Models\Reservation;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

class LandingController extends Controller
{
    public function index()
    {
        $branches = Branch::where('is_active', true)->get();
        $menus = Menu::where('is_active', true)->get()->groupBy('category');

        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'branches' => $branches,
            'menus' => $menus,
        ]);
    }

    public function storeReservation(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'reservation_time' => 'required|date',
            'guest_count' => 'required|integer|min:1',
            'special_request' => 'nullable|string',
        ]);

        Reservation::create($request->all());
        return redirect()->back()->with('success', 'Reservasi berhasil dikirim! Tim kami akan menghubungi Anda.');
    }

    public function storeFeedback(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'customer_name' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string',
        ]);

        Feedback::create($request->all());
        return redirect()->back()->with('success', 'Terima kasih atas ulasan Anda! Ini sangat berarti bagi kami.');
    }
}