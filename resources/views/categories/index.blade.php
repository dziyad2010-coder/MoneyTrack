
@extends('layouts.app')

@section('title', 'Kategori')
@section('heading', 'Kategori')

@section('content')

<div class="mb-4">
    <h5 class="fw-bold">Ringkasan Kategori</h5>
    <p class="text-secondary small">
        Lihat pengeluaran dan pemasukan berdasarkan kategori.
    </p>
</div>

<div class="panel">

    <div class="table-responsive">
        <table class="table">

            <thead>
                <tr>
                    <th>KATEGORI</th>
                    <th>JENIS</th>
                    <th>JUMLAH TRANSAKSI</th>
                    <th>TOTAL NOMINAL</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)

                    <tr>
                        <td class="fw-semibold">
                            <i class="bi bi-tag me-2" style="color:#FF5A09"></i>
                            {{ $category->category }}
                        </td>

                        <td>
                            @if($category->type === 'income')
                                <span class="badge bg-success">Pemasukan</span>
                            @else
                                <span class="badge bg-danger">Pengeluaran</span>
                            @endif
                        </td>

                        <td>
                            {{ $category->total_transactions }} transaksi
                        </td>

                        <td class="{{ $category->type === 'income' ? 'amount-income' : 'amount-expense' }}">
                            Rp {{ number_format((float) $category->total, 0, ',', '.') }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center py-5 text-secondary">
                            <i class="bi bi-tags fs-1 d-block mb-3"></i>
                            Belum ada kategori transaksi.
                            <br>
                            Tambahkan transaksi terlebih dahulu.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

</div>

@endsection
