<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Warung Makan Puede</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(140deg, #141c28, #611328);
        }
        .kartu { width: 100%; max-width: 400px; }
    </style>
</head>
<body>

<div class="kartu">
    <div class="card shadow-lg">
        <div class="card-body p-4">

            <h1 class="h4 text-center mb-1">Warung Makan Puede</h1>
            <p class="text-center text-muted small mb-4">Masuk untuk mengelola menu</p>

            @if (session('error_message'))
                <div class="alert alert-danger">{{ session('error_message') }}</div>
            @endif

            <form action="/dologin" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control"
                           value="{{ old('email') }}" placeholder="kasir@warungpuede.test" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>