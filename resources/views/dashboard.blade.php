@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h2 class="h5 fw-bold mb-1">Selamat datang di Sistem Informasi Klinik</h2>
        <p class="text-secondary mb-0">
            Ringkasan data dan aktivitas pelayanan klinik.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 border-start border-primary border-4 mb-0">
                <div class="card-body">
                    <div class="text-secondary small">Total Pasien</div>
                    <div class="fs-2 fw-bold">{{ $jumlahPasien }}</div>
                    <a href="{{ route('pasien.index') }}" class="small">Lihat data pasien</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 border-start border-success border-4 mb-0">
                <div class="card-body">
                    <div class="text-secondary small">Dokter Aktif</div>
                    <div class="fs-2 fw-bold">{{ $jumlahDokter }}</div>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('dokter.index') }}" class="small">Lihat data dokter</a>
                    @else
                        <span class="small text-secondary">Dokter tersedia</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 border-start border-info border-4 mb-0">
                <div class="card-body">
                    <div class="text-secondary small">Pendaftaran Hari Ini</div>
                    <div class="fs-2 fw-bold">{{ $pendaftaranHariIni }}</div>
                    <a href="{{ route('pendaftaran.index') }}" class="small">Lihat pendaftaran</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 border-start border-warning border-4 mb-0">
                <div class="card-body">
                    <div class="text-secondary small">Antrean Menunggu Hari Ini</div>
                    <div class="fs-2 fw-bold">{{ $antreanMenunggu }}</div>
                    <a href="{{ route('pendaftaran.index') }}" class="small">Kelola antrean</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-0">
        <div class="card-header bg-white">
            <h2 class="h5 fw-bold mb-0">5 Pendaftaran Terbaru</h2>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>No. Antrean</th>
                            <th>Tanggal</th>
                            <th>Nama Pasien</th>
                            <th>Dokter</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendaftaranTerbaru as $pendaftaran)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>
                                <td>
                                    {{ $pendaftaran->queue?->queue_number ?? '-' }}
                                </td>
                                <td>
                                    {{ $pendaftaran->registration_date?->format('d-m-Y') ?? '-' }}
                                </td>
                                <td>{{ $pendaftaran->patient?->name ?? '-' }}</td>
                                <td>{{ $pendaftaran->doctor?->name ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $pendaftaran->statusBadge() }}">
                                        {{ $pendaftaran->statusLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">
                                    Belum ada data pendaftaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white text-end">
            <a href="{{ route('pendaftaran.index') }}" class="btn btn-sm btn-outline-primary">
                Lihat Semua Pendaftaran
            </a>
        </div>
    </div>
@endsection
