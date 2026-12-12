
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SIPENBA PAUD Amalia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #E9DDF5, #F8F5FC, #CDB4DB);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            color: #49365C;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 15px 45px rgba(73, 54, 92, 0.12);
        }

        .logo {
            width: 85px;
            height: 85px;
            background: #E9DDF5;
            color: #79549E;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 18px;
        }

        .form-control {
            border: 1px solid #DFD2EB;
            border-radius: 12px;
            padding: 12px 15px;
        }

        .form-control:focus {
            border-color: #9673B9;
            box-shadow: 0 0 0 4px rgba(150, 115, 185, 0.12);
        }

        .btn-login {
            background: #79549E;
            color: white;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            border: none;
        }

        .btn-login:hover {
            background: #654287;
            color: white;
        }

        .subtitle {
            color: #81728E;
            font-size: 14px;
        }

        .footer-text {
            color: #81728E;
            font-size: 12px;
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center p-3">

    <div class="login-card">

        <div class="text-center mb-4">
            <div class="logo">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <h2 class="fw-bold mb-1">SIPENBA</h2>

            <h5 class="mb-2">PAUD Amalia</h5>

            <p class="subtitle">
                Sistem Informasi Penerimaan Siswa Baru
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger small">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Email
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Masukkan email"
                       value="{{ old('email') }}"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Password
                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>
            </div>

            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Masuk
            </button>

        </form>

        <div class="text-center mt-4 footer-text">
            &copy; {{ date('Y') }} SIPENBA PAUD Amalia
            <div class="mt-1">Sistem Administrasi Penerimaan Siswa</div>
        </div>

    </div>

</body>
</html>
