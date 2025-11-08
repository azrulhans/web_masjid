{{-- resources/views/frontend/profil.blade.php --}}
@extends('landingPages.layouts.main')

@section('content')

<!-- Banner Section -->
<section style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                url('{{ asset('banner/masjid7.jpg') }}') no-repeat center center/cover; 
                color: #fff; min-height: 800px; ">
    <div class="booking_table d_flex align-items-center">
        <div class="overlay bg-parallax" data-stellar-ratio="0.9"></div>
        <div class="container">
            <div class="banner_content text-center text-white">
                <h6>Masjid Daarussalaam - Griya Tugu Asri</h6>
                <h2 class="mb-3">Profil Masjid & Pengurus DKM</h2>
                <p class="fst-italic">
                    “Hanyalah yang memakmurkan masjid-masjid Allah ialah orang-orang yang beriman kepada Allah dan hari kemudian,
                    serta tetap mendirikan shalat, menunaikan zakat dan tidak takut (kepada siapapun) selain Allah,
                    maka merekalah yang termasuk golongan orang-orang yang selalu mendapat petunjuk (dari Allah Ta’ala).”
                    <br><small>(QS. At-Taubah: 18)</small>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Visi Misi -->
<section class="about_history_area section_gap">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-md-6">
                <div class="about_content">
                    <h2 class="title title_color mb-4">Visi & Misi</h2>
                    
                    <h4>Visi</h4>
                    <p>"Menjadi Masjid Percontohan untuk Lingkungan Pemukiman Bertaraf Nasional"</p>
                    
                    <h4 class="mt-4">Misi</h4>
                    <ol class="ps-3">
                        <li>Membangun pribadi, keluarga, jama'ah, dan masyarakat agar memiliki pemahaman ilmu dan pengamalan Islam yang benar berdasarkan Al Qur'an dan Hadist.</li>
                        <li>Memberikan pelayanan dalam melaksanakan ibadah mahdhoh (shalat, zakat, puasa, haji, tilawah, nikah, jinayah, dll).</li>
                        <li>Mendukung penguatan ekonomi, sosial, budaya, dan kesejahteraan.</li>
                        <li>Membangun ukhuwah Islamiyah dan persatuan serta memberikan rasa nyaman dan damai.</li>
                    </ol>
                </div>
            </div>
            <div class="col-md-6 text-center">
                <img class="img-fluid rounded shadow" src="{{ asset('frontend_assets/image/about_bg.jpg') }}" alt="Tentang Masjid">
            </div>
        </div>
    </div>
</section>

