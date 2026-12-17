
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - MoneyTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #FFFFFF;
            color: #1E293B;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        .auth-card {
            width: 100%;
            max-width: 430px;
            background: #FFFFFF;
            border-radius: 18px;
            padding: 35px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 12px 35px rgba(30, 58, 138, .08);
        }

        .brand {
            font-size: 30px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 8px;
            color: #1E3A8A;
        }

        .brand span {
            color: #2563EB;
        }

        .subtitle {
            text-align: center;
            color: #64748B;
            margin-bottom: 30px;
        }

        .form-label {
            color: #1E3A8A;
            font-size: 13px;
            font-weight: 600;
        }

        .form-control {
            background: #FFFFFF;
            color: #1E293B;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 12px;
        }

        .form-control:focus {
            background: #FFFFFF;
            color: #1E293B;
            border-color: #2563EB;
            box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .15);
        }

        .form-control::placeholder {
            color: #94A3B8;
        }

        .form-check-input {
            border-color: #94A3B8;
        }

        .form-check-input:checked {
            background-color: #2563EB;
            border-color: #2563EB;
        }

        .form-check-input:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .15);
        }

        .form-check-label {
            color: #64748B;
        }

        .btn-orange {
            background: #2563EB;
            color: #FFFFFF;
            border: 1px solid #2563EB;
            border-radius: 8px;
            padding: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-orange:hover {
            background: #1D4ED8;
            border-color: #1D4ED8;
            color: #FFFFFF;
        }

        a {
            color: #2563EB;
            text-decoration: none;
        }

        a:hover {
            color: #1E3A8A;
        }

        .auth-footer {
            color: #64748B;
            font-size: 13px;
            text-align: center;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 27px 22px;
            }
        }
    </style>
</head>

<body>

<div class="auth-card">

    <div class="brand">
        Money<span>Track.</span>
    </div>

    <p class="subtitle">Masuk ke akun keuangan kamu</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Alamat Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="nama@email.com"
                   required
                   autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan password"
                   required>
        </div>

        <div class="form-check mb-4">
            <input type="checkbox"
                   name="remember"
                   value="1"
                   class="form-check-input"
                   id="remember">

            <label class="form-check-label small" for="remember">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-orange w-100">
            Masuk ke MoneyTrack
            <i class="bi bi-arrow-right ms-2"></i>
        </button>

    </form>

    <div class="auth-footer">
        Belum memiliki akun?
        <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>

</div>

</body>
</html>
