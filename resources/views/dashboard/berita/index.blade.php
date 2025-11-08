<x-app-layout>
    @include('sweetalert::alert')
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Informasi & Berita') }}
            </h2>
        </div>
    </x-slot>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    
                    <div class="card-header bg-white border-bottom-0 pt-3">
                        <a href="{{route('data_berita.create')}}" class="btn btn-primary">
                            <i class="fas fa-plus-square"></i> Tambah Berita
                        </a>
                    </div>

                    <div class="card-body overflow-x-auto d-none d-md-block">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th>Nama Kegiatan</th>
                                    <th>Tanggal</th>
                                    <th>Deskripsi</th>
                                    <th>Dokumentasi</th>
                                    <th style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($beritas as $berita)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration + ($beritas->currentPage()-1) * $beritas->perPage() }}</td>
                                        <td>{{ $berita->judul_berita }}</td>
                                        <td>{{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->translatedFormat('d F Y') }}</td>
                                        <td>{{ Str::limit($berita->isi_berita, 100) }}</td>
                                        <td>
                                            @if($berita->gambar_berita)
                                                <img src="{{ asset('berita/' . $berita->gambar_berita) }}" width="80" class="rounded">
                                            @else
                                                <span class="text-muted">Tidak ada</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{-- [DIUBAH] Tombol edit sekarang mengarah ke route edit --}}
                                            <a href="{{ route('berita.edit', $berita->id) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                              <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $berita->id }}">Hapus</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">Belum ada data berita.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="card-body d-md-none">
                        @forelse ($beritas as $berita)
                            <div class="card mb-3 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1 me-3">
                                            <h5 class="card-title fw-bold">{{ $berita->judul_berita }}</h5>
                                            <h6 class="card-subtitle mb-2 text-muted small">
                                                <i class="fas fa-calendar-alt me-1"></i>
                                                {{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->translatedFormat('d F Y') }}
                                            </h6>
                                            <p class="card-text small mt-2">{{ Str::limit($berita->isi_berita, 120) }}</p>
                                        </div>

                                        @if($berita->gambar_berita)
                                            <img src="{{ asset('berita/' . $berita->gambar_berita) }}" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                        @endif
                                    </div>
                                    
                                    <div class="mt-3 text-end border-top pt-2">
                                       <a href="{{ route('berita.edit', $berita->id) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $berita->id }}">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center p-4">
                                <p>Belum ada data berita.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-end">
                            {{ $beritas->links() }}
                        </div>
                    </div>
                </div>
                </div>
        </div>
    </div>

    {{-- <div class="modal fade" id="addBeritaModal" tabindex="-1" aria-labelledby="addBeritaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addBeritaModalLabel">Tambah Berita Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formBerita" action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="judul_berita" class="form-label">Judul / Nama Kegiatan</label>
                            <input type="text" class="form-control" id="judul_berita" name="judul_berita" placeholder="Masukkan judul berita" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_publikasi" class="form-label">Tanggal Publikasi</label>
                            <input type="date" class="form-control" id="tanggal_publikasi" name="tanggal_publikasi" required>
                        </div>
                        <div class="mb-3">
                            <label for="isi_berita" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="isi_berita" name="isi_berita" rows="4" placeholder="Tulis deskripsi kegiatan" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="gambar_berita" class="form-label">Upload Dokumentasi</label>
                            <input type="file" class="form-control" id="gambar_berita" name="gambar_berita" accept="image/*">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" form="formBerita" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div> --}}

    @foreach ($beritas as $berita)
        {{-- <div class="modal fade" id="editModal{{ $berita->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="{{ route('berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Berita</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Judul</label>
                                <input type="text" name="judul_berita" value="{{ $berita->judul_berita }}" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Isi Berita</label>
                                <textarea name="isi_berita" class="form-control" rows="4" required>{{ $berita->isi_berita }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label>Tanggal Publikasi</label>
                                <input type="date" name="tanggal_publikasi" value="{{ $berita->tanggal_publikasi }}" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Gambar Berita</label>
                                <input type="file" name="gambar_berita" class="form-control">
                                @if($berita->gambar_berita)
                                    <small class="text-muted mt-1 d-block">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                                    <img src="{{ asset('berita/' . $berita->gambar_berita) }}" class="img-thumbnail mt-2" width="150">
                                @endif
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div> --}}

        <div class="modal fade" id="deleteModal{{ $berita->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('berita.destroy', $berita->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header">
                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            Apakah Anda yakin ingin menghapus <b>{{ $berita->judul_berita }}</b>?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

</x-app-layout>