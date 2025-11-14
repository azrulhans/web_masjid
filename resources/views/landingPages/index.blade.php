
@extends('landingPages.layouts.main')

@section('content')
<style>
    .banner_area {
        position: relative;
        min-height: 800px; /* Tinggi banner */
        overflow: hidden; /* Mencegah konten keluar dari area */
    }
    #bannerCarousel {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }
    .carousel-inner, .carousel-item {
        height: 100%;
    }
    .carousel-item img {
        width: 100%;
       min-height: 800px;
        object-fit: cover; /* Membuat gambar menutupi area tanpa gepeng */
    }
    
    /* Memastikan konten berada di atas carousel */
    .booking_table {
        position: relative;
        z-index: 2;
        width: 100%;
        min-height: 800px; /* Menyamakan tinggi dengan banner */
    }

    /* Overlay gelap yang berada di atas gambar */
    .booking_table .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        z-index: 3;
    }

    /* Memastikan konten teks berada di paling depan */
    .booking_table .container {
        position: relative;
        z-index: 4;
    }
    
    /* Memastikan tombol navigasi berada di paling depan dan bisa diklik */
    #bannerCarousel .carousel-control-prev,
    #bannerCarousel .carousel-control-next {
        z-index: 5;
    }
    .section_title h1 {
    font-size: 2.5rem;
    letter-spacing: 2px;
}

/* ===== Default (Desktop) ===== */
.mobile-header {
    display: none; /* disembunyikan di desktop */
}

/* ===== Responsive (Mobile) ===== */
@media (max-width: 768px) {
    .schedule-table,
    .schedule-table thead,
    .schedule-table tbody,
    .schedule-table th,
    .schedule-table td,
    .schedule-table tr {
        display: block;
        width: 100%;
    }

    .schedule-table thead {
        display: none;
    }

    .schedule-table tr {
        margin-bottom: 15px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 10px;
        background: #f8f9fa;
    }

    .schedule-table td {
        display: block;
        text-align: justify;
        border: none;
        padding: 10px;
        position: relative;
    }

    /* Header hari dan tanggal di mobile */
    .mobile-header {
        display: block; /* tampil di mobile */
        margin-bottom: 6px;
    }

    .mobile-header .day {
        font-weight: bold;
        font-size: 1rem;
        color: #000;
    }

    .mobile-header .date {
        color: #0d6efd;
        font-size: 0.85rem;
        margin-top: 2px;
        font-weight: bold;
    }

    .schedule-item .time {
        font-weight: bold;
        color: #28a745;
        display: block;
    }

    .schedule-item .topic {
        font-size: 14px;
    }

    .schedule-item .speaker {
        font-size: 13px;
        color: #6c757d;
    }
}




</style>

<section class="banner_area">
    <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('img/foto_gta.jpg') }}" class="d-block w-100" alt="Suasana Masjid 1">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('img/masjid2.png') }}" class="d-block w-100" alt="Suasana Masjid 2">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('banner/masjid2.jpg') }}" class="d-block w-100" alt="Suasana Masjid 2">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('banner/masjid2.jpg') }}" class="d-block w-100" alt="Suasana Masjid 2">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('banner/masjid3.jpg') }}" class="d-block w-100" alt="Suasana Masjid 3">
            </div>
            </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="booking_table d_flex align-items-center">
        <div class="overlay bg-parallax"></div>
        <div class="container">
            <div class="banner_content text-center">
                <h6>Masjid Daarussalaam - Griya Tugu Asri</h6>
                <h2>"Kebangkitan Peradaban Islam"</h2>
                <p>
                    <i>
                        Hanyalah yang memakmurkan masjid-masjid Allah ialah orang-orang yang beriman kepada Allah dan hari kemudian, serta tetap mendirikan shalat, menunaikan zakat dan tidak takut (kepada siapapun) selain Allah, maka merekalah yang termasuk golongan orang-orang yang selalu mendapat petunjuk (QS At-Taubah: 18)
                    </i>
                </p>
                <a href="#jadwal_kajian" class="btn btn-warning button_hover">Lihat Jadwal Kajian</a>
                <a href="#tentang" class="btn btn-warning button_hover">Lihat Selengkapnya</a>
            </div>
        </div>
    </div>
</section>
<!--================Banner Area =================-->
{{-- <style>
    .banner_area {
        position: relative;
        min-height: 85vh; /* Menentukan tinggi banner */
        overflow: hidden; 
    }
    #bannerCarousel {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }
    .carousel-inner, .carousel-item {
        height: 100%;
    }
    /* PERBAIKAN DI SINI */
    .carousel-item img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Membuat gambar menutupi area tanpa gepeng */
    }
    
    /* Bagian ini sudah benar */
    .booking_table {
        position: relative;
        z-index: 2;
        width: 100%;
        height: 100%;
        min-height: 85vh; 
        display: flex;
        align-items: center;
    }
    .booking_table .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        z-index: 3;
    }
    .booking_table .container {
        position: relative;
        z-index: 4;
    }
    #bannerCarousel .carousel-control-prev,
    #bannerCarousel .carousel-control-next {
        z-index: 5;
    }
    .banner_content {
        color: white;
    }
    .banner_content h2 {
        font-size: 3.5rem;
    }
    /* Menambahkan styling untuk button agar lebih terlihat */
    .button_hover {
        border: 2px solid #f3b61f;
        background-color: #f3b61f;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        margin: 5px;
        display: inline-block;
        transition: all 0.3s ease;
    }
    .button_hover:hover {
        background-color: transparent;
        color: #f3b61f;
    }
</style> --}}

<!--================Banner Area =================-->

<!--================ About History Area  =================-->
<section id="tentang" class="about_history_area section_gap">
    <div class="container">
        <div class="row">
            <div class="col-md-6 d_flex align-items-center">
                <div class="about_content">
                    <h2 class="title title_color">Tentang Masjid GTA,<br>Sejarah Kami,<br>Program Kerja Kami</h2>
                    <p>
                        Masjid Daarussalaam - GTA hadir dengan keinginan kuat memberikan manfaat yang lebih luas bagi ummat,
                        khususnya warga perumahan Griya Tugu Asri dan sekitarnya.<br>
                        Fungsi masjid bukan hanya untuk ibadah shalat dan zikir saja tapi juga termasuk ada fungsi pendidikan
                        dan peradaban Islam, sehingga sudah selayaknya masjid menjadi pusat kegiatan masyarakat serta
                        memberikan solusi bagi permasalahan di masyarakat.
                    </p>
                    
                </div>
            </div>
            <div class="col-md-6">
                <img class="img-fluid" src="{{ asset('frontend_assets/image/about_bg.jpg') }}" alt="img">
            </div>
        </div>
    </div>
</section>
<!--================ About History Area  =================-->

<!--================ Facilities Area  =================-->
<!--================ Rekening Area =================-->
    <section class="facilities_area section_gap">
    <div class="overlay bg-parallax"></div>
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_w">Rekening Zakat, Infaq, dan Wakaf</h2>
            <p style="color: white;">
                "Setiap orang akan berada di naungan amalan sedekahnya hingga ia mendapatkan keputusan di tengah-tengah manusia."
                <br>(HR. Ahmad)
            </p>
        </div>

        <div class="row align-items-center">
            <!-- Kolom QRIS -->
            <div class="col-lg-4 col-md-12 text-center mb-4">
                <div class="qris_box p-3 bg-white rounded shadow" style="max-width: 320px; margin: auto;">
                    <h4 class="mb-3" style="color:#333;">Scan QRIS Donasi</h4>
                    <img src="{{ asset('img/qris.jpg') }}" alt="QRIS Donasi" class="img-fluid rounded">
                </div>
            </div>

            <!-- Kolom Rekening -->
            <div class="col-lg-8 col-md-12">
                <div class="row">
                    <!-- Rekening Zakat -->
                    <div class="col-md-4 mb-4">
                        <div class="facilities_item p-3 text-center shadow rounded">
                            <h5 class="sec_h4"><img src="{{ asset('frontend_assets/image/bsi.jpg') }}" width="60px"> <br>REKENING ZAKAT</h5>
                            <h6 style="color: yellow; margin-top: 10px;">BANK SYARIAH INDONESIA</h6>
                            <h4 style="line-height: 1em; font-weight:bold;">7099 - 7999 - 21</h4>
                            <p style="line-height: 1em; font-size:14px;">a.n. ZAKAT DKM MASJID DAARUSSALAAM</p>
                        </div>
                    </div>

                    <!-- Rekening Infaq -->
                    <div class="col-md-4 mb-4">
                        <div class="facilities_item p-3 text-center shadow rounded">
                            <h5 class="sec_h4"><img src="{{ asset('frontend_assets/image/bsi.jpg') }}" width="60px"> <br>REKENING INFAQ</h5>
                            <h6 style="color: yellow; margin-top: 10px;">BANK SYARIAH INDONESIA</h6>
                            <h4 style="line-height: 1em; font-weight:bold;">7099 - 7999 - 13</h4>
                            <p style="line-height: 1em; font-size:14px;">a.n. INFAQ DKM MASJID DAARUSSALAAM</p>
                        </div>
                    </div>

                    <!-- Rekening Wakaf -->
                    <div class="col-md-4 mb-4">
                        <div class="facilities_item p-3 text-center shadow rounded">
                            <h5 class="sec_h4"><img src="{{ asset('frontend_assets/image/bsi.jpg') }}" width="60px"> <br>REKENING WAKAF</h5>
                            <h6 style="color: yellow; margin-top: 10px;">BANK SYARIAH INDONESIA</h6>
                            <h4 style="line-height: 1em; font-weight:bold;">7099 - 7999 - 05</h4>
                            <p style="line-height: 1em; font-size:14px;">a.n. WAQAF DKM MASJID DAARUSSALAAM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</section>
<!--================ End Rekening Area =================-->
<section class="testimonial_area section_gap" style="background-color: #f9f9ff;">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color">Pengisi Kajian Masjid Daarussalam-GTA</h2>
            <p>Deretan ulama dan ustadz berkompeten yang rutin mengisi kajian di Masjid Daarussalaam.</p>
        </div>
        
        <div class="testimonial_slider owl-carousel">
            @forelse ($ustadzs as $ustadz)
            <div class="item">
                <div class="ustadz-card">
                    <div class="ustadz-image">
                        @if($ustadz->foto_ustadz)
                            <img src="{{ asset('ustadz/' . $ustadz->foto_ustadz) }}" alt="{{ $ustadz->nama_ustadz }}">
                        @else
                            {{-- Placeholder jika tidak ada foto --}}
                            <img src="https://placehold.co/200x200/343a40/f3b61f?text={{ substr($ustadz->nama_ustadz, 0, 1) }}" alt="Foto Ustadz">
                        @endif
                    </div>
                    <div class="ustadz-info">
                        <h5>{{ $ustadz->nama_ustadz }}</h5>
                        <p>{{ $ustadz->keahlian }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="item">
                <p class="text-center">Data ustadz belum tersedia.</p>
            </div>
            @endforelse

        </div>
    </div>
</section>
<!--================ Facilities Area  =================-->
<!--================ Jadwal Kajian  =================-->

<!--================ Jadwal Kajian =================-->
{{-- CSS dari respons sebelumnya bisa diletakkan di sini atau di file CSS utama --}}
@push('styles')
<style>
    .calendar-wrapper {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        max-width: 1200px;
        margin: 0 auto;
    }
    .calendar-header {
        padding: 20px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #ddd;
    }
    .calendar-header h3 {
        margin: 0;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .calendar-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .calendar-table th {
        background-color: #f3b61f;
        color: #000;
        font-weight: 600;
        padding: 12px 8px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }
    .calendar-table td {
        border: 1px solid #e9ecef;
        height: 140px;
        padding: 8px;
        vertical-align: top;
        text-align: left;
        overflow: hidden;
    }
    .calendar-table .day-number {
        font-size: 0.9rem;
        font-weight: 500;
        color: #333;
    }
    .calendar-table .not-current-month {
        background-color: #fdfdfd;
    }
    .calendar-table .not-current-month .day-number {
        color: #aaa;
    }
    .event-item {
        margin-top: 5px;
        padding: 5px;
        background-color: #fff8e1;
        border-left: 3px solid #f3b61f;
        border-radius: 3px;
        font-size: 0.8rem;
    }
    .event-item strong {
        display: block;
        font-weight: 600;
        color: #000;
    }
    .event-item span, .event-item em {
        display: block;
        color: #555;
    }
    .event-item em {
        font-style: normal;
        color: #d9534f;
    }
</style>
@endpush


<section id="jadwal_kajian" style="background-color: #f3b61f;">
    <div class="container">
         <div class="section_title text-center mb-4">
            <h2 class="title_color">Jadwal Kajian Masjid Daarussalaam</h2>
            <p style="color: black;">
                Berikut adalah jadwal kajian rutin bulanan. Jadwal sewaktu-waktu dapat berubah.
            </p>
        </div>

        <div class="calendar-wrapper shadow-sm">
            <div class="calendar-header">
                <h3 class="text-uppercase">
                    <span class="icon-calendar"></span> {{ $date->translatedFormat('F Y') }}
                </h3>
            </div>

            <table class="table table-bordered calendar-table">
                <thead>
                    <tr>
                        @foreach($daysOrder as $dayName)
                            <th>{{ $dayName }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($period->chunk(7) as $week)
                        <tr>
                            @foreach($week as $day)
                                @php
                                    $isCurrentMonth = $day->month == $startOfMonth->month;
                                    $dayNumber = $day->format('j');
                                @endphp

                                <td class="{{ $isCurrentMonth ? '' : 'not-current-month' }}">
                                    
                                    <div class="day-number">{{ $dayNumber }}</div>

                                    @if($isCurrentMonth && isset($jadwals[$dayNumber]))
                                    
                                        @foreach($jadwals[$dayNumber] as $kajian)
                                            {{-- =============================================== --}}
                                            {{-- BLOK INI TELAH DISESUAIKAN DENGAN MODEL ANDA --}}
                                            {{-- =============================================== --}}
                                            <div class="event-item">
                                                <strong>{{ $kajian->kegiatan ?? 'Kajian' }}</strong>
                                                <span>{{ $kajian->pemateri }}</span>
                                                <span>{{ $kajian->tema }}</span>
                                                <em>{{ $kajian->waktu }}</em>
                                            </div>
                                            {{-- =============================================== --}}
                                        @endforeach
                                    @endif

                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>




<!--================ End Jadwal Kajian  =================-->


<!--================ End Pengisi Kajian Masjid =================-->

{{-- <!--================ Latest Blog Area  =================-->
<section class="latest_blog_area section_gap">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color">Artikel & Berita Terkini</h2>
            <p>Ringkasan kegiatan di Masjid Daarussalaam - GTA yang telah berlangsung.</p>
        </div>
        <div class="text-center">
            <i>Saat ini belum tersedia.</i>
        </div>
    </div>
</section> --}}
<style>
    .ustadz-card {
        text-align: center;
        padding: 20px;
        margin: 10px;
    }
    .ustadz-image {
        margin-bottom: 25px;
        position: relative;
        display: inline-block;
    }
    .ustadz-image img {
      
        border-radius: 10px;
        object-fit: cover;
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
{{-- /* css jadwal kajian */ --}}
<style>
    /* Mobile view */
@media (max-width: 768px) {
    .schedule-table,
    .schedule-table thead,
    .schedule-table tbody,
    .schedule-table th,
    .schedule-table td,
    .schedule-table tr {
        display: block;
        width: 100%;
    }

    /* Sembunyikan header tabel */
    .schedule-table thead {
        display: none;
    }

    /* Jadikan setiap cell card */
    .schedule-table tr {
        margin-bottom: 15px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 10px;
        background: #f8f9fa;
    }

    .schedule-table td {
        display: block;
        text-align: left;
        border: none;
        padding: 8px 10px;
        position: relative;
    }

    /* Tambahin hari dari data-label */
    .schedule-table td::before {
        /* content: attr(data-label); */
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
        
    }

    .schedule-item {
        margin-bottom: 8px;
    }

    .schedule-item .time {
        font-weight: bold;
        display: block;
        color: #007bff;
    }

    .schedule-item .topic {
        margin: 3px 0;
        font-size: 14px;
    }

    .schedule-item .speaker {
        font-size: 13px;
        color: #6c757d;
    }
    /* Tanggal tampil di bawah nama hari */
        .schedule-table td::after {
            content: attr(data-date);
            display: block;
            color: #0d6efd;
            font-size: 0.85rem;
            margin-bottom: 6px;
            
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
@endsection

