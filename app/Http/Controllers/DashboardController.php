<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Poli;
use App\Models\Registration;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $jumlahPasien = Patient::count();
        $jumlahDokter = Doctor::where('is_active', true)->count();

        $pendaftaranHariIni = Registration::whereDate(
            'registration_date',
            today()
        )->count();

        $antreanMenunggu = Queue::where('status', 'waiting')
            ->whereDate('created_at', today())
            ->count();

        $pendaftaranTerbaru = Registration::with([
            'patient',
            'doctor',
            'queue',
        ])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', [
            'jumlahPasien' => $jumlahPasien,
            'jumlahDokter' => $jumlahDokter,
            'jumlahPoli' => Poli::count(),
            'pendaftaranHariIni' => $pendaftaranHariIni,
            'antreanMenunggu' => $antreanMenunggu,
            'pendaftaranTerbaru' => $pendaftaranTerbaru,
        ]);
    }
}
