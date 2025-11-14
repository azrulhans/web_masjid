@extends('landingPages.layouts.main')

@section('content')
<style>
    .banner_area {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    color: #fff;
}
.banner-overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('../img/banner.jpg') no-repeat center center/cover;
    z-index: 1;
}
.banner_content {
    position: relative;
    z-index: 2;
}
.banner_content .subtitle {
    font-size: 1.2rem;
    font-weight: 500;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 15px;
    color: #f3b61f;
}
.banner_content .title {
    font-size: 3.8rem;
    font-weight: 800;
    margin-bottom: 20px;
}
.banner_content .description {
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto 25px;
}
.banner_content .btn {
    transition: all 0.3s ease;
}
.banner_content .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}
.gallery-item {
        overflow: hidden; /* Agar gambar tidak keluar dari border saat zoom */
        border-radius: 10px;
    }
    .gallery-item img {
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        width: 100%;
        height: 250px; /* Menyamakan tinggi gambar */
        object-fit: cover; /* Memastikan gambar terisi penuh tanpa distorsi */
    }
    .gallery-item:hover img {
        transform: scale(1.08); /* Efek zoom saat hover */
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    }
     .ustadz-card {
        text-align: center;
        padding: 20px;
        margin: 10px;
    }
    .ustadz-image {
        margin-bottom: 25px;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 350px; /* tinggi tetap untuk area gambar */
        overflow: hidden;
    }
    .ustadz-image img {
      
       width: 100%;
        height: 350px; /* pastikan semua gambar sama tinggi */
        object-fit: cover; /* agar gambar tidak gepeng */
        border-radius: 10px;
        border: 5px solid #fff;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    .ustadz-card:hover .ustadz-image img {
        transform: scale(1.05);
    }
    .ustadz-info h5 {
        font-weight: 700;
        color: #222;
        margin-bottom: 8px;
    }
    .ustadz-info p {
        color: #f3b61f; /* Warna kuning khas */
        font-weight: 500;
        font-style: italic;
    }
    /* Customisasi Tombol Navigasi Owl Carousel */
    .testimonial_slider.owl-carousel .owl-dots {
        text-align: center;
        margin-top: 30px;
    }
    .testimonial_slider.owl-carousel .owl-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #e0e0e0;
        margin: 0 5px;
        transition: background 0.3s ease;
    }
    .testimonial_slider.owl-carousel .owl-dot.active {
        background: #f3b61f;
    }
</style>
<section class="banner_area">
    <div class="booking_table d_flex align-items-center">
        <div class="overlay bg-parallax banner-overlay"
             style="background: url('{{ asset('img/mahad/m4.jpg') }}') no-repeat center center/cover;">
        </div>
        <div class="container">
            <div class="banner_content text-center text-white">
                <h6 class="subtitle">Program Beasiswa Tahfizh 3 Tahun, Pengabdian 1 Tahun</h6>
                <h2 class="title">Ma'had Daarussalaam</h2>
                <p class="lead description">
                    Mencetak Kader Huffazh yang Mumpuni Ilmu Duniawi dan Ukhrawi
                </p>
                <a href="#cta" class="btn btn-warning btn-lg mt-3 shadow-lg rounded-pill px-4 py-2">
                    Gabung Sekarang
                </a>
            </div>
        </div>
    </div>
</section>


