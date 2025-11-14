<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="{{ asset('frontend_assets/image/favicon.png') }}" type="image/png">
    <title>Masjid Daarussalaam - GTA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('frontend_assets/vendors/linericon/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="{{ asset('frontend_assets/vendors/lity/lity.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend_assets/css/style.css') }}">
    
    <link rel="stylesheet" href="{{ asset('frontend_assets/css/responsive.css') }}">
    <style>
        html { scroll-behavior: smooth; }
        
        .header_area.navbar_fixed .main_menu {
            position: fixed;
            width: 100%;
            top: -70px;
            left: 0;
            right: 0;
            background: #fff;
            transform: translateY(70px);
            transition: transform 500ms ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        /* header */
        /* warna hover nav-link */
        .navbar-nav .nav-link:hover {
            color: #f3b61f !important;
        }

/* warna link aktif */
        .navbar-nav .nav-link.active {
            color: #f3b61f !important;
            font-weight: 600; /* opsional biar lebih tegas */
        }

        /* warna untuk dropdown saat hover */
        .dropdown-menu .dropdown-item:hover,
        .dropdown-menu .dropdown-item:focus {
            color: #f3b61f !important;
            background-color: transparent; /* biar gak abu-abu */
        }
        .navbar-brand-text {
        font-family: 'Oswald', sans-serif; /* Menggunakan font Oswald */
        font-weight: 700; /* Bold (sesuai yang di-load) */
        font-size: 17px; /* Sesuaikan ukurannya */
        color: #000000; /* Warna hitam, sesuaikan */
        text-transform: uppercase; /* Membuatnya jadi "MASJID GTA" */
        line-height: 1; /* Mengatur jarak baris */
        margin-left: 10px; /* Memberi jarak dari logo */
    }
    </style>

    @stack('styles')
</head>

<body>
   <header class="header_area">
    <div class="main_menu">
        <div class="container">             
    <nav class="navbar navbar-expand-lg navbar-light bg-light" style="height: 80px;">
    {{-- PERUBAHAN: Teks "masjid GTA" dimasukkan ke dalam <a> --}}
    <a class="navbar-brand logo_h" href="{{ url('/') }}" style="display: flex; align-items: center; text-decoration: none;">
        
        {{-- Logo Anda --}}
        <img src="{{ asset('img/logo/logobg.png') }}" style="max-width: 70px;" alt="Logo Masjid">
        
        {{-- TAMBAHAN: Teks dengan font Oswald --}}
        <span class="navbar-brand-text">
            MASJID DAARUSSALAAM GTA
        </span>

    </a>
    {{-- Teks "masjid GTA" yang lama dihapus dari sini --}}

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('halaman-profile') ? 'active' : '' }}" href="{{ url('halaman-profile') }}">Profile</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('halaman-informasi-berita') ? 'active' : '' }}" href="{{ url('halaman-informasi-berita') }}">Informasi & Berita</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="kajianDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Kajian
                </a>
                <ul class="dropdown-menu" aria-labelledby="kajianDropdown">
                    <li><a class="dropdown-item" href="{{ url('halaman-kajian_umum') }}">Kajian Rutin</a></li>
                    <li><a class="dropdown-item" href="{{ url('halaman-kajian_muslimat') }}">Kajian Muslimah</a></li>
                    <li><a class="dropdown-item" href="{{ url('halaman-ngaji_sambil_ngopi') }}">Ngaji Sambil Ngopi</a></li>
                </ul>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="programDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Program
                </a>
                <ul class="dropdown-menu" aria-labelledby="programDropdown">
                    <li><a class="dropdown-item" href="{{ url('halaman-kegiatan_mahad') }}">Mahad</a></li>
                    <li><a class="dropdown-item" href="{{ url('halaman-kegiatan_cbq') }}">CBQ</a></li>
                </ul>
            </li>
            <li class="nav-item">
                {{-- PERUBAHAN: Menambahkan kelas cta-button --}}
                <a class="nav-link cta-button" target="_blank" href="https://youtube.com/c/MasjidDaarussalaamGTA?sub_confirmation=1">Live Streaming</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('halaman-kontak') ? 'active' : '' }}" href="{{ url('halaman-kontak') }}">Kontak</a>
            </li>
        </ul>
    </div>
