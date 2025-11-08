@extends('landingPages.layouts.main')

@section('content')
{{-- banner --}}
<section style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
               url('{{ asset('berita/' . $berita->gambar_berita) }}') no-repeat center center/cover; 
                color: #fff; min-height: 800px; ">
    <div class="booking_table d_flex align-items-center">
        <div class="overlay bg-parallax" data-stellar-ratio="0.9"></div>
        <div class="container">
            <div class="banner_content text-center text-white">
                {{-- <h6>Selalu Terhubung Dengan Kami</h6> --}}
                <h2 class="mb-3">{{ $berita->judul_berita }}</h2>
                <p class="fst-italic">
                 Dipublikasikan pada {{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->isoFormat('dddd, D MMMM YYYY') }}
                </p>
                 <!-- Tombol kembali -->
                <a href="{{ route('halaman-berita') }}" class="btn btn-light mt-3">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>
</section>

<section class="blog_area single-post-area section_gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 posts-list">
                <div class="single-post-item">
                    <div class="feature-img">
                        <img class="img-fluid rounded" src="{{ asset('berita/' . $berita->gambar_berita) }}" alt="{{ $berita->judul_berita }}">
                    </div>
                    <div class="blog_details">
                        <h2>{{ $berita->judul_berita }}</h2>
                        <ul class="blog-info-link mt-3 mb-4">
                            {{-- <li><a href="#"><i class="fa fa-user"></i> Oleh: {{ $berita->penulis }}</a></li> --}}
                            <li><a href="#"><i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->isoFormat('D MMMM YYYY') }}</a></li>
                        </ul>
                        <div class="post-content">
                            {{-- Tampilkan isi berita lengkap --}}
                            {!! $berita->isi_berita !!}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="blog_right_sidebar">
                    <aside class="single_sidebar_widget popular_post_widget">
                        <h3 class="widget_title">Berita Terbaru Lainnya</h3>
                        
                        @foreach($beritaTerbaru as $item)
                        <div class="media post_item">
                            <img src="{{ asset('berita/' . $item->gambar_berita) }}" alt="post" style="width: 100px; height: 60px; object-fit: cover;">
                            <div class="media-body">
                                <a href="{{ route('halaman-berita-show', $item->id) }}">
                                    <h3>{{ Str::limit($item->judul_berita, 40) }}</h3>
                                </a>
                                <p>{{ \Carbon\Carbon::parse($item->tanggal_publikasi)->diffForHumans() }}</p>
                            </div>
                        </div>
                        @endforeach
                        
                        <div class="br"></div>
                    </aside>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .single-post-area .blog_details {
        padding-top: 20px;
    }
    .single-post-area .blog_details h2 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 15px;
    }
    .blog-info-link {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .blog-info-link li {
        display: inline-block;
        margin-right: 20px;
    }
    .blog-info-link li a {
        color: #777;
    }
    .blog-info-link li a i {
        color: #f3b61f;
        margin-right: 8px;
    }
    .post-content {
        margin-top: 20px;
        color: #6c757d;
        line-height: 1.8;
        text-align: justify;  
    }
    .blog_right_sidebar {
        border: 1px solid #eeeeee;
        background: #f9f9ff;
        padding: 30px;
    }
    .widget_title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f3b61f;
        display: inline-block;
    }
    .popular_post_widget .post_item {
        margin-bottom: 20px;
    }
    .popular_post_widget .post_item .media-body {
        padding-left: 20px;
    }
    .popular_post_widget .post_item .media-body h3 {
        font-size: 16px;
        font-weight: 600;
        transition: color 0.3s ease;
    }
    .popular_post_widget .post_item .media-body h3:hover {
        color: #f3b61f;
    }
    .popular_post_widget .post_item .media-body p {
        font-size: 12px;
        color: #999;
    }
</style>
@endsection