<section class="about_history_area section_gap">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about_content">
                    <h2 class="title_color">Sejarah Berdiri</h2>
                    <p style="text-align: justify">Didirikan pada bulan November 2012, tepatnya pada bulan
                        November , Pendirian ma'had bermula dari inisiatif salah seorang
                        jamaah masjid Daarussalam GTA yang mengusulkan untuk di buat
                        program Tahfizh. Ma'had Daarussalaam adalah program takhossus (spesialisasi) dalam menghafal Al-Qur'an dengan masa belajar 3 tahun, pengabdian 1 tahun. Program takhossus merupakan mengahafal Al Quran full beasiswa.</p>
                    
                    <h4 class="mt-4">Visi</h4>
                    <p>"Mengembalikan kepercayaan diri umat Islam akan kebesaran Al Qur'an sebagai sumber segala Ilmu"</p>
                    
                    <h4 class="mt-4">Misi</h4>
                    <ul class="list-unstyled feature-list">
                        <li><i class="fas fa-check-circle"></i> Mempersiapkan generasi pemuda terbaik lewat tarbiyah Ruhiyah Qur'aniyah.</li>
                        <li><i class="fas fa-check-circle"></i> Mencetak kader huffazh yang mumpuni ilmu duniawi dan ukhrawi.</li>
                        <li><i class="fas fa-check-circle"></i> Mencetak kader Huffazh yang faham dengan Ilmu Syar'i.</li>
                        <li><i class="fas fa-check-circle"></i> Mendidik kader Huffazh yang berakhlaqul karimah.</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                {{-- Ganti dengan gambar kegiatan Ma'had --}}
                <img class="img-fluid rounded shadow-lg" src="{{asset('img/mahad/m1.jpg')}}" alt="Kegiatan Ma'had">
            </div>
        </div>
    </div>
</section>

<section class="facilities_area section_gap">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color" style="color: white;">Kurikulum Unggulan</h2>
            <p style="color: white;">Fokus pada Tahsin & Tahfizh Al-Qur'an yang ditunjang dengan ilmu-ilmu syar'i esensial.</p>
        </div>
        <div class="row justify-content-center g-4">
            <div class="col-lg-4 col-md-6">
                <div class="kurikulum-card">
                    <div class="card-icon"><i class="fas fa-quran"></i></div>
                    <h4>Tahsin & Tahfizh</h4>
                    <p>Program intensif perbaikan bacaan, setoran hafalan, dan muraja'ah rutin.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="kurikulum-card">
                    <div class="card-icon"><i class="fas fa-book-open"></i></div>
                    <h4>'Ulumul Syar'iyyah</h4>
                    <p>Pembelajaran Bahasa Arab, Tajwid, Fiqh, Adab, dan Hadits.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="kurikulum-card">
                    <div class="card-icon"><i class="fas fa-hand-holding-heart"></i></div>
                    <h4>Beasiswa Penuh</h4>
                    <p>Program takhossus menghafal Al-Qur'an ini didukung penuh melalui sistem beasiswa.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="testimonial_area section_gap" style="background-color: #f9f9ff;">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color">Para Pengajar</h2>
            <p>Dibimbing oleh para asatidz yang kompeten dan berdedikasi di bidangnya.</p>
        </div>
        
        {{-- 
            Menggunakan struktur carousel. 
            Pastikan Anda sudah memuat JavaScript Owl Carousel di halaman ini.
        --}}
        <div class="testimonial_slider owl-carousel">
            
            <!-- Item 1: Ustadz M. Masyhadi -->
            <div class="item">
                <div class="ustadz-card">
                    <div class="ustadz-image">
                        <img 
                            src="{{ asset('img/mahad/hadi.jpg') }}" 
                            alt="Ustadz M. Masyhadi Al hafizh"
                            onerror="this.onerror=null; this.src='https://placehold.co/200x200/343a40/f3b61f?text=MM'">
                    </div>
                    <div class="ustadz-info">
                        <h5>Ustadz M. Masyhadi Al hafizh</h5>
                        <p>Mudir Ma'had</p>
                    </div>
                </div>
            </div>

            <!-- Item 2: Ustadz Muhammad Arif Sulle -->
            <div class="item">
                <div class="ustadz-card">
                    <div class="ustadz-image">
                        <img 
                            src="{{ asset('img/mahad/arif.jpg') }}" 
                            alt="Ustadz Muhammad Arif Sulle, Lc"
                            onerror="this.onerror=null; this.src='https://placehold.co/200x200/343a40/f3b61f?text=MA'">
                    </div>
                    <div class="ustadz-info">
                        <h5>Ustadz Muhammad Arif Sulle, Lc</h5>
                        <p>Pengajar Fiqh & Bahasa Arab</p>
                    </div>
                </div>
            </div>

            <!-- Item 3: Ustadz Adam Nursyahid -->
            <div class="item">
                <div class="ustadz-card">
                    <div class="ustadz-image">
                        <img 
                            src="{{ asset('img/mahad/adam.jpg') }}" 
                            alt="Ustadz Adam Nursyahid Al hafizh"
                            onerror="this.onerror=null; this.src='https://placehold.co/200x200/343a40/f3b61f?text=AN'">
                    </div>
                    <div class="ustadz-info">
                        <h5>Ustadz Adam Nursyahid Al hafizh</h5>
                        <p>Penanggung Jawab Muraja'ah</p>
                    </div>
                </div>
            </div>

            <!-- Item 4: Ustadz Maulana Rohim -->
            <div class="item">
                <div class="ustadz-card">
                    <div class="ustadz-image">
                        <img 
                            src="{{ asset('img/mahad/rohim2.jpg') }}" 
                            alt="Ustadz Maulana Rohim Al hafiz"
                            onerror="this.onerror=null; this.src='https://placehold.co/200x200/343a40/f3b61f?text=MR'">
                    </div>
                    <div class="ustadz-info">
                        <h5>Ustadz Maulana Rohim Al hafiz</h5>
                        <p>Musyrif Asrama</p>
                    </div>
                </div>
            </div>

            <!-- Anda bisa tambahkan item ustadz lainnya di sini -->

        </div>
    </div>
</section>

<section class="suasana_belajar_area section_gap" style="background-color: #f9f9ff;">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color">Suasana Belajar</h2>
            <p>Potret kegiatan dan interaksi para santri di Ma'had Daarussalaam.</p>
        </div>
        <div class="row g-4">
            {{-- Siapkan 4 foto Anda di folder public/img/suasana/ --}}
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="gallery-item shadow-sm">
                    <a href="{{ asset('img/mahad/m1.jpg') }}" data-lity>
                        <img src="{{ asset('img/mahad/m1.jpg') }}" alt="Suasana Belajar 1">
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="gallery-item shadow-sm">
                    <a href="{{ asset('img/mahad/m3.jpg') }}" data-lity>
                        <img src="{{ asset('img/mahad/m3.jpg') }}" alt="Suasana Belajar 2">
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="gallery-item shadow-sm">
                    <a href="{{ asset('img/mahad/m4.jpg') }}" data-lity>
                        <img src="{{ asset('img/mahad/m4.jpg') }}" alt="Suasana Belajar 3">
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="gallery-item shadow-sm">
                    <a href="{{ asset('img/mahad/mp.jpg') }}" data-lity>
                        <img src="{{ asset('img/mahad/mp.jpg') }}" alt="Suasana Belajar 4">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="cta" class="cta_area py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 text-center text-white">
                <h2 class="fw-bold mb-3">Penerimaan Santri Baru Akan Datang!</h2>
                <p class="lead mb-4">
                    Jadilah bagian dari generasi Qur'ani selanjutnya. Persiapkan diri Anda untuk seleksi penerimaan santri baru Ma'had Daarussalaam.
                </p>
                 <a class="btn btn-success btn-lg shadow-lg rounded-pill px-4 py-2 d-inline-flex align-items-center"
                href="https://wa.me/6285290662809?text=Assalamu%27alaikum%20Ustadz%20Masyhadi%2C%20saya%20ingin%20menanyakan%20informasi%20pendaftaran."
                target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-whatsapp me-2"></i>
                    Hubungi: +62 852 9066 2809 - Ust. Masyhadi
                </a>

            </div>
        </div>
    </div>
</section>


@endsection


<style>
    /* penerimaan santri */
    .cta_area {
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('{{ asset('banner/masjid3.jpg') }}') no-repeat center center/cover;
    border-radius: 15px;
}
.cta_area h2, 
.cta_area p {
    color: #fff;
}
.cta_area .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

    /* end */
    .feature-list li {
        padding: 8px 0;
        font-size: 1rem;
        display: flex;
        align-items: center;
    }
    .feature-list li i {
        color: #f3b61f;
        margin-right: 15px;
        font-size: 1.2rem;
        width: 25px;
    }
    .kurikulum-card {
        background: #fff;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.07);
        transition: all 0.3s ease;
        height: 100%;
        text-align: center;
    }
    .kurikulum-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    }
    .kurikulum-card .card-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 20px;
        background-color: #f3b61f;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
    }
    .kurikulum-card h4 {
        font-weight: 700;
        margin-bottom: 10px;
    }
    /* .ustadz-card {
        text-align: center;
        padding: 30px 20px;
        margin: 10px;
        background: #fff;
        border-radius: 10px;
        border: 1px solid #eee;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    } */
    .ustadz-info h5 {
        font-weight: 700;
        color: #222;
        margin-bottom: 8px;
    }
    .ustadz-info p {
        color: #f3b61f;
        font-weight: 500;
        font-style: italic;
    }
    .cta_area {
        padding: 80px 0;
        background: linear-gradient(45deg, #f3b61f, #e3a81a);
        color: #fff;
    }
    .cta_area h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
    }
    .cta_area p {
        font-size: 1.1rem;
        color: rgba(255,255,255,0.9);
    }
    .cta_area .btn-light {
        font-weight: 700;
        color: #f3b61f;
        padding: 12px 30px;
        font-size: 1rem;
    }
    /* CSS untuk Kartu Profil Pengajar */
.profile-card {
    background-color: #ffffff;
    padding: 35px 20px;
    border-radius: 12px;
    border: 1px solid #e9ecef;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%; /* Menjaga tinggi kartu agar sama dalam satu baris */
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.profile-card:hover {
    transform: translateY(-8px); /* Efek mengangkat saat disentuh */
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.profile-icon {
    font-size: 2.8rem; /* Ukuran ikon lebih besar */
    color: #f3b61f; /* Menggunakan warna tema Anda */
}

.profile-info h5 {
    color: #343a40; /* Warna teks lebih gelap agar mudah dibaca */
    font-size: 1.1rem;
}

.profile-info p {
    font-style: italic;
    font-size: 0.9rem;
}
</style>

@push('scripts')
<script>
    // Inisialisasi Owl Carousel
    $(document).ready(function(){
        $('.testimonial_slider').owlCarousel({
            loop: true,
            margin: 30,
            items: 3, // Menampilkan 3 item sekaligus di layar besar
            nav: false,
            dots: true,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            responsive: {
                0: {
                    items: 1 // 1 item di layar mobile
                },
                768: {
                    items: 2 // 2 item di layar tablet
                },
                992: {
                    items: 3 // 3 item di layar desktop
                }
            }
        });
    });
</script>
@endpush