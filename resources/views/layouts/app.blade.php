<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Superheroes')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f0e8 0%, #d8e2dc 100%);
            min-height: 100vh;
        }

        .navbar-brand {
            letter-spacing: 0.08em;
            font-weight: 700;
        }

        .hero-card,
        .content-card {
            border: 0;
            border-radius: 1.25rem;
            box-shadow: 0 18px 45px rgba(24, 39, 75, 0.12);
        }

        .hero-image {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 1rem;
        }

        .table img {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 0.85rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('superheroes.index') }}">SUPERHEROES</a>
            <a class="btn btn-outline-light btn-sm" href="{{ route('superheroes.create') }}">Nuevo registro</a>
        </div>
    </nav>

    <main class="py-5">
        <div class="container">
            @if(session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
