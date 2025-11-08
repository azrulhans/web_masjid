@extends('landingPages.layouts.main')

@section('content')
{{-- banner --}}
<section style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                url('{{ asset('banner/masjid3.jpg') }}') no-repeat center center/cover; 
                color: #fff; min-height: 800px; ">
    <div class="booking_table d_flex align-items-center">
        <div class="overlay bg-parallax" data-stellar-ratio="0.9"></div>
        <div class="container">
            <div class="banner_content text-center text-white">
                <h6>Masjid Daarussalaam - Griya Tugu Asri</h6>
                <h2 class="mb-3">Program Kajian Rutin</h2>
                <p class="fst-italic">
                     "Allah akan meninggikan orang-orang yang beriman di antaramu dan orang-orang yang diberi ilmu pengetahuan beberapa derajat."
                   <br><small>(QS. Al-Mujadilah: 11)</small>
                </p>
            </div>
        </div>
    </div>
</section>
<section id="kajian-rutin" class="section_gap" style="background-color: #f9f9ff;">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color">Program Kajian Rutin</h2>
            {{-- <p>
                "Allah akan meninggikan orang-orang yang beriman di antaramu dan orang-orang yang diberi ilmu pengetahuan beberapa derajat."
                <br><small>(QS. Al-Mujadilah: 11)</small>
            </p> --}}
            <p>
                Menuntut ilmu adalah jalan menuju ridha Allah, cahaya yang menerangi hati, 
                serta bekal untuk kehidupan dunia dan akhirat. Mari hadirkan hati kita, 
                lengkapi iman dengan ilmu, dan bersama-sama memperdalam pemahaman agama.
            </p>
        </div>

        <div class="row justify-content-center g-4 mt-5">
            <div class="col-md-6 col-lg-3">
                <div class="schedule-card text-center">
                    <div class="card-header">
                        <i class="fas fa-calendar-day"></i>
                        <h5 class="mb-0">SELASA</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">Ba’da Maghrib</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="schedule-card text-center">
                    <div class="card-header">
                        <i class="fas fa-calendar-day"></i>
                        <h5 class="mb-0">JUM'AT</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">Ba’da Maghrib</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="schedule-card text-center">
                    <div class="card-header">
                        <i class="fas fa-calendar-day"></i>
                        <h5 class="mb-0">SABTU</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">Ba’da Subuh & Maghrib</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="schedule-card text-center">
                    <div class="card-header">
                        <i class="fas fa-calendar-day"></i>
                        <h5 class="mb-0">AHAD</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">Ba’da Subuh & Maghrib</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center mt-5">
            <div class="col-lg-10">
                <div class="topics-wrapper">
                    <h3 class="text-center topics-title">Tema Kajian Umum</h3>
                    <p class="text-center mb-4">
                        Rasulullah ﷺ bersabda: 
                        <br>
                        <em>“Barang siapa menempuh jalan untuk mencari ilmu, maka Allah akan memudahkan baginya jalan menuju surga.”</em> 
                        <br><small>(HR. Muslim)</small>
                    </p>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="topic-list">
                                <li><i class="fas fa-book-open"></i> Kajian Tarikh Dunia Islam</li>
                                <li><i class="fas fa-book-open"></i> Fikih Prioritas</li>
                                <li><i class="fas fa-book-open"></i> Kajian Aqidah Aswaja</li>
                                <li><i class="fas fa-book-open"></i> Ensiklopedia Akhir Jaman</li>
                                <li><i class="fas fa-book-open"></i> Kajian Aqidah Tematik</li>
                                <li><i class="fas fa-book-open"></i> Tadabbur Al-Quran Tematik</li>
                                <li><i class="fas fa-book-open"></i> Kitab Ayyuhal Walad</li>
                                <li><i class="fas fa-book-open"></i> Al-Quran Yang Ditinggalkan</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="topic-list">
                                <li><i class="fas fa-book-open"></i> Kitab Al-Riyadh Al-Shalihin</li>
                                <li><i class="fas fa-book-open"></i> Fikih Siroh Nabawiyyah</li>
                                <li><i class="fas fa-book-open"></i> Sebab Terhindar Siksa Kubur</li>
                                <li><i class="fas fa-book-open"></i> Fikih Perbandingan Mazhab</li>
                                <li><i class="fas fa-book-open"></i> Kitab Al-Adab Al-Mufrod</li>
                                <li><i class="fas fa-book-open"></i> Fiqih Manhaji Asy-Syafi'iyah</li>
                                <li><i class="fas fa-book-open"></i> Ahlussunah Waljama’ah</li>
                            </ul>
                        </div>
                    </div>
                    <p class="text-center mt-4">
                        Mari bersama-sama meraih keberkahan ilmu, memperkuat iman, 
                        dan meneladani Rasulullah ﷺ melalui majelis ilmu yang penuh hikmah ini.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>



{{-- Pastikan Font Awesome sudah terpasang di template utama Anda --}}
<style>
    .schedule-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        overflow: hidden; /* Agar border-radius pada header bekerja */
    }
    .schedule-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }
    .schedule-card .card-header {
        background: linear-gradient(45deg, #f3b61f, #e3a81a);
        color: #fff;
        padding: 20px;
        border-bottom: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .schedule-card .card-header i {
        font-size: 2rem;
        margin-bottom: 10px;
    }
     .schedule-card .card-header h5 {
        font-weight: 700;
        font-size: 1.2rem;
    }
    .schedule-card .card-body {
        padding: 15px;
        font-size: 1rem;
        color: #555;
        background-color: #fff;
    }

    .topics-wrapper {
        background: #fff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        border-top: 5px solid #f3b61f;
    }
    .topics-title {
        font-weight: 700;
        margin-bottom: 30px;
        position: relative;
        display: inline-block;
        text-align: center;  
    }
    .topics-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background-color: #f3b61f;
    }
    .topic-list {
        list-style: none;
        padding-left: 0;
    }
    .topic-list li {
        padding: 12px 0;
        border-bottom: 1px dashed #eee;
        display: flex;
        align-items: center;
        font-size: 1rem;
    }
     .topic-list li:last-child {
        border-bottom: none;
    }
    .topic-list li i {
        color: #f3b61f;
        margin-right: 15px;
        font-size: 1.1rem;
        width: 20px; /* Memberi lebar tetap agar teks rata */
    }
</style>

@endsection