
@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

@php
    $rupiah = fn($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
@endphp

<div class="mb-4">
    <h5 class="fw-bold mb-1">Ringkasan Keuangan</h5>
    <p class="text-secondary small">Pantau kondisi keuangan kamu.</p>
</div>

<div class="row g-3 mb-4">

    @foreach([
        ['Total Saldo', $balance, 'bi-wallet2'],
        ['Pemasukan Bulan Ini', $monthlyIncome, 'bi-arrow-down-circle'],
        ['Pengeluaran Bulan Ini', $monthlyExpense, 'bi-arrow-up-circle']
    ] as $stat)

        <div class="col-12 col-md-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi {{ $stat[2] }}"></i>
                </div>

                <div class="stat-label">{{ $stat[0] }}</div>
                <div class="stat-value">{{ $rupiah($stat[1]) }}</div>
                <div class="stat-note">Data transaksi tersimpan</div>
            </div>
        </div>

    @endforeach

</div>

<div class="row g-3 mb-4">

    <div class="col-12 col-xl-8">
        <div class="panel">
            <h5 class="panel-title">Grafik Keuangan</h5>
            <p class="panel-subtitle mb-4">
                Pemasukan dan pengeluaran enam bulan terakhir
            </p>

            <div style="height:280px">
                <canvas id="financeChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="panel">
            <h5 class="panel-title">Ringkasan Bulan Ini</h5>
            <p class="panel-subtitle mb-4">Kondisi keuangan kamu</p>

            <div class="mb-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary small">Pemasukan</span>
                    <strong class="amount-income">
                        {{ $rupiah($monthlyIncome) }}
                    </strong>
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary small">Pengeluaran</span>
                    <strong class="amount-expense">
                        {{ $rupiah($monthlyExpense) }}
                    </strong>
                </div>
            </div>

            <hr style="border-color: #E2E8F0">

            <div class="d-flex justify-content-between">
                <span class="text-secondary small">Sisa bulan ini</span>
                <strong class="{{ $monthlyBalance >= 0 ? 'amount-income' : 'amount-expense' }}">
                    {{ $rupiah($monthlyBalance) }}
                </strong>
            </div>
        </div>
    </div>

</div>

<div class="panel">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div>
            <h5 class="panel-title">Transaksi Terbaru</h5>
            <p class="panel-subtitle">Lima transaksi terakhir</p>
        </div>

        <a href="{{ route('transactions.index') }}" class="btn btn-primary">
            Lihat Semua
        </a>
    </div>

    <div class="table-responsive">
        <table class="table">

            <thead>
                <tr>
                    <th>NAMA TRANSAKSI</th>
                    <th>KATEGORI</th>
                    <th>TANGGAL</th>
                    <th>JUMLAH</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->name }}</td>
                        <td>{{ $transaction->category }}</td>
                        <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>

                        <td class="{{ $transaction->type === 'income' ? 'amount-income' : 'amount-expense' }}">
                            {{ $transaction->type === 'income' ? '+' : '-' }}
                            {{ $rupiah($transaction->amount) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-secondary py-5">
                            Belum ada transaksi.
                            <br><br>

                            <a href="{{ route('transactions.create') }}" class="btn btn-primary">
                                Tambah Transaksi Pertama
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('financeChart');

    if (canvas) {
        new Chart(canvas, {
            type: 'bar',

            data: {
                labels: @json($chartLabels),

                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json($chartIncome),
                        backgroundColor: '#2563EB',
                        borderRadius: 5
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($chartExpense),
                        backgroundColor: '#60A5FA',
                        borderRadius: 5
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        labels: {
                            color: '#1E293B',
                            usePointStyle: true,
                            padding: 20
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' +
                                    new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: '#64748B'
                        },
                        grid: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,

                        ticks: {
                            color: '#64748B',
                            precision: 0,

                            callback: function(value) {
                                return 'Rp ' +
                                    new Intl.NumberFormat('id-ID').format(value);
                            }
                        },

                        grid: {
                            color: '#E2E8F0'
                        }
                    }
                }
            }
        });
    }

});
</script>
@endpush
