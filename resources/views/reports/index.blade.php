
@extends('layouts.app')

@section('title', 'Laporan')
@section('heading', 'Dashboard')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Laporan Keuangan</h3>
            <p class="text-muted mb-0">
                Pantau pemasukan dan pengeluaran keuangan kamu.
            </p>
        </div>

        <a href="{{ route('reports.export', [
            'start_date' => $startDate,
            'end_date' => $endDate
        ]) }}" class="btn btn-primary fw-bold">
            <i class="bi bi-file-earmark-pdf me-2"></i>
            Download PDF
        </a>
    </div>

    {{-- Filter Periode --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('reports.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Tanggal Mulai
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ $startDate }}"
                            required
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Tanggal Akhir
                        </label>

                        <input
                            type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ $endDate }}"
                            required
                        >
                    </div>

                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>
                            Tampilkan Laporan
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan Keuangan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Pemasukan</p>

                            <h4 class="fw-bold text-success">
                                Rp {{ number_format((float) $income, 0, ',', '.') }}
                            </h4>
                        </div>

                        <div class="fs-2 text-success">
                            <i class="bi bi-arrow-down-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Pengeluaran</p>

                            <h4 class="fw-bold text-danger">
                                Rp {{ number_format((float) $expense, 0, ',', '.') }}
                            </h4>
                        </div>

                        <div class="fs-2 text-danger">
                            <i class="bi bi-arrow-up-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Saldo</p>

                            <h4 class="fw-bold" style="color: #2563EB;">
                                Rp {{ number_format((float) $balance, 0, ',', '.') }}
                            </h4>
                        </div>

                        <div class="fs-2" style="color: #2563EB;">
                            <i class="bi bi-wallet2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Detail Transaksi --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header py-3" style="background: #FFFFFF;">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-list-ul me-2" style="color: #2563EB;"></i>
                Detail Transaksi
            </h5>

            <small class="text-muted">
                Periode {{ $startDate }} sampai {{ $endDate }}
            </small>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead style="background: #EFF6FF;">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Nama Transaksi</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th class="text-end pe-3">Jumlah</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($transactions as $transaction)

                            <tr>
                                <td class="ps-3">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $transaction->name }}
                                </td>

                                <td>
                                    {{ $transaction->category }}
                                </td>

                                <td>
                                    {{ $transaction->transaction_date->format('d/m/Y') }}
                                </td>

                                <td>
                                    @if ($transaction->type === 'income')
                                        <span class="badge bg-success">
                                            Pemasukan
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Pengeluaran
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end pe-3 fw-semibold">
                                    Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada transaksi pada periode ini.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
