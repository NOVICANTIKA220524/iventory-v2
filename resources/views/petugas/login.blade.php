<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas - BPJS Ketenagakerjaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght=400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .card { border: none; border-radius: 15px; }
        .input-group-text { background-color: #f8f9fa; border-right: none; }
        .form-control { border-left: none; }
        .form-control:focus { border-color: #dee2e6; box-shadow: none; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
        <div class="text-center mb-4">
           <img src="{{ asset('img/logotransparanbpjs.png') }}" alt="Logo BPJS" class="img-fluid" style="max-width: 200px; display: block; margin: 0 auto 20px;">
            <h4 class="fw-bold mt-3 text-secondary">Login Petugas</h4>
        </div>

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm fw-bold mb-3 small py-2">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif
        @if(session('failed'))
            <div class="alert alert-danger border-0 shadow-sm fw-bold mb-3 small py-2">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('failed') }}
            </div>
        @endif

        <form action="" method="POST">
            @csrf
            <div class="mb-3">
                <label for="user" class="form-label fw-bold text-muted small">Username</label>
                <div class="input-group">
                    <span class="input-group-text text-muted"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" id="user" class="form-control" placeholder="Masukkan username petugas" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="pass" class="form-label fw-bold text-muted small">Password</label>
                <div class="input-group">
                    <span class="input-group-text text-muted"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" id="pass" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100 fw-bold py-2 mt-2" style="background-color: #009640; border: none;">MASUK SEBAGAI PETUGAS</button>
        </form>
        
        <div class="text-center mt-4">
            <hr class="text-muted">
            <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm fw-bold px-3">
                <i class="fas fa-home me-1"></i> Buka Halaman Utama
            </a>
        </div>
    </div>

</body>
</html>