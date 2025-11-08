@extends('landingPages.layouts.main')

@section('content')
{{-- banner --}}
<section style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                url('{{ asset('img/kegiatan/cbq5.jpg') }}') no-repeat center center/cover; 
                color: #fff; min-height: 800px; ">
    <div class="booking_table d_flex align-items-center">
        <div class="overlay bg-parallax" data-stellar-ratio="0.9"></div>
        <div class="container">
            <div class="banner_content text-center text-white">
                <h6>Program Unggulan Masjid Daarussalaam</h6>
                <h2 class="mb-3">CBQ (Cemerlang Bersama Qur'an)</h2>
                <p class="fst-italic">
                 Membentuk Generasi Qur'ani yang Cerdas dan 
                 Berakhlak Mulia. <br><strong>Belajar Al-Qur'an 
                Jadi Menyenangkan!</strong></p>
                </p>
            </div>
        </div>
    </div>
</section>
<section class="about_history_area section_gap">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                {{-- Ganti dengan gambar kegiatan 1 Anda --}}
                <img class="img-fluid rounded shadow-lg" src="{{asset('img/kegiatan/cbq5.jpg')}}" alt="Kegiatan Belajar CBQ">
            </div>
            <div class="col-lg-6">
                <div class="about_content">
                    <h2 class="title_color">Mengenal Program CBQ</h2>
                    <p>Program Cemerlang Bersama Qur'an (CBQ) adalah program pendidikan Al-Qur'an untuk anak usia TK & TSD yang dirancang khusus untuk menciptakan pengalaman belajar yang efektif dan menyenangkan. Kami berkomitmen untuk mendampingi putra-putri Anda dalam mencintai, membaca, dan memahami Al-Qur'an sejak dini.</p>
                    
                    <h4 class="mt-4 mb-3">Kenapa Memilih CBQ?</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled feature-list">
                                <li><i class="fas fa-shield-alt"></i> Dekat & Aman</li>
                                <li><i class="fas fa-chalkboard-teacher"></i> Guru Terpercaya</li>
                                <li><i class="fas fa-child"></i> Dibimbing 3 Ustadzah</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled feature-list">
                                <li><i class="fas fa-quran"></i> Lingkungan Qur'ani</li>
                                <li><i class="fas fa-users"></i> Mempererat Persaudaraan</li>
                                <li><i class="fas fa-hand-holding-heart"></i> Berbuah Pahala Jariyah</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="facilities_area section_gap" style="background-color: #f9f9ff;">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color">Detail Program</h2>
            <p>Informasi lengkap mengenai jadwal, jenjang, dan investasi pendidikan.</p>
        </div>
        <div class="row justify-content-center g-4">
            <div class="col-lg-4 col-md-6">
                <div class="details-card text-center">
                    <div class="card-icon"><i class="fas fa-calendar-alt"></i></div>
                    <h4>Jadwal Belajar</h4>
                    <p>Setiap Hari Senin, Rabu, & Jum'at <br> Pukul 16.00 – 17.30 WIB</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="details-card text-center">
                    <div class="card-icon"><i class="fas fa-graduation-cap"></i></div>
                    <h4>Jenjang Pendidikan</h4>
                    <p>Taman Kanak-Kanak (TK) & <br> Taman Sekolah Dasar (TSD)</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="details-card text-center">
                    <div class="card-icon"><i class="fas fa-money-bill-wave"></i></div>
                    <h4>Investasi Pendidikan</h4>
                    <p>SPP <strong>Rp 150.000,-</strong> <br> per Bulan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="gallery_area section_gap">
    <div class="container">
        <div class="section_title text-center mb-5">
            <h2 class="title_color">Suasana Belajar di CBQ</h2>
            <p>Lingkungan belajar yang kondusif, aman, dan penuh keakraban.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <a href="{{ asset('img/kegiatan/cbq4.jpg') }}" class="gallery-item large-item">
                    <img 
                        src="{{ asset('img/kegiatan/cbq4.jpg') }}" 
                        alt="Galeri CBQ 1" 
                        class="img-fluid"
                    >
                    <div class="overlay">
                        <i class="fas fa-search-plus"></i>
                    </div>
                </a>
            </div>

            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-6">
                        <a href="{{ asset('img/kegiatan/cbq1.jpg') }}" class="gallery-item small-item">
                            <img 
                                src="{{ asset('img/kegiatan/cbq1.jpg') }}" 
                                alt="Galeri CBQ 2"
                                class="img-fluid"
                            >
                             <div class="overlay">
                                <i class="fas fa-search-plus"></i>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ asset('img/kegiatan/cbq3.jpg') }}" class="gallery-item small-item">
                             <img 
                                src="{{ asset('img/kegiatan/cbq3.jpg') }}" 
                                alt="Galeri CBQ 3"
                                class="img-fluid"
                            >
                             <div class="overlay">
                                <i class="fas fa-search-plus"></i>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ asset('img/kegiatan/cbq6.jpg') }}" class="gallery-item small-item">
                             <img 
                                src="{{ asset('img/kegiatan/cbq6.jpg') }}" 
                                alt="Galeri CBQ 4"
                                class="img-fluid"
                            >
                             <div class="overlay">
                                <i class="fas fa-search-plus"></i>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ asset('img/kegiatan/cbq5.jpg') }}" class="gallery-item small-item">
                             <img 
                                src="{{ asset('img/kegiatan/cbq5.jpg') }}" 
                                alt="Galeri CBQ 5"
                                class="img-fluid"
                            >
                             <div class="overlay">
                                <i class="fas fa-search-plus"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="cta" class="cta_area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2>Segera Daftarkan Putra-Putri Anda!</h2>
                <p>Periode Pendaftaran 2025-2026 Telah Dibuka. Tempat terbatas, amankan kursi belajar Ananda sekarang juga.</p>
                <div class="contact-info">
                    <strong>Informasi & Pendaftaran:</strong><br>
                    <i class="fab fa-whatsapp"></i> Ibu Nur Sapta - 0815-1111-5878
                </div>
                {{-- <a class="btn btn-light button_hover mt-4" href="https://wa.me/6281511115878?text=Assalamualaikum,%20saya%20tertarik%20untuk%20mendaftar%20program%20CBQ." target="_blank">
                    <i class="fab fa-whatsapp"></i> Hubungi via WhatsApp
                </a> --}}
            </div>
        </div>
    </div>
