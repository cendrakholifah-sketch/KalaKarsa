<?php

namespace App\Http\Controllers;

use App\Models\Proker;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $members = User::select('id', 'name', 'email', 'role', 'division')->orderBy('role')->get();

        return view('workspace', [
            'user' => $user,
            'members' => $members,
        ]);
    }

    public function exportProkersCsv()
    {
        $prokers = Proker::orderBy('start_date')->get();
        $filename = 'timeline-kepengurusan-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($prokers) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['Program Kerja', 'Divisi', 'Penanggung Jawab', 'Periode', 'Tanggal Mulai', 'Tanggal Selesai', 'Status', 'Progress (%)', 'Keterangan']);

            foreach ($prokers as $p) {
                fputcsv($handle, [
                    $p->title,
                    $p->division,
                    $p->pic_name,
                    $p->period,
                    $p->start_date->format('Y-m-d'),
                    $p->end_date->format('Y-m-d'),
                    ucfirst($p->status),
                    $p->progress,
                    $p->description ?? '',
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function printProkers()
    {
        $prokers = Proker::orderBy('start_date')->get();
        return view('prokers-print', [
            'prokers' => $prokers,
            'printedAt' => now()->translatedFormat('d F Y H:i'),
        ]);
    }
}
