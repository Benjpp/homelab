<!DOCTYPE html>
<html lang="es" class="h-100">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Lab</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body>
    
    <div class="banner bg-dark text-white p-2 rounded-0 mb-0">
        <div class="container">
            <nav class="navbar">
                <ul class="nav">
                    @canany(['user.index', 'role.index', 'permission.index'])
                    <li class="nav-item list-unstyled">
                        <a class="nav-link text-white active d-flex align-items-center gap-2" aria-current="page" href="/config">
                            <i class="fa-solid fa-cog"></i>
                            <span> Config </span>
                        </a>
                    </li>
                    @endcanany

                    @can('cloud-storage.index')
                    <li class="nav-item list-unstyled">
                        <a class="nav-link text-white d-flex align-items-center gap-2" aria-current="page" href="/cloud-storage">
                            <i class="fa-solid fa-hard-drive"></i>
                            <span> Storage </span>
                        </a>
                    </li>
                    @endcan

                    @can('monitoring.index')
                    <li class="nav-item list-unstyled">
                        <a class="nav-link text-white d-flex align-items-center gap-2" aria-current="page" href="/monitoring">
                            <i class="fa-solid fa-heart-pulse"></i>
                            <span> Monitoring </span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </nav>
        </div>
    </div>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>

