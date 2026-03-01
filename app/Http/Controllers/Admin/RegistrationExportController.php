<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Response;

class RegistrationExportController extends Controller
{
    public function export(): Response
    {
        $rows = Registration::query()
            ->with(['event', 'children'])
            ->whereNull('parent_registration_id')
            ->orderByDesc('registered_at')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="registrations.csv"',
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');

            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($out, [
                'Événement',
                'Nom',
                'Email',
                'Statut',
                'Présent',
                'Participants',
                'Contraintes alimentaires',
                'Inscrit le',
            ], ';');

            foreach ($rows as $r) {
                $participants = 1 + $r->children()->count();

                fputcsv($out, [
                    $r->event?->title,
                    $r->guest_name,
                    $r->guest_email,
                    $r->status,
                    $r->is_attending ? 'Oui' : 'Non',
                    $participants,
                    $r->dietary_info,
                    optional($r->registered_at)?->format('d/m/Y H:i'),
                ], ';');
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}