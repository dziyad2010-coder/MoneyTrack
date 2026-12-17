
@extends('layouts.app')

@section('title', 'Pengaturan')
@section('heading', 'Pengaturan')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Pengaturan Akun</h4>
        <p class="text-muted mb-0">
            Kelola informasi akun dan password MoneyTrack kamu.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('settings.update') }}" method="POST">

                @csrf
                @method('PUT')

                <h5 class="fw-bold mb-3">Informasi Akun</h5>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', auth()->user()->name) }}"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', auth()->user()->email) }}"
                        required
                    >
                </div>

                <hr>

                <h5 class="fw-bold mb-2">Ubah Password</h5>

                <p class="text-muted small">
                    Kosongkan bagian password jika tidak ingin mengubahnya.
                </p>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Password Lama
                    </label>

                    <input
                        type="password"
                        name="current_password"
                        class="form-control"
                        autocomplete="current-password"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        autocomplete="new-password"
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>
                    Simpan Pengaturan
                </button>

            </form>

        </div>
    </div>

</div>

@endsection
