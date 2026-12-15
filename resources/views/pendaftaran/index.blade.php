@extends('layouts.app')

@section('title', 'Pendaftaran Pasien')

@section('content')
<style>
    #registration-page {
        --rp-primary: #2563eb;
        --rp-navy: #1e293b;
        --rp-muted: #64748b;
        --rp-border: #e2e8f0;
        color: #1e293b;
    }

    #registration-page .rp-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    #registration-page .rp-heading {
        margin: 0;
        font-size: 25px;
        font-weight: 700;
        color: var(--rp-navy);
        letter-spacing: -.4px;
    }

    #registration-page .rp-subtitle {
        margin: 5px 0 0;
        color: var(--rp-muted);
        font-size: 13px;
    }

    #registration-page .rp-panel {
        background: #fff;
        border: 1px solid var(--rp-border);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
        width: 100%;
    }

    #registration-page .rp-panel-title {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 17px;
        color: var(--rp-navy);
    }

    #registration-page .rp-filter-grid {
        display: grid;
        grid-template-columns: minmax(180px, 2fr) repeat(4, minmax(130px, 1fr));
        gap: 14px;
        align-items: end;
    }

    #registration-page .rp-field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 7px;
    }

    #registration-page .rp-field .form-control,
    #registration-page .rp-field .form-select {
        width: 100%;
        min-height: 41px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        box-shadow: none;
    }

    #registration-page .rp-field .form-control:focus,
    #registration-page .rp-field .form-select:focus {
        border-color: var(--rp-primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    #registration-page .rp-filter-actions {
        display: flex;
        gap: 9px;
        margin-top: 17px;
        flex-wrap: wrap;
    }

    #registration-page .rp-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    #registration-page .rp-section-heading h2 {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
        color: var(--rp-navy);
    }

    #registration-page .rp-count {
        font-size: 13px;
        color: var(--rp-muted);
    }

    #registration-page .rp-count strong {
        color: var(--rp-navy);
    }

    #registration-page .rp-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid var(--rp-border);
        border-radius: 8px;
    }

    #registration-page .rp-table {
        width: 100%;
        min-width: 1050px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
    }

    #registration-page .rp-table thead th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 700;
        padding: 14px 12px;
        border-bottom: 1px solid var(--rp-border);
        white-space: nowrap;
    }

    #registration-page .rp-table tbody td {
        padding: 13px 12px;
        border-bottom: 1px solid #edf0f4;
        vertical-align: middle;
        color: #334155;
    }

    #registration-page .rp-table tbody tr:last-child td {
        border-bottom: 0;
    }

    #registration-page .rp-table tbody tr:hover {
        background: #f8fafc;
    }

    #registration-page .rp-number {
        font-weight: 700;
        color: var(--rp-navy);
    }

    #registration-page .rp-queue {
        display: inline-block;
        min-width: 34px;
        text-align: center;
        padding: 5px 9px;
        border-radius: 5px;
        background: #eff6ff;
        color: #1d4ed8;
        font-weight: 700;
    }

    #registration-page .rp-muted {
        color: #94a3b8;
        font-size: 12px;
    }

    #registration-page .rp-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        min-width: 215px;
    }

    #registration-page .rp-actions .btn {
        font-size: 12px;
        font-weight: 600;
        padding: 6px 9px;
        border-radius: 5px;
        white-space: nowrap;
    }

    #registration-page .rp-actions form {
        display: inline-flex;
        margin: 0;
    }

    #registration-page .rp-empty {
        padding: 35px 15px !important;
        text-align: center;
        color: var(--rp-muted) !important;
    }

    #registration-page .rp-pagination {
        display: flex;
        justify-content: flex-end;
        margin-top: 18px;
    }

    #registration-page .badge {
        font-size: 11px;
        padding: 6px 9px;
        font-weight: 600;
    }

    @media (max-width: 1100px) {
        #registration-page .rp-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        #registration-page .rp-panel {
            padding: 14px;
        }

        #registration-page .rp-filter-grid {
            grid-template-columns: 1fr;
        }

        #registration-page .rp-heading {
            font-size: 21px;
        }

        #registration-page .rp-header > a {
            width: 100%;
        }

        #registration-page .rp-filter-actions .btn {
            flex: 1;
        }
    }
</style>

<div id="registration-page">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rp-header">
        <div>
            <h1 class="rp-heading">Pendaftaran Pasien</h1>
            <p class="rp-subtitle">Kelola pendaftaran, nomor antrean, dan proses pemeriksaan pasien.</p>
        </div>

        <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary px-3 py-2">
            + Tambah Pendaftaran
        </a>
    </div>

    <section class="rp-panel">
        <h2 class="rp-panel-title">Filter Pendaftaran</h2>

        <form action="{{ route('pendaftaran.index') }}" method="GET">
            <div class="rp-filter-grid">
                <div class="rp-field">
                    <label for="search">Nama Pasien</label>
                    <input type="search" name="search" id="search"
                        class="form-control" value="{{ $search }}"
                        placeholder="Cari nama pasien...">
                </div>

                <div class="rp-field">
                    <label for="doctor_id">Dokter</label>
                    <select name="doctor_id" id="doctor_id" class="form-select">
                        <option value="">Semua Dokter</option>
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}"
                                @selected((string) $doctorId === (string) $doctor->id)>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="rp-field">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $value => $statusOption)
                            <option value="{{ $value }}" @selected($status === $value)>
                                {{ $statusOption['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="rp-field">
                    <label for="date">Tanggal</label>
                    <input type="date" name="date" id="date"
                        class="form-control" value="{{ $date }}">
                </div>

                <div class="rp-field">
                    <label for="direction">Urutan Tanggal</label>
                    <select name="direction" id="direction" class="form-select">
                        <option value="desc" @selected($direction === 'desc')>Terbaru</option>
                        <option value="asc" @selected($direction === 'asc')>Terlama</option>
                    </select>
                </div>
            </div>

            <div class="rp-filter-actions">
                <button type="submit" class="btn btn-primary px-3">
                    Terapkan Filter
                </button>
                <a href="{{ route('pendaftaran.index') }}" class="btn btn-outline-secondary px-3">
                    Reset Filter
                </a>
            </div>
        </form>
    </section>

    <section class="rp-panel">
        <div class="rp-section-heading">
            <h2>Daftar Pendaftaran</h2>
            <div class="rp-count">
                Total data ditemukan: <strong>{{ $registrations->total() }}</strong>
            </div>
        </div>

        <div class="rp-table-wrap">
            <table class="rp-table">
                <thead>
                    <tr>
                        <th style="width: 55px;">No.</th>
                        <th style="width: 110px;">No. Antrean</th>
                        <th style="width: 115px;">Tanggal</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Keluhan</th>
                        <th style="width: 120px;">Status</th>
                        <th style="width: 245px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($registrations as $registration)
                        <tr>
                            <td>{{ $registrations->firstItem() + $loop->index }}</td>

                            <td>
                                @if ($registration->queue)
                                    <span class="rp-queue">
                                        {{ $registration->queue->queue_number }}
                                    </span>
                                @else
                                    <span class="rp-muted">Belum tersedia</span>
                                @endif
                            </td>

                            <td>{{ $registration->registration_date?->format('d-m-Y') ?? '-' }}</td>
                            <td><strong>{{ $registration->patient?->name ?? '-' }}</strong></td>
                            <td>{{ $registration->doctor?->name ?? '-' }}</td>
                            <td>{{ $registration->complaint ?? '-' }}</td>

                            <td>
                                <span class="badge {{ $registration->statusBadge() }}">
                                    {{ $registration->statusLabel() }}
                                </span>
                            </td>

                            <td>
                                <div class="rp-actions">
                                    @if ($registration->status === 'waiting')
                                        <form action="{{ route('pendaftaran.start', $registration->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success">
                                                Mulai Pemeriksaan
                                            </button>
                                        </form>
                                    @elseif ($registration->status === 'in_progress')
                                        <form action="{{ route('pendaftaran.complete', $registration->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Selesaikan pemeriksaan pasien ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-primary">
                                                Selesaikan
                                            </button>
                                        </form>
                                    @elseif ($registration->status === 'completed')
                                        <span class="badge bg-success">Pemeriksaan Selesai</span>
                                    @endif

                                    @if (!in_array($registration->status, ['completed', 'done', 'cancelled']))
                                        <a href="{{ route('pendaftaran.edit', $registration->id) }}"
                                            class="btn btn-warning">
                                            Edit
                                        </a>
                                    @endif

                                    <form action="{{ route('pendaftaran.destroy', $registration->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus data pendaftaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="rp-empty">
                                @if ($isFiltered)
                                    Tidak ada data yang sesuai dengan filter.
                                @else
                                    Belum ada data pendaftaran.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="rp-pagination">
            {{ $registrations->links() }}
        </div>
    </section>
</div>
@endsection
