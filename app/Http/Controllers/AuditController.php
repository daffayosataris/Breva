<?php

namespace App\Http\Controllers;

use OwenIt\Auditing\Models\Audit;
use Inertia\Inertia;

class AuditController extends Controller
{
    public function index()
    {
        // Memberitahu VSCode (Intelephense) bahwa $user ini adalah App\Models\User kita
        /** @var \App\Models\User $user */
        $user = auth()->user();

        // Hanya Super Admin & CEO yang bisa melihat CCTV ini
        if (!$user->hasRole(['Super Admin', 'CEO'])) {
            abort(403, 'Akses ditolak. Ini adalah area rahasia manajemen pusat.');
        }

        // Ambil data log terbaru beserta user yang melakukannya
        $audits = Audit::with('user')->latest()->get()->map(function($audit) {
            $audit->model_name = class_basename($audit->auditable_type);
            return $audit;
        });

        return Inertia::render('Audits/Index', [
            'audits' => $audits
        ]);
    }
}