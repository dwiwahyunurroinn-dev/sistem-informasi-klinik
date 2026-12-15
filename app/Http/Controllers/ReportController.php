<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal awal.',
        ]);

        $startDate = $validated['start_date'] ?? now()->startOfMonth()->toDateString();
        $endDate = $validated['end_date'] ?? today()->toDateString();

        $baseQuery = Registration::query()
            ->whereBetween('registration_date', [$startDate, $endDate]);

        $statusCounts = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $registrations = (clone $baseQuery)
            ->with(['patient', 'doctor', 'queue'])
            ->orderByDesc('registration_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalPendaftaran' => (clone $baseQuery)->count(),
            'jumlahMenunggu' => (int) ($statusCounts['waiting'] ?? 0),
            'jumlahDiperiksa' => (int) ($statusCounts['in_progress'] ?? 0),
            'jumlahSelesai' => (int) ($statusCounts['completed'] ?? 0)
                + (int) ($statusCounts['done'] ?? 0),
            'jumlahDibatalkan' => (int) ($statusCounts['cancelled'] ?? 0),
            'registrations' => $registrations,
        ]);
    }
}
