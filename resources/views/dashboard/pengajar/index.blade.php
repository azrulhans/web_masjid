<x-app-layout>
    @include('sweetalert::alert')
    <!-- Header Halaman -->
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Data Pengajar') }}
            </h2>
        </div>
    </x-slot>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <!-- Header Card -->
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold">Daftar Pengajar</h3>
                        <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addPengajarModal">
                            <i class="fas fa-plus-square"></i> Tambah Pengajar
                        </button>
                    </div>

                    <!-- Tabel Data -->
                    <div class="card-body overflow-x-auto">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama Pengajar</th>
                                    {{-- <th>Keahlian</th> --}}
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pengajars as $pengajar)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration + ($pengajars->currentPage()-1) * $pengajars->perPage() }}</td>
                                    <td class="text-center">
                                        @if($pengajar->foto_pengajar)
                                            <img src="{{ asset('pengajar/' . $pengajar->foto_pengajar) }}" alt="{{ $pengajar->nama_pengajar }}" class="rounded-circle mx-auto" width="60" height="60" style="object-fit: cover;">
                                        @else
                                            <img src="https://placehold.co/60x60/f3b61f/white?text={{ substr($pengajar->nama_pengajar, 0, 1) }}" alt="Foto" class="rounded-circle mx-auto">
                                        @endif
                                    </td>
                                    <td>{{ $pengajar->nama_pengajar }}</td>
                                    {{-- <td>{{ $pengajar->keahlian }}</td> --}}
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $pengajar->id }}">
                                            Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $pengajar->id }}">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal Edit Pengajar -->
                                <div class="modal fade" id="editModal{{ $pengajar->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('pengajar.update', $pengajar->id) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Data Pengajar</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama Pengajar</label>
                                                        <input type="text" name="nama_pengajar" value="{{ $pengajar->nama_pengajar }}" class="form-control" required>
                                                    </div>
                                                    {{-- <div class="mb-3">
                                                        <label class="form-label">Keahlian</label>
                                                        <input type="text" name="keahlian" value="{{ $pengajar->keahlian }}" class="form-control" placeholder="Contoh: Fiqih, Tafsir" required>
                                                    </div> --}}
                                                    <div class="mb-3">
                                                        <label class="form-label">Foto Pengajar (Opsional)</label>
                                                        <input type="file" name="foto_pengajar" class="form-control">
                                                        <small class="text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Hapus Pengajar -->
                                <div class="modal fade" id="deleteModal{{ $pengajar->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('pengajar.destroy', $pengajar->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Apakah Anda yakin ingin menghapus data <b>{{ $pengajar->nama_pengajar }}</b>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data pengajar.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                     <div class="card-footer bg-white">
                        {{ $pengajars->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Pengajar -->
    <div class="modal fade" id="addPengajarModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Pengajar Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formPengajar" action="{{ route('pengajar.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="nama_pengajar" class="form-label">Nama Pengajar</label>
                            <input type="text" class="form-control" id="nama_pengajar" name="nama_pengajar" placeholder="Masukkan nama lengkap & gelar" required>
                        </div>
                        {{-- <div class="mb-3">
                            <label for="keahlian" class="form-label">Keahlian</label>
                            <input type="text" class="form-control" id="keahlian" name="keahlian" placeholder="Contoh: Fiqih, Tafsir, Sirah" required>
                        </div> --}}
                        <div class="mb-3">
                            <label for="foto_pengajar" class="form-label">Foto Pengajar (Opsional)</label>
                            <input type="file" class="form-control" id="foto_pengajar" name="foto_pengajar" accept="image/*">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" form="formPengajar" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
