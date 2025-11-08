<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Berita: ') }} {{ $berita->judul_berita }}
        </h2>
    </x-slot>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Formulir Edit Berita</h5>
            </div>
            
            {{-- Menampilkan error validasi jika ada --}}
            @if ($errors->any())
                <div class="alert alert-danger m-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form untuk update, gunakan method POST dan @method('PUT') --}}
            <form action="{{ route('berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') {{-- Penting: ini memberi tahu Laravel bahwa ini adalah permintaan UPDATE --}}

                <div class="card-body">
                    <div class="mb-3">
                        <label for="judul_berita" class="form-label">Judul / Nama Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('judul_berita') is-invalid @enderror" id="judul_berita" name="judul_berita" value="{{ old('judul_berita', $berita->judul_berita) }}" placeholder="Masukkan judul berita" required>
                        @error('judul_berita')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_publikasi" class="form-label">Tanggal Publikasi <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_publikasi') is-invalid @enderror" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $berita->tanggal_publikasi) }}" required>
                         @error('tanggal_publikasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="isi_berita" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('isi_berita') is-invalid @enderror" id="isi_berita" name="isi_berita" rows="5" placeholder="Tulis deskripsi kegiatan" required>{{ old('isi_berita', $berita->isi_berita) }}</textarea>
                         @error('isi_berita')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="gambar_berita" class="form-label">Upload Dokumentasi Baru</label>
                        <input type="file" class="form-control @error('gambar_berita') is-invalid @enderror" id="gambar_berita" name="gambar_berita">
                        <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah gambar. Format yang diizinkan: JPG, JPEG, PNG. Ukuran maks: 2MB.</small>
                         @error('gambar_berita')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if($berita->gambar_berita)
                            <div class="mt-3">
                                <label class="form-label">Gambar Saat Ini:</label><br>
                                <img src="{{ asset('berita/' . $berita->gambar_berita) }}" alt="{{ $berita->judul_berita }}" width="150" class="img-thumbnail">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card-footer text-end">
                    <a href="{{ route('data_berita') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Perbarui Berita</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>