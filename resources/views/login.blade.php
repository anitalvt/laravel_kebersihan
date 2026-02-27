<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Penilaian - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border: none;
            border-top: 5px solid #2c3e50; /* Garis tegas Biru Tua */
            border-radius: 8px;
        }
        .btn-primary {
            background-color: #2c3e50;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1a252f;
        }
        .login-title {
            color: #2c3e50;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        label {
            font-weight: 600;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-md-4">
            <div class="text-center mb-4">
                <h4 class="login-title">SISTEM PENILAIAN <br> KEBERSIHAN KELAS</h4>
            </div>
            
            <div class="card shadow-sm p-4">
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger py-2" style="font-size: 0.9rem;">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Alamat Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" placeholder="email@gmail.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Kata Sandi</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">MASUK KE SISTEM</button>
                    </form>
                </div>
            </div>
            <div class="text-center mt-4 text-muted">
                <small>&copy; 2026 Project Anita - Kebersihan Sekolah SMKN 1 Maja</small>
            </div>
        </div>
    </div>
</div>

</body>
</html>