@extends('landingPages.layouts.main')

@section('content')
{{-- banner --}}
<section style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                url('{{ asset('img/ngangop/ngopi1.jpg') }}') no-repeat center center/cover; 
                color: #fff; min-height: 800px; ">
    <div class="booking_table d_flex align-items-center">
        <div class="overlay bg-parallax" data-stellar-ratio="0.9"></div>
        <div class="container">
            <div class="banner_content text-center text-white">
                <h6>Masjid Daarussalaam - Griya Tugu Asri</h6>
                <h2 class="mb-3">Ngaji Sambil Ngopi</h2>
                <p class="fst-italic">
                  Sebuah inovasi kajian keislaman yang menggabungkan 
                  suasana santai dengan semangat belajar mendalam. Program ini dirancang agar lebih <strong>interaktif, hangat, dan membumi</strong>—mendorong 
                  jamaah untuk aktif berdialog sambil menikmati kopi.
                </p>
            </div>
        </div>
    </div>
</section>
<section id="ngangop" class="section_gap" style="background-color: #fff;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="ngangop-image-wrapper">
                    <div>
                        {{-- <i class="fas fa-mug-hot"></i> --}}
                    </div>
                    <img src="{{asset('img/ngangop/ngopi2.jpg')}}" class="img-fluid rounded shadow-lg" alt="Suasana Kajian NgaNgop">
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="ngangop-content">
                    <div class="section_title">
                        <h2 class="title_color">NgaNgop</h2>
                        <h4 class="tagline">Ngaji Sambil Ngopi</h4>
                    </div>

                    <p class="intro-text">
                        Sebuah inovasi kajian keislaman yang menggabungkan suasana santai dengan semangat belajar mendalam. Program ini dirancang agar lebih <strong>interaktif, hangat, dan membumi</strong>—mendorong jamaah untuk aktif berdialog sambil menikmati kopi.
                    </p>

                    <ul class="feature-list">
                        <li>
                            <div class="icon-container"><i class="fas fa-comments"></i></div>
                            <div>
                                <h5>Dialog Interaktif</h5>
                                <p>Diskusi dua arah yang membuka ruang untuk bertanya dan berbagi pandangan.</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon-container"><i class="fas fa-lightbulb"></i></div>
                            <div>
                                <h5>Tema Relevan & Membumi</h5>
                                <p>Membahas isu-isu keseharian yang dekat dengan kehidupan kita.</p>
                            </div>
                        </li>
                         <li>
                            <div class="icon-container"><i class="fas fa-users"></i></div>
                            <div>
                                <h5>Mempererat Ukhuwah</h5>
                                <p>Membangun kebersamaan dalam komunitas yang solid dan peduli.</p>
                            </div>
                        </li>
                    </ul>

                    <div class="schedule-box">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Dilaksanakan setiap <strong>Awal Bulan (Hari Sabtu)</strong></span>
                    </div>

                    <p class="closing-text">
                        Terbuka untuk umum, ikhwan dan akhwat. Mari bergabung, berdiskusi, dan memperkaya wawasan dalam suasana penuh keakraban.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .ngangop-image-wrapper {
        position: relative;
        text-align: center;
    }
    .ngangop-image-wrapper .icon-background {
        position: absolute;
        top: -30px;
        left: -30px;
        width: 120px;
        height: 120px;
        background-color: #f3b61f;
        color: #fff;
        font-size: 3rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1;
    }
    .ngangop-image-wrapper img {
        position: relative;
        z-index: 2;
    }

    .ngangop-content .tagline {
        color: #f3b61f;
        font-weight: 700;
        margin-top: -10px;
        margin-bottom: 20px;
    }
    .ngangop-content .intro-text {
        font-size: 1.1rem;
        line-height: 1.7;
        color: #555;
    }

    .feature-list {
        list-style: none;
        padding-left: 0;
        margin-top: 30px;
    }
    .feature-list li {
        display: flex;
        align-items: flex-start;
        margin-bottom: 25px;
    }
    .feature-list .icon-container {
        flex-shrink: 0;
        width: 50px;
        height: 50px;
        background-color: #f9f9ff;
        border: 2px solid #f3b61f;
        color: #f3b61f;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 20px;
    }
    .feature-list h5 {
        font-weight: 700;
        margin-bottom: 5px;
    }
    .feature-list p {
        margin-bottom: 0;
        color: #6c757d;
    }

    .schedule-box {
        background-color: #f9f9ff;
        border-left: 5px solid #f3b61f;
        padding: 20px;
        margin-top: 30px;
        border-radius: 0 8px 8px 0;
        display: flex;
        align-items: center;
        font-size: 1.1rem;
    }
    .schedule-box i {
        color: #f3b61f;
        font-size: 1.5rem;
        margin-right: 15px;
    }

    .closing-text {
        margin-top: 30px;
        font-style: italic;
        color: #555;
    }
</style>

@endsection