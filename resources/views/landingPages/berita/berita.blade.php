@extends('landingPages.layouts.main')

@section('content')
{{-- banner --}}
<section style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                url('{{ asset('banner/masjid1.jpg') }}') no-repeat center center/cover; 
                color: #fff; min-height: 800px; ">
    <div class="booking_table d_flex align-items-center">
        <div class="overlay bg-parallax" data-stellar-ratio="0.9"></div>
        <div class="container">
            <div class="banner_content text-center text-white">
                <h6>Kumpulan Informasi & Berita Terkini</h6>
                <h2 class="mb-3">Berita & Informasi Terkini</h2>
                <p class="fst-italic">
                Ikuti perkembangan kegiatan, pengumuman penting, dan 
                artikel bermanfaat langsung dari Masjid Daarussalaam.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="latest_blog_area section_gap">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color">Kabar Terbaru dari Masjid</h2>
            <p>Jelajahi berbagai kegiatan dan informasi yang telah kami rangkum untuk Anda.</p>
        </div>
        
        <div class="row mb-5 align-items-stretch">
            {{-- Ganti $beritas dengan variabel dari controller Anda --}}
            {{-- @php
            // Data dummy untuk demonstrasi, ganti dengan data asli Anda
            $beritas = [
                (object)['gambar_berita' => null, 'judul_berita' => 'Kajian Spesial Awal Bulan Bersama Ustadz Ternama', 'isi_berita' => 'Antusiasme jamaah terlihat jelas saat...', 'tanggal_publikasi' => now()],
                (object)['gambar_berita' => null, 'judul_berita' => 'Program NgaNgop: Ngaji Santai Penuh Makna', 'isi_berita' => 'Inovasi baru dari DKM Daarussalaam...', 'tanggal_publikasi' => now()->subDays(5)],
                (object)['gambar_berita' => null, 'judul_berita' => 'Renovasi Area Wudhu Selesai dan Siap Digunakan', 'isi_berita' => 'Alhamdulillah, proses renovasi telah rampung...', 'tanggal_publikasi' => now()->subDays(10)],
                (object)['gambar_berita' => null, 'judul_berita' => 'Kajian Muslimah: Fiqih Wanita Kontemporer', 'isi_berita' => 'Membahas isu-isu modern yang relevan...', 'tanggal_publikasi' => now()->subDays(15)],
            ];
            @endphp --}}

            @forelse ($beritas as $berita)
            <div class="col-lg-3 col-md-6 mb-4 d-flex">
                <div class="single-recent-blog-post card-view">
                    <div class="thumb">
                        @if($berita->gambar_berita)
                            <img class="img-fluid" src="{{ asset('berita/' . $berita->gambar_berita) }}" alt="Post">
                        @else
                            <img class="img-fluid" src="https://placehold.co/600x400/f3b61f/white?text=Berita" alt="Post">
                        @endif
                    </div>
                    <div class="details">
                        <div class="tags">
                            <a href="#" class="button_hover tag_btn">{{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->isoFormat('D MMMM YYYY') }}</a>
                        </div>
                        <a href="{{ route('halaman-berita-show', $berita->id) }}"><h4 class="sec_h4">{{ $berita->judul_berita }}</h4></a>
                        {{-- <p>{{ Str::limit($berita->isi_berita, 100) }}</p> --}}
                        <a href="{{ route('halaman-berita-show', $berita->id) }}" class="template-btn">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <p class="text-center">Saat ini belum tersedia..</p>
            </div>
            @endforelse
        </div>
        {{-- 🔥 Pagination --}}
        <div class="d-flex justify-content-center mt-3">
            {{ $beritas->links('pagination::bootstrap-5') }}
        </div>
        {{-- <nav class="blog-pagination justify-content-center d-flex">
            <ul class="pagination">
                <li class="page-item">
                    <a href="#" class="page-link" aria-label="Previous">
                        <span aria-hidden="true"><span class="lnr lnr-chevron-left"></span></span>
                    </a>
                </li>
                <li class="page-item active"><a href="#" class="page-link">01</a></li>
                <li class="page-item"><a href="#" class="page-link">02</a></li>
                <li class="page-item"><a href="#" class="page-link">03</a></li>
                <li class="page-item">
                    <a href="#" class="page-link" aria-label="Next">
                        <span aria-hidden="true"><span class="lnr lnr-chevron-right"></span></span>
                    </a>
                </li>
            </ul>
        </nav> --}}

    </div>
</section>

<style>
    /* Card View Style */
    .card-view {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.07);
        overflow: hidden;
        transition: all 0.4s ease;
        width: 100%;
        display: flex;
        flex-direction: column;
    }
    .card-view:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }
    .card-view .thumb {
        overflow: hidden;
        height: 200px; /* Tinggi gambar seragam */
    }
    .card-view .thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Agar gambar tidak gepeng */
        transition: transform 0.4s ease;
    }
    .card-view:hover .thumb img {
        transform: scale(1.1);
    }
    .card-view .details {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .card-view .tags .tag_btn {
        background: #f3b61f;
        color: #fff;
        padding: 4px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .card-view .sec_h4 {
        margin-top: 15px;
        margin-bottom: 15px;
        font-size: 1.25rem;
        color: #222;
        transition: color 0.3s ease;
    }
     .card-view:hover .sec_h4 {
        color: #f3b61f;
    }
    .card-view p {
        flex-grow: 1; /* Mendorong tombol ke bawah */
        color: #6c757d;
        margin-bottom: 20px;
    }
    .card-view .template-btn {
        font-weight: 600;
        color: #f3b61f;
        text-decoration: none;
        align-self: flex-start; /* Tombol rata kiri */
    }
    .card-view .template-btn:hover {
        color: #222;
    }
    /* Pagination Style */
    .blog-pagination .page-item.active .page-link {
        background-color: #f3b61f;
        border-color: #f3b61f;
        color: #fff;
    }
    .blog-pagination .page-link {
        color: #777;
    }
     .blog-pagination .page-link:hover {
        color: #f3b61f;
    }
     /* Pagination Custom Theme */
    .pagination {
        margin-top: 20px;
    }
    .pagination .page-link {
        color: #f3b61f; /* warna teks default */
        border: 1px solid #f3b61f;
        margin: 0 3px;
        border-radius: 5px;
        transition: 0.3s;
    }
    .pagination .page-link:hover {
        background-color: #f3b61f;
        color: #fff;
    }
    .pagination .page-item.active .page-link {
        background-color: #f3b61f;
        border-color: #f3b61f;
        color: #fff;
    }
    .pagination .page-item.disabled .page-link {
        color: #aaa;
        border-color: #ddd;
    }
</style>
@endsection