</nav>
        </div>
    </div>
</header>
    @yield('content')

   <footer class="footer-area section_gap_top">
        <div class="container">
            <div class="row footer-content justify-content-center">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0 text-center text-md-start">
                    <div class="footer-logo">
                        <a href="{{ url('/') }}" class="d-flex align-items-center justify-content-center justify-content-md-start">
                            <img src="{{asset('img/logo.jpg') }}" alt="Masjid Daarussalaam Logo" style="height: 50px; margin-right: 10px;">
                            <h4 style="color: white; margin: 0; font-weight: 600;">Masjid Daarussalaam</h4>
                        </a>
                        <p style="color: #ccc; font-size: 14px; margin-top: 5px;">GRIYA TUGU ASRI - DEPOK</p>
                    </div>
                    <div class="footer-about mt-3">
                        <p style="color: #ccc; font-size: 14px;">
                            Pusat peradaban Islam dan pengembangan komunitas di Griya Tugu Asri dan sekitarnya.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0 text-center">
                    <h5 style="color: #F3B61F; text-transform: uppercase;">Informasi Kontak</h5>
                    <ul class="list-unstyled contact-info">
                        <li><i class="lnr lnr-map-marker" style="color: #F3B61F;"></i> <span style="color: white;">Jl. Kelapa Dua, Kel. Tugu, Kec. Cimanggis, Kota Depok, Jawa Barat 16451</span></li>
                        <li><i class="lnr lnr-phone-handset" style="color: #F3B61F;"></i> <span style="color: white;">0812-2680-6050</span></li>
                        <li><i class="lnr lnr-envelope" style="color: #F3B61F;"></i> <span style="color: white;">mdaarussalaam@gmail.com</span></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12 text-center text-lg-end">
                    <h5 style="color: #F3B61F; text-transform: uppercase;">Ikuti Kami</h5>
                    <div style="gap:5px; padding:5px;">
                        <a href="https://www.youtube.com/@MasjidDaarussalaamGTA" target="_blank" style="padding:5px; border-radius:50%; color:#fff; text-decoration:none; transition:0.3s;">
                            <i class="fa-brands fa-youtube" style="font-size:25px;"></i>
                        </a>
                        <a href="https://www.instagram.com/masjid_gta" target="_blank" style="padding:5px; border-radius:50%; color:#fff; text-decoration:none; transition:0.3s;">
                            <i class="fa-brands fa-instagram" style="font-size:25px;"></i>
                        </a>
                        <a href="http://tiktok.com/@masjid_gta" target="_blank" style="padding:5px; border-radius:50%; color:#fff; text-decoration:none; transition:0.3s;">
                            <i class="fa-brands fa-tiktok" style="font-size:25px;"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom d-flex justify-content-between align-items-center mt-5 pt-3 border-top border-secondary">
                <p class="col-lg-8 col-sm-12 footer-text m-0" style="color: #aaa; font-size: 13px;">
                    Copyright &copy; <script>document.write(new Date().getFullYear());</script> Masjid Daarussalaam Griya Tugu Asri. All rights reserved.
                </p>
                <div class="col-lg-4 col-sm-12 footer-link text-lg-end text-center">
                    <a href="#" style="color: #aaa; margin-left: 15px; font-size: 13px;">Kebijakan Privasi</a>
                    <a href="#" style="color: #aaa; margin-left: 15px; font-size: 13px;">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="{{ asset('frontend_assets/vendors/lity/lity.min.js') }}"></script>

<script>
        $(document).ready(function() {
            $(window).on('scroll', function() {
                var scroll = $(window).scrollTop();
                if (scroll >= 100) {
                    $('.header_area').addClass('navbar_fixed');
                } else {
                    $('.header_area').removeClass('navbar_fixed');
                }
            });
        });
    </script>
    @stack('scripts')

</body>
</html>