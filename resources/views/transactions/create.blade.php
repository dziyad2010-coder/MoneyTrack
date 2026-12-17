
@extends('layouts.app')

@section('title', 'Tambah Transaksi')
@section('heading', 'Tambah Transaksi')

@section('content')

<div class="panel" style="max-width:800px">

    <div class="mb-4">
        <h5 class="panel-title">Form Transaksi Baru</h5>
        <p class="panel-subtitle">Masukkan informasi transaksi kamu.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Jenis Transaksi</label>

            <select name="type" class="form-select" required>
                <option value="">Pilih jenis transaksi</option>
                <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>
                    Pemasukan
                </option>
                <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>
                    Pengeluaran
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Transaksi</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name') }}"
                   placeholder="Contoh: Gaji bulanan"
                   maxlength="255"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>

            <select name="category" class="form-select" required>
                <option value="">Pilih kategori</option>

                @foreach(['Gaji', 'Uang Saku', 'Bonus', 'Makanan', 'Transportasi', 'Belanja', 'Pendidikan', 'Kesehatan', 'Hiburan', 'Lainnya'] as $category)
                    <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah (Rupiah)</label>

            <input type="number"
                   name="amount"
                   class="form-control"
                   value="{{ old('amount') }}"
                   placeholder="Contoh: 500000"
                   min="1"
                   step="1"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Transaksi</label>

            <input type="date"
                   name="transaction_date"
                   class="form-control"
                   value="{{ old('transaction_date', now()->format('Y-m-d')) }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Catatan (Opsional)</label>

            <textarea name="description"
                      rows="3"
                      class="form-control"
                      placeholder="Tambahkan catatan transaksi...">{{ old('description') }}</textarea>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-orange">
                <i class="bi bi-check-lg me-2"></i>Simpan Transaksi
            </button>

            <a href="{{ route('transactions.index') }}" class="btn btn-outline-custom">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection
