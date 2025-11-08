@extends('landingPages.layouts.main')

@section('content')
{{-- banner --}}
<section style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                url('{{ asset('banner/masjid2.jpg') }}') no-repeat center center/cover; 
                color: #fff; min-height: 800px; ">
    <div class="booking_table d_flex align-items-center">
        <div class="overlay bg-parallax" data-stellar-ratio="0.9"></div>
        <div class="container">
            <div class="banner_content text-center text-white">
                <h6>Masjid Daarussalaam - Griya Tugu Asri</h6>
                <h2 class="mb-3">Kajian Spesial Muslimah</h2>
                <p class="fst-italic">
                   Menuntut ilmu itu wajib atas setiap muslim."
                  (HR. Ibnu Majah)
                </p>
            </div>
        </div>
    </div>
</section>
<section id="kajian-muslimah" class="section_gap" style="background-color: #fff;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 text-center">
                <div class="section_title">
                    <h2 class="title_color">Kajian Spesial Muslimah</h2>
                    <p class="lead" style="color: #555;">
                        Sebuah wadah istimewa bagi para muslimah untuk bersama-sama memperkaya jiwa, 
                        memperdalam ilmu, dan menguatkan ukhuwah. Jadikan setiap langkah kita lebih bermakna 
                        dengan menimba cahaya ilmu di taman-taman surga.
                    </p>
                    <div class="quote-box">
                        <p class="mb-1">Rasulullah ﷺ bersabda:</p>
                        <h4>"Menuntut ilmu itu wajib atas setiap muslim."</h4>
                        <span class="text-muted">(HR. Ibnu Majah)</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center schedule-info-wrapper mt-5">
            <div class="col-lg-3 col-md-6 info-item">
                <i class="fas fa-calendar-week"></i>
                <h6>HARI</h6>
                <p>Senin - Kamis</p>
            </div>
            <div class="col-lg-3 col-md-6 info-item">
                <i class="fas fa-clock"></i>
                <h6>WAKTU</h6>
                <p>09:30 - 11:00 WIB</p>
            </div>
            <div class="col-lg-3 col-md-6 info-item">
                <i class="fas fa-map-marker-alt"></i>
                <h6>LOKASI</h6>
                <p>Masjid Daarussalaam</p>
            </div>
        </div>

        <div class="row justify-content-center mt-5">
            <div class="col-lg-10 text-center">
                <h3 class="title_color mb-4">Bersama Para Asatidz & Ustadzah</h3>

                {{-- Cek apakah ada data pengajar --}}
                @if(isset($pengajars) && $pengajars->isNotEmpty())
                    <div class="testimonial_slider owl-carousel">

                        {{-- Looping untuk setiap data pengajar --}}
                        @foreach($pengajars as $pengajar)
                        <div class="item">
                            <div class="ustadz-card">
                                <div class="ustadz-image">
                                    {{-- Menampilkan foto pengajar atau placeholder jika tidak ada foto --}}
                                    <img src="{{ $pengajar->foto_pengajar ? asset('pengajar/' . $pengajar->foto_pengajar) : 'https://placehold.co/200x200/f3b61f/white?text=' . substr($pengajar->nama_pengajar, 0, 1) }}" alt="Foto {{ $pengajar->nama_pengajar }}">
                                </div>
                                <div class="ustadz-info">
                                    {{-- Menampilkan nama pengajar --}}
                                    <h5>{{ $pengajar->nama_pengajar }}</h5>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>
                @else
                    {{-- Pesan jika tidak ada data pengajar --}}
                    <p>Data pengajar belum tersedia saat ini.</p>
                @endif
                
            </div>
        </div>


        <div class="row justify-content-center mt-5">
             <div class="col-12 text-center mb-4">
                <h3 class="title_color">Tema Kajian Pilihan</h3>
            </div>
            <div class="row g-4">
                 <div class="col-lg-4 col-md-6">
                    <div class="topic-card">
                        <div class="topic-icon"><i class="fas fa-quran"></i></div>
                        <h5>Kajian Tadabbur Al-Qur'ani</h5>
                        <p>Menyelami makna dan hikmah di setiap ayat suci Al-Qur'an untuk menjadi petunjuk dalam kehidupan.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="topic-card">
                        <div class="topic-icon"><i class="fas fa-balance-scale"></i></div>
                        <h5>Kajian Fiqih Muslimah</h5>
                        <p>Membahas hukum-hukum praktis seputar ibadah dan keseharian khusus bagi wanita menurut syariat Islam.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="topic-card">
                        <div class="topic-icon"><i class="fas fa-female"></i></div>
                        <h5>Fiqih Wanita Kontemporer</h5>
                        <p>Mengupas tuntas berbagai persoalan modern yang dihadapi wanita dari sudut pandang fiqih yang relevan.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="topic-card">
                        <div class="topic-icon"><i class="fas fa-history"></i></div>
                        <h5>Biografi Shahabiyah Nabi</h5>
                        <p>Meneladani keteguhan iman dan mulianya akhlak para wanita hebat di sekitar Rasulullah ﷺ.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="topic-card">
                        <div class="topic-icon"><i class="fas fa-leaf"></i></div>
                        <h5>Thibbun Nabawi</h5>
                        <p>Mengenal metode pengobatan dan gaya hidup sehat sesuai sunnah Nabi untuk kesehatan jasmani dan rohani.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <p class="lead" style="font-size: 1.1rem; color: #555;">
                Mari luangkan waktu sejenak dari kesibukan dunia untuk mengisi kembali bekal akhirat kita. 
                Kami menanti kehadiran Anda.
            </p>
        </div>
    </div>
</section>

<style>
    .quote-box {
        margin-top: 30px;
        padding: 20px;
        border-left: 5px solid #f3b61f;
        background-color: #f9f9ff;
        border-radius: 0 8px 8px 0;
    }
    .quote-box h4 {
        font-style: italic;
        color: #333;
        font-weight: 600;
    }

    .schedule-info-wrapper {
        padding: 25px 15px;
        background: linear-gradient(45deg, #343a40, #495057);
        border-radius: 12px;
        color: #fff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .info-item {
        text-align: center;
        border-right: 1px solid rgba(255, 255, 255, 0.1);
    }
    .info-item:last-child {
        border-right: none;
    }
    .info-item i {
        font-size: 2.5rem;
        color: #f3b61f;
        margin-bottom: 15px;
    }
    .info-item h6 {
        font-size: 0.9rem;
        letter-spacing: 1px;
        color: rgba(255, 255, 255, 0.7);
        font-weight: 600;
    }
    .info-item p {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0;
    }

    .topic-card {
        background-color: #fff;
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.07);
        transition: all 0.3s ease;
        height: 100%;
        border-bottom: 4px solid #f3b61f;
    }
    .topic-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1);
    }
    .topic-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 25px;
        background-color: #f3b61f;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
    }
    .topic-card h5 {
        font-weight: 700;
        margin-bottom: 15px;
        color: #333;
    }
    .topic-card p {
        color: #6c757d;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    @media (max-width: 767px) {
        .info-item {
            border-right: none;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
    }
</style>
@endsection
@push('scripts')
<script>
$(document).ready(function(){
  $(".testimonial_slider").owlCarousel({
    items: 3,              // jumlah card yg tampil
    margin: 20,            // jarak antar card
    loop: true,            // looping terus
    autoplay: true,        // otomatis jalan
    autoplayTimeout: 3000, // ganti tiap 3 detik
    responsive:{
        0:{ items:1 },
        768:{ items:2 },
        992:{ items:3 }
    }
  });
});
</script>
@endpush