@extends('layouts.app')

@section('title', 'Laporan Pendaftaran')

@section('content')
    <div class="mb-4">
        <h2 class="h5 fw-bold">Laporan Pendaftaran Pasien</h2>
        <p class="text-secondary mb-0">
            Laporan berdasarkan periode tanggal pendaftaran.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title fw-bold">Filter Periode</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('laporan.pendaftaran.index') }}"
                  method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">
                            Tanggal Awal
                        </label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               class="form-control"
                               value="{{ $startDate }}">
                    </div>

                    <div class="col-md-4">
                        <label for="end_date" class="form-label">
                            Tanggal Akhir
                        </label>
                        <input type="date"
                               id="end_date"
                               name="end_date"
                               class="form-control"
                               value="{{ $endDate }}">
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Terapkan Filter
                        </button>

                        <a href="{{ route('laporan.pendaftaran.index') }}"
                           class="btn btn-outline-secondary">
                            Reset Filter
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="text-secondary small">Total Pendaftaran</div>
                    <div class="fs-3 fw-bold">{{ $totalData }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="text-secondary small">Menunggu</div>
                    <div class="fs-3 fw-bold">
                        {{ $ringkasanStatus['waiting'] ?? 0 }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="text-secondary small">Sedang Diperiksa</div>
                    <div class="fs-3 fw-bold">
                        {{ $ringkasanStatus['in_progress'] ?? 0 }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="text-secondary small">Selesai</div>
                    <div class="fs-3 fw-bold">
                        {{ ($ringkasanStatus['completed'] ?? 0) + ($ringkasanStatus['done'] ?? 0) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="text-secondary small">Dibatalkan</div>
                    <div class="fs-3 fw-bold">
                        {{ $ringkasanStatus['cancelled'] ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title fw-bold">Data Laporan Pendaftaran</h3>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Nomor Antrean</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registrations as $registration)
                            <tr>
                                <td>{{ $registrations->firstItem() + $loop->index }}</td>
                                <td>
                                    {{ $registration->registration_date?->format('d-m-Y') ?? '-' }}
                                </td>
                                <td>
                                    {{ $registration->queue?->queue_number ?? '-' }}
                                </td>
                                <td>{{ $registration->patient?->name ?? '-' }}</td>
                                <td>{{ $registration->doctor?->name ?? '-' }}</td>
                                <td>{{ $registration->complaint ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $registration->statusBadge() }}">
                                        {{ $registration->statusLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">
                                    Tidak ada data pendaftaran pada periode tersebut.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            <div class="d-flex justify-content-end">
                {{ $registrations->links() }}
            </div>
        </div>
    </div>
@endsection
