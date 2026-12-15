@extends('layouts.app')

@section('title', 'Laporan Pendaftaran')

@section('content')
    <div class="mb-4">
        <h2 class="h5 fw-bold mb-1">Laporan Pendaftaran Pasien</h2>
        <p class="text-secondary mb-0">
            Ringkasan dan daftar pendaftaran berdasarkan periode tanggal.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali tanggal laporan:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="h6 fw-bold mb-0">Filter Periode Laporan</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('laporan.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Tanggal Awal</label>
                        <input type="date" id="start_date" name="start_date"
                            class="form-control" value="{{ $startDate }}" required>
                    </div>

                    <div class="col-md-4">
                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                        <input type="date" id="end_date" name="end_date"
                            class="form-control" value="{{ $endDate }}" required>
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Tampilkan Laporan
                        </button>
                        <a href="{{ route('laporan.index') }}"
                            class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="mb-3">
        <h3 class="h6 fw-bold mb-1">Ringkasan Status Pendaftaran</h3>
        <p class="small text-secondary mb-0">
            Periode {{ \Carbon\Carbon::parse($startDate)->format('d-m-Y') }}
            sampai {{ \Carbon\Carbon::parse($endDate)->format('d-m-Y') }}
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl">
            <div class="card h-100 mb-0 border-start border-primary border-4">
                <div class="card-body">
                    <div class="small text-secondary">Total</div>
                    <div class="fs-3 fw-bold">{{ $totalPendaftaran }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl">
            <div class="card h-100 mb-0 border-start border-warning border-4">
                <div class="card-body">
                    <div class="small text-secondary">Menunggu</div>
                    <div class="fs-3 fw-bold">{{ $jumlahMenunggu }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl">
            <div class="card h-100 mb-0 border-start border-info border-4">
                <div class="card-body">
                    <div class="small text-secondary">Sedang Diperiksa</div>
                    <div class="fs-3 fw-bold">{{ $jumlahDiperiksa }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl">
            <div class="card h-100 mb-0 border-start border-success border-4">
                <div class="card-body">
                    <div class="small text-secondary">Selesai</div>
                    <div class="fs-3 fw-bold">{{ $jumlahSelesai }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl">
            <div class="card h-100 mb-0 border-start border-danger border-4">
                <div class="card-body">
                    <div class="small text-secondary">Dibatalkan</div>
                    <div class="fs-3 fw-bold">{{ $jumlahDibatalkan }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-0">
        <div class="card-header">
            <h3 class="h6 fw-bold mb-0">Data Pendaftaran</h3>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>No. Antrean</th>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registrations as $registration)
                            <tr>
                                <td class="ps-3">
                                    {{ $registrations->firstItem() + $loop->index }}
                                </td>
                                <td>{{ $registration->queue?->queue_number ?? '-' }}</td>
                                <td>
                                    {{ $registration->registration_date?->format('d-m-Y') ?? '-' }}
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
                                <td colspan="7" class="text-center text-secondary py-4">
                                    Tidak ada pendaftaran pada periode tersebut.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            {{ $registrations->links() }}
        </div>
    </div>
@endsection
