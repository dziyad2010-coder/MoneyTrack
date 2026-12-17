
@extends('layouts.app')

@section('title', 'Edit Transaksi')
@section('heading', 'Edit Transaksi')

@section('content')

<div class="panel" style="max-width:800px">

    <div class="mb-4">
        <h5 class="panel-title">Edit Informasi Transaksi</h5>
        <p class="panel-subtitle">Perbarui informasi transaksi kamu.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('transactions.update', $transaction) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Jenis Transaksi</label>

            <select name="type" class="form-select bg-dark text-white border-secondary" required>
                <option value="income" {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>Pemasukan</option>
                <option value="expense" {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Transaksi</label>

            <input type="text"
                   name="name"
                   class="form-control bg-dark text-white border-secondary"
                   value="{{ old('name', $transaction->name) }}"
                   maxlength="255"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>

            <select name="category" class="form-select bg-dark text-white border-secondary" required>
                @foreach(['Gaji', 'Uang Saku', 'Bonus', 'Makanan', 'Transportasi', 'Belanja', 'Pendidikan', 'Kesehatan', 'Hiburan', 'Lainnya'] as $category)
                    <option value="{{ $category }}" {{ old('category', $transaction->category) == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah (Rupiah)</label>

            <input type="number"
                   name="amount"
                   class="form-control bg-dark text-white border-secondary"
                   value="{{ old('amount', (int) $transaction->amount) }}"
                   min="1"
                   step="1"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Transaksi</label>

            <input type="date"
                   name="transaction_date"
                   class="form-control bg-dark text-white border-secondary"
                   value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Catatan</label>

            <textarea name="description"
                      rows="3"
                      class="form-control bg-dark text-white border-secondary">{{ old('description', $transaction->description) }}</textarea>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-orange">
                <i class="bi bi-save me-2"></i>Perbarui Transaksi
            </button>

            <a href="{{ route('transactions.index') }}" class="btn btn-outline-custom">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection
