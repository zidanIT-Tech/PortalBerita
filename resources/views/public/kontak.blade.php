@extends('layouts.public')

@section('title', 'Samarinda Info - Kontak')

@section('content')

    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('public.index') }}">Samarinda Info</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('public.index') }}"><i class="fas fa-home"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('public.kontak') }}"><i class="fas fa-phone"></i> Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}"><i class="fas fa-user"></i> Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Kontak Saya</h2>
            <p class="text-muted">Berikut informasi untuk menghubungi saya</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-4 text-center p-3">
                            <img src="{{ asset('storage/profils/zidan.jpg') }}" alt="Foto Profil" class="profile-img shadow">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4">
                                <h4 class="mb-3">Muhammad Zidan Pratama</h4>
                                <p><i class="fas fa-envelope"></i> <strong>Email:</strong> 
                                    <a href="mailto:pratamazidan032@gmail.com">pratamazidan032@gmail.com</a>
                                </p>
                                <p><i class="fas fa-phone"></i> <strong>Kontak:</strong> +62 823-5014-7795</p>
                                <p><i class="fas fa-map-marker-alt"></i> <strong>Alamat:</strong> Jl. Land Of Down No.+999, Mobile Legends</p>
                                <p><strong>Media Sosial:</strong></p>
                                <ul class="list-unstyled">
                                    <li><i class="fab fa-facebook text-primary me-2"></i> 
                                        <a href="https://www.facebook.com/fauziahriduan.riduan" target="_blank">Facebook</a>
                                    </li>
                                    <li><i class="fab fa-whatsapp text-success me-2"></i> 
                                        <a href="https://api.whatsapp.com/send/?phone=%2B6282350147795&text=Hello%20Zidan&type=phone_number&app_absent=0" target="_blank">WhatsApp</a>
                                    </li>
                                    <li><i class="fab fa-instagram text-danger me-2"></i> 
                                        <a href="https://www.instagram.com/zidanpratamaaaaaaa?igsh=MTMzN2c2N2Frc3lvdg==" target="_blank">Instagram</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

@endsection