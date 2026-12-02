<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReservationController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $query = Reservation::with('branch')->latest();

        // Jika bukan pusat, filter berdasarkan cabang admin tersebut
        if (!$user->hasRole(['Super Admin', 'CEO'])) {
            $query->where('branch_id', $user->branch_id);
        }

        return Inertia::render('Reservations/Index', [
            'reservations' => $query->get()
        ]);
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected'
        ]);

        $reservation->update(['status' => $request->status]);
        return redirect()->back();
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->back();
    }
}