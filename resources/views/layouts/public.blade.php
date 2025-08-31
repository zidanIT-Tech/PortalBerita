<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Samarinda Info')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        html,
        body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .nav-link.active {
            background-color: #d5d5d5ff;
            border-radius: 10px;
        }

        .profile-img {
            width: 100%;
            max-width: 180px;
            border-radius: 15px;
            object-fit: cover;
        }

        .scroll-horizontal {
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .scroll-horizontal::-webkit-scrollbar {
            display: none;
        }

        .overflow-auto::-webkit-scrollbar {
            display: none;
        }

        .overflow-auto {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-light">
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-light mt-5 py-4 shadow-lg">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">Samarinda Info</h5>
                    <p class="small text-light">
                        Portal berita terkini seputar Samarinda dan sekitarnya.
                        Dapatkan informasi terbaru setiap hari.
                    </p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">Navigasi</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('public.index') }}" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="{{ route('public.kontak') }}" class="text-light text-decoration-none">Kontak</a></li>
                        <li><a href="{{ route('login') }}" class="text-light text-decoration-none">Login</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">Ikuti Kami</h5>
                    <div class="d-flex gap-3">
                        <a href="https://www.facebook.com/fauziahriduan.riduan" target="_blank" class="text-light fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="https://api.whatsapp.com/send/?phone=%2B6282350147795&text=Hello%20Zidan,%20Aku%20Dari%20SamarindaInfo&type=phone_number&app_absent=0" target="_blank" class="text-light fs-5"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://www.instagram.com/zidanpratamaaaaaaa?igsh=MTMzN2c2N2Frc3lvdg==" target="_blank" class="text-light fs-5"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center small">
                &copy; {{ date('Y') }} <span class="fw-bold">Muhammad Zidan Pratama</span>. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>