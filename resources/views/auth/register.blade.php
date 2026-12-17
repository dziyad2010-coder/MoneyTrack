
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registrasi - MoneyTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #252525;
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', sans-serif;
        }

        .auth-card {
            width: 100%;
            max-width: 450px;
            background: #FFFFFF;
            border-radius: 18px;
            padding: 35px;
            border: 1px solid #484848;
        }

        .brand {
            font-size: 30px;
            font-weight: 800;
            text-align: center;
        }

        .brand span {
            color: #FF5A09;
        }

        .subtitle {
            text-align: center;
            color: #aaa;
            margin-bottom: 28px;
        }

        .form-label {
            color: #ddd;
            font-size: 13px;
        }

        .form-control {
            background: #252525;
            color: white;
            border: 1px solid #555;
            padding: 12px;
        }

        .form-control:focus {
            background: #252525;
            color: white;
            border-color: #FF5A09;
            box-shadow: 0 0 0 .2rem rgba(255,90,9,.15);
        }

        .form-control::placeholder {
            color: #888;
        }

        .btn-orange {
            background: #FF5A09;
            color: white;
            border: none;
            padding: 12px;
            font-weight: 700;
        }

        .btn-orange:hover {
            background: #ec7f37;
            color: white;
        }

        a {
            color: #FF5A09;
            text-decoration: none;
        }

        .auth-footer {
            color: #aaa;
            text-align: center;
            font-size: 13px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

<div class="auth-card">

    <div class="brand">
        Money<span>Track.</span>
    </div>

    <p class="subtitle">Buat akun MoneyTrack kamu</p>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name') }}"
                   placeholder="Nama lengkap"
                   maxlength="100"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="nama@email.com"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Minimal 8 karakter"
                   minlength="8"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Konfirmasi Password</label>

            <input type="password"
                   name="password_confirmation"
                   class="form-control"
                   placeholder="Ulangi password"
                   minlength="8"
                   required>
        </div>

        <button type="submit" class="btn btn-orange w-100">
            Buat Akun Sekarang
        </button>

    </form>

    <div class="auth-footer">
        Sudah memiliki akun?
        <a href="{{ route('login') }}">Login di sini</a>
    </div>

</div>

</body>
</html>