<section class="latest_blog_area" style="background-color: #f9f9ff;">
    <div class="container">
        <div class="section_title text-center mb-5">
            <h2 class="title_color">Struktur Pengurus DKM Daarussalaam</h2>
            <h6>Periode 2024 - 2028</h6>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header text-center" style="background-color: #f3b61f; color: #fff; border-bottom: 3px solid #d4a21a;">
                <h4 class="mb-0">DEWAN PIMPINAN</h4>
            </div>
            <div class="card-body p-4">
                <ul class="list-unstyled">
                    <li class="mb-2"><strong>PENASEHAT:</strong> Yayan Dharmawangsa, Muhaimin Iqbal, Valentino Dinsi, Hery Muhammad, Venny Zano, Nurmahmudi Ismail</li>
                    <hr>
                    <li class="mb-2"><strong>DEWAN SYARIAH:</strong> KH. Dr. Muslih Abdul Karim, MA, Ust. Fathuddin Ja’far, MA, Ust. Farid Nu’man, Ust. Hidayatullah Asy-Syirbuni</li>
                    <hr>
                    <div class="row text-center mt-3">
                        <div class="col-md-4 mb-3">
                            <h6 class="text-muted">KETUA</h6>
                            <h5>Bambang Priantono</h5>
                        </div>
                        <div class="col-md-4 mb-3">
                            <h6 class="text-muted">SEKERTARIS</h6>
                            <h5>Widodo Ponco Putro</h5>
                        </div>
                        <div class="col-md-4 mb-3">
                            <h6 class="text-muted">BENDAHARA</h6>
                            <h5>Bp. S Amoeng Wiyono</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
      <div class="row d-flex justify-content-center">
  <div class="col-lg-10">
    <div class="card shadow-sm">
      <div class="card-body p-0">
        <table class="table table-hover table-bordered mb-0">
          {{-- <thead class="bg-light text-dark text-center">
            <tr>
              <th style="width: 30%;">Biro</th>
              <th style="width: 25%;">Jabatan</th>
              <th>Nama</th>
            </tr>
          </thead> --}}
          <tbody>
            <!-- Bagian Sekretaris -->
            <tr class="table-section">
              <td colspan="3" class="text-white fw-bold text-center" 
                  style="background-color:#f3b61f;">
                <i class="fas fa-landmark"></i> BIRO DI BAWAH SEKRETARIS
              </td>
            </tr>
               <tr>
              <th style="width: 30%;">Biro</th>
              <th style="width: 25%;">Jabatan</th>
              <th>Nama</th>
            </tr>
            <tr>
              <td class="align-middle">Biro Kesekertariatan</td>
              <td>Ketua</td>
              <td>Dony Ilham Ratman</td>
            </tr>
            <tr>
              <td rowspan="2" class="align-middle">Biro Hukum dan Legal</td>
              <td>Ketua</td>
              <td>Edy Kurniawan</td>
            </tr>
            <tr>
              <td>Wakil</td>
              <td>Faisal</td>
            </tr>
            <tr>
              <td rowspan="2" class="align-middle">Biro Rumah Tangga dan Umum</td>
              <td>Ketua</td>
              <td>Darfin</td>
            </tr>
            <tr>
              <td>Staf</td>
              <td>Akad, Edi, Imron, Yanti</td>
            </tr>
            <tr>
              <td rowspan="2" class="align-middle">Biro Organisasi dan Monev</td>
              <td>Ketua</td>
              <td>Khairil Adha</td>
            </tr>
            <tr>
              <td>Wakil</td>
              <td>Erikal Mirtha</td>
            </tr>

            <!-- Bagian Bendahara -->
            <tr class="table-section">
              <td colspan="3" class="text-white fw-bold text-center" 
                  style="background-color:#f3b61f;">
                <i class="fas fa-landmark"></i> BIRO DI BAWAH BENDAHARA
              </td>
            </tr>
            <tr>
              <td class="align-middle">Biro Keuangan</td>
              <td>Ketua</td>
              <td>Yada Braguna</td>
            </tr>
            <tr>
              <td rowspan="2" class="align-middle">Biro Ziswaf dan Penggalangan Dana</td>
              <td>Ketua</td>
              <td>Tri Wahyu</td>
            </tr>
            <tr>
              <td>Wakil</td>
              <td>Dwi Marjono, Handri Rahmat Ilahi</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>


        <div class="row d-flex justify-content-center m-4">
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header text-center" style="background-color: #f3b61f; color: #fff;">
                        <h5 class="mb-0">KETUA BIDANG 1</h5>
                        <p class="mb-0 font-weight-bold">Bahrin Saifuddin</p>
                    </div>
                    <div class="card-body">
                        <strong>Biro Manajemen Sholat, Imam & Muadzin:</strong>
                        <ul class="list-unstyled ml-3">
                            <li>Ketua: Wiyanto Kalim</li>
                            <li>Wakil: Akhmad Maulana</li>
                        </ul><hr>
                        <strong>Biro Khotib, Kajian Rutin & Tabligh Akbar:</strong>
                         <ul class="list-unstyled ml-3">
                            <li>Ketua: Aldin Renata Dinta</li>
                            <li>Wk. Khotib: Fuad Harharah</li>
                            <li>Wk. Kajian: Sapta Nugraha</li>
                            <li>Wk. Tabligh: Jum’an Al Katiri, Jangkung Suwarno</li>
                        </ul><hr>
                        <strong>Biro Pendidikan:</strong>
                         <ul class="list-unstyled ml-3">
                            <li>Ketua: Isa Ismet Khumaedi</li>
                            <li>Wk. Kursus: Sang A. Fatahillah</li>
                            <li>Wk. Ma’had: Tosik Abdul Ghofur</li>
                            <li>Wk. CBQ: Bu Inayatul</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                 <div class="card shadow-sm h-100">
                    <div class="card-header text-center" style="background-color: #f3b61f; color: #fff;">
                        <h5 class="mb-0">KETUA BIDANG 2</h5>
                        <p class="mb-0 font-weight-bold">Salim Al Bakry</p>
                    </div>
                    <div class="card-body">
                        <strong>Biro Pendataan dan Pembinaan Warga:</strong>
                        <ul class="list-unstyled ml-3">
                            <li>Ketua: Bowo Wijanarko</li>
                            <li>Wakil: Ivan Yuswil, Fantoni Riska, Aris</li>
                        </ul><hr>
                        <strong>Biro Layanan Umum, Kesehatan, Sosial & Janaiz:</strong>
                         <ul class="list-unstyled ml-3">
                            <li>Ketua: Ernawan Prianto</li>
                            <li>Wakil: Dr. Lutfia Basalamah, Wiyanto Kalim, Syafruddin, Eny Sedianti, Reyda Yusuf</li>
                        </ul><hr>
                        <strong>Biro Penguatan Ekonomi:</strong>
                         <ul class="list-unstyled ml-3">
                            <li>Ketua: Handri Rahmat Ilahi</li>
                            <li>Wakil: Aries Permana, Hamzah</li>
                        </ul><hr>
                         <strong>Muslimah Masjid Daarussalaam:</strong>
                         <ul class="list-unstyled ml-3">
                            <li>Ketua: Farchanah</li>
                            <li>Sekertaris: Fetri</li>
                            <li>Bendahara: Diah Palipuri</li>
                            <li>Kajian: Fatimah Bazeid</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                 <div class="card shadow-sm h-100">
                    <div class="card-header text-center" style="background-color: #f3b61f; color: #fff;">
                        <h5 class="mb-0">KETUA BIDANG 3</h5>
                         <p class="mb-0 font-weight-bold">Budi Studiyanto</p>
                    </div>
                    <div class="card-body">
                        <strong>Biro Sarana dan Prasarana:</strong>
                        <ul class="list-unstyled ml-3">
                            <li>Ketua: Sri Hartono</li>
                            <li>Wk. Elektrik: Harry Antul, Suharto</li>
                            <li>Wk. Sipil & Mekanik: Mohammad Toha</li>
                        </ul><hr>
                        <strong>Biro Komunikasi, Multimedia dan IT:</strong>
                         <ul class="list-unstyled ml-3">
                            <li>Ketua: Edo Aprianto</li>
                            <li>Wakil: Umar Faruq Valentino, Huda Rabbani, Musyaffa Shidqi Imamuddin</li>
                        </ul><hr>
                        <strong>Biro Hubungan Kelembagaan & Eksternal:</strong>
                         <ul class="list-unstyled ml-3">
                            <li>Ketua: Bayu Wirawan</li>
                            <li>Wakil: Ammar</li>
                        </ul><hr>
                        <strong>Remaja Masjid Daarussalaam:</strong>
                         <ul class="list-unstyled ml-3">
                            <li>Pembina: Edo Aprianto</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- <style>
    /* Style untuk accordion agar lebih rapi */
    .accordion .card {
        border: 1px solid #e3e6f0;
        box-shadow: none;
    }
    .accordion .card-header {
        padding: .75rem 1.25rem;
    }
    .accordion .btn-link {
        font-weight: 600;
        color: #5a5c69;
        text-decoration: none;
    }
    .accordion .btn-link:hover {
        text-decoration: none;
    }
    .accordion .btn-link.collapsed::after {
        content: '\25BC'; /* Panah ke bawah */
        float: right;
        color: #858796;
    }
    .accordion .btn-link::after {
        content: '\25B2'; /* Panah ke atas */
        float: right;
        color: #858796;
    }
</style> --}}
 <style>
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }
        .table .thead-dark th {
            background-color: #343a40;
            color: #fff;
            border-color: #454d55;
        }
        .table-header-group td {
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }
        .table td, 
        .table th {
            vertical-align: middle;
        }
    </style>

@endsection