</section>


<style>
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
    .details-card {
        background: #fff;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.07);
        transition: all 0.3s ease;
        height: 100%;
    }
    .details-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    }
    .details-card .card-icon {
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
    .details-card h4 {
        font-weight: 700;
        margin-bottom: 10px;
    }
    .cta_area {
        padding: 80px 0;
        background: linear-gradient(45deg, #f3b61f, #e3a81a);
        color: black;
    }
    .cta_area h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
    }
    .cta_area p {
        font-size: 1.1rem;
        color: black;
    }
    .cta_area .contact-info {
        margin-top: 25px;
        padding: 15px;
        background-color: rgba(0,0,0,0.1);
        border-radius: 8px;
        display: inline-block;
    }
    .cta_area .btn-light {
        font-weight: 700;
        color: #f3b61f;
        padding: 12px 30px;
        font-size: 1rem;
    }
</style>
<style>
    .gallery-item {
        display: block;
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
    }
    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .gallery-item .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 2rem;
        opacity: 0;
        transition: opacity 0.4s ease;
    }
    .gallery-item:hover .overlay {
        opacity: 1;
    }
    .gallery-item:hover img {
        transform: scale(1.1);
    }
    /* Mengatur tinggi untuk item-item galeri */
    .large-item {
        height: 420px;
    }
    .small-item {
        height: 200px;
    }
    /* Penyesuaian untuk layar mobile */
    @media (max-width: 991px) {
        .large-item {
            height: 300px;
        }
    }
</style>
  <script src="{{ asset('frontend_assets/vendors/lity/lity.min.js') }}"></script>
    <script>
        // Menambahkan atribut data-lity ke semua link galeri
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.gallery-item').forEach(function(element) {
                element.setAttribute('data-lity', '');
            });
        });
    </script>
@endsection
