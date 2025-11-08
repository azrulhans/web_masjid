@extends('landingPages.layouts.main')

@section('content')
{{-- banner --}}
<section style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                url('{{ asset('banner/masjid4.jpg') }}') no-repeat center center/cover; 
                color: #fff; min-height: 800px; ">
    <div class="booking_table d_flex align-items-center">
        <div class="overlay bg-parallax" data-stellar-ratio="0.9"></div>
        <div class="container">
            <div class="banner_content text-center text-white">
                <h6>Selalu Terhubung Dengan Kami</h6>
                <h2 class="mb-3">Hubungi Kami</h2>
                <p class="fst-italic">
               Kami senantiasa terbuka untuk pertanyaan, saran, dan kerja sama. 
               Silakan hubungi kami melalui informasi di bawah ini.
                </p>
            </div>
        </div>
    </div>
</section>
<section class="contact_area section_gap">
    <div class="container">
        <div class="row">
            <!-- Form Hubungi -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="contact_form_wrapper shadow-lg p-4 rounded" style="background-color: #f3b61f;">
                    <h4 class="mb-4">Hubungi Kami</h4>
                    <form action="{{route('halaman-kontak-email')}}" method="post">
                        @csrf
                        <div class="mb-3">
                            <input type="text" class="form-control" name="name" placeholder="Nama Lengkap" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" name="email" placeholder="Alamat Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" name="subject" placeholder="Subjek" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" name="message" rows="5" placeholder="Pesan Anda" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-light w-100">Kirim Pesan</button>
                    </form>
                </div>
            </div>

            <!-- Info Kontak -->
            <div class="col-lg-6">
                <div class="contact_info_wrapper">
                    <div class="info_item">
                        <i class="lnr lnr-home"></i>
                        <h6>Alamat Kami</h6>
                        <p>Perumahan Griya Tugu Asri, Jl. Kelapa Dua, Kel. Tugu, Kec. Cimanggis, Kota Depok, Jawa Barat 16451</p>
                    </div>
                    <div class="info_item">
                        <i class="lnr lnr-phone-handset"></i>
                        <h6>Telepon</h6>
                        <p><a href="tel:081226806050">0812-2680-6050</a></p>
                    </div>
                    <div class="info_item">
                        <i class="fas fa-share-alt"></i>
                        <h6>Media Sosial</h6>
                        <ul class="list-unstyled social-links">
                            <li>
                                <a href="https://www.youtube.com/@MasjidDaarussalaamGTA" target="_blank">
                                    <i class="fab fa-youtube"></i> Youtube
                                </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/masjid_gta" target="_blank">
                                    <i class="fab fa-instagram"></i> Instagram
                                </a>
                            </li>
                            <li>
                                <a href="http://tiktok.com/@masjid_gta" target="_blank">
                                    <i class="fab fa-tiktok"></i> TikTok
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map di bawah -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="map-responsive shadow-lg">
                    <iframe 
                       src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63443.78009038731!2d106.76878452167968!3d-6.36346239999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ec14cf3ec695%3A0xb19d3b8004c4e599!2sMasjid%20Jami&#39;%20Darussalam%20GTA!5e0!3m2!1sen!2sid!4v1759131143710!5m2!1sen!2sid" 
                       width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="successModalLabel">Pesan Terkirim!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{ session('success') }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal Error -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-danger">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Gagal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        {{ session('error') ?? 'Data tidak terkirim. Coba lagi.' }}
      </div>
    </div>
  </div>
</div>

<style>
    .map-responsive {
        overflow: hidden;
        position: relative;
        height: 450px;
        border-radius: 10px;
    }
    .map-responsive iframe {
        left: 0;
        top: 0;
        height: 100%;
        width: 100%;
        position: absolute;
    }

    .contact_info_wrapper {
        background: #f9f9ff;
        padding: 30px;
        border-radius: 10px;
        height: 100%;
    }

    .contact_form_wrapper {
        background: #fff;
        border-radius: 10px;
    }

    .info_item {
        position: relative;
        padding-left: 50px;
        margin-bottom: 25px;
    }
    .info_item:last-child {
        margin-bottom: 0;
    }

    .info_item i {
        position: absolute;
        left: 0;
        top: 0;
        font-size: 24px;
        color: #f3b61f;
    }

    .info_item h6 {
        font-size: 16px;
        font-weight: 700;
        color: #222;
        margin-bottom: 5px;
    }

    .info_item p, .info_item a {
        font-size: 15px;
        color: #777;
        margin-bottom: 0;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .info_item a:hover {
        color: #f3b61f;
    }

    .social-links {
        padding-left: 0;
        list-style: none;
    }
    .social-links li {
        margin-bottom: 10px;
    }
    .social-links li:last-child {
        margin-bottom: 0;
    }
    .social-links a i {
        font-size: 16px !important;
        margin-right: 10px;
    }
</style>
@push('scripts')
<script>
    @if(session()->has('success'))
        var successModal = new bootstrap.Modal(document.getElementById('successModal'), {});
        successModal.show();
    @endif
       @if(session()->has('error'))
        var errorModal = new bootstrap.Modal(document.getElementById('errorModal'), {});
        errorModal.show();
    @endif
</script>
@endpush
@endsection
