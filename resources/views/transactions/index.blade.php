
@extends('layouts.app')

@section('title', 'Transaksi')
@section('heading', 'Transaksi')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Riwayat Transaksi</h5>
        <p class="text-secondary small mb-0">
            Kelola semua pemasukan dan pengeluaran.
        </p>
    </div>

    <a href="{{ route('transactions.create') }}" class="btn btn-orange">
        <i class="bi bi-plus-lg me-2"></i>Tambah Transaksi
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="panel">

    <div class="table-responsive">
        <table class="table">

            <thead>
                <tr>
                    <th>NAMA TRANSAKSI</th>
                    <th>JENIS</th>
                    <th>KATEGORI</th>
                    <th>TANGGAL</th>
                    <th>JUMLAH</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>
                            <div class="fw-semibold">
                                {{ $transaction->name }}
                            </div>
                            <div class="text-secondary small">
                                {{ $transaction->description ?: 'Tidak ada catatan' }}
                            </div>
                        </td>

                        <td>
                            @if($transaction->type === 'income')
                                <span class="badge bg-success">Pemasukan</span>
                            @else
                                <span class="badge bg-danger">Pengeluaran</span>
                            @endif
                        </td>

                        <td>{{ $transaction->category }}</td>

                        <td>
                            {{ $transaction->transaction_date->format('d/m/Y') }}
                        </td>

                        <td class="{{ $transaction->type === 'income' ? 'amount-income' : 'amount-expense' }}">
                            {{ $transaction->type === 'income' ? '+' : '-' }}
                            Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                        </td>

                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('transactions.edit', $transaction) }}"
                                   class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('transactions.destroy', $transaction) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-secondary">
                            <i class="bi bi-wallet2 fs-1 d-block mb-3"></i>
                            Belum ada transaksi.
                            <br>
                            Silakan tambahkan transaksi pertama kamu.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-4">
        {{ $transactions->links() }}
    </div>

</div>

@endsection
