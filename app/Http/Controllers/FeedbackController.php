<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Inertia\Inertia;

class FeedbackController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $query = Feedback::with('branch')->latest();

        if (!$user->hasRole(['Super Admin', 'CEO'])) {
            $query->where('branch_id', $user->branch_id);
        }

        return Inertia::render('Feedbacks/Index', [
            'feedbacks' => $query->get()
        ]);
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();
        return redirect()->back();
    }
}