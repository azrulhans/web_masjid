<x-app-layout>
    @include('sweetalert::alert')
    <!-- Header Halaman -->
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Data Ustadz') }}
            </h2>
        </div>
    </x-slot>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <!-- Header Card -->
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                         <h3 class="card-title font-weight-bold">Daftar Ustadz & Penceramah</h3>
                        <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addUstadzModal">
                            <i class="fas fa-plus-square"></i> Tambah Ustadz
                        </button>
                    </div>

                    <!-- Tabel Data -->
                    <div class="card-body overflow-x-auto">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama Ustadz</th>
                                    <th>Keahlian</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Ganti $ustadzs dengan variabel dari controller Anda --}}
                                {{-- @php
                                // Data dummy untuk demonstrasi
                                $ustadzs = collect([
                                    (object)['id' => 1, 'foto_ustadz' => null, 'nama_ustadz' => 'Ustadz Fulan, Lc., M.A.', 'keahlian' => 'Fiqih, Tafsir'],
                                    (object)['id' => 2, 'foto_ustadz' => null, 'nama_ustadz' => 'Ustadzah Fulanah', 'keahlian' => 'Fiqih Wanita, Sirah Nabawiyyah'],
                                ])->paginate(10);
                                @endphp --}}

                                @forelse ($ustadzs as $ustadz)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration + ($ustadzs->currentPage()-1) * $ustadzs->perPage() }}</td>
                                    <td class="text-center">
                                        @if($ustadz->foto_ustadz)
                                            <img src="{{ asset('ustadz/' . $ustadz->foto_ustadz) }}" alt="{{ $ustadz->nama_ustadz }}" class="rounded-circle mx-auto" width="60" height="60" style="object-fit: cover;">
                                        @else
                                            <img src="https://placehold.co/60x60/f3b61f/white?text={{ substr($ustadz->nama_ustadz, 0, 1) }}" alt="Foto" class="rounded-circle mx-auto">
                                        @endif
                                    </td>
                                    <td>{{ $ustadz->nama_ustadz }}</td>
                                    <td>{{ $ustadz->keahlian }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $ustadz->id }}">
                                            Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $ustadz->id }}">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal Edit Ustadz -->
                                <div class="modal fade" id="editModal{{ $ustadz->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            {{-- Ganti dengan route update ustadz --}}
                                            <form action="{{ route('ustadz.update', $ustadz->id) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Data Ustadz</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama Ustadz</label>
                                                        <input type="text" name="nama_ustadz" value="{{ $ustadz->nama_ustadz }}" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Keahlian</label>
                                                        <input type="text" name="keahlian" value="{{ $ustadz->keahlian }}" class="form-control" placeholder="Contoh: Fiqih, Tafsir" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Foto Ustadz (Opsional)</label>
                                                        <input type="file" name="foto_ustadz" class="form-control">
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

                                <!-- Modal Hapus Ustadz -->
                                <div class="modal fade" id="deleteModal{{ $ustadz->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                             {{-- Ganti dengan route destroy ustadz --}}
                                            <form action="{{ route('ustadz.destroy', $ustadz->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Apakah Anda yakin ingin menghapus data <b>{{ $ustadz->nama_ustadz }}</b>?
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
                                    <td colspan="5" class="text-center">Belum ada data ustadz.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                     <div class="card-footer bg-white">
                        {{ $ustadzs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Ustadz -->
    <div class="modal fade" id="addUstadzModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Ustadz Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Ganti dengan route store ustadz --}}
                    <form id="formUstadz" action="{{ route('ustadz.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="nama_ustadz" class="form-label">Nama Ustadz</label>
                            <input type="text" class="form-control" id="nama_ustadz" name="nama_ustadz" placeholder="Masukkan nama lengkap & gelar" required>
                        </div>
                        <div class="mb-3">
                            <label for="keahlian" class="form-label">Keahlian</label>
                            <input type="text" class="form-control" id="keahlian" name="keahlian" placeholder="Contoh: Fiqih, Tafsir, Sirah" required>
                        </div>
                        <div class="mb-3">
                            <label for="foto_ustadz" class="form-label">Foto Ustadz (Opsional)</label>
                            <input type="file" class="form-control" id="foto_ustadz" name="foto_ustadz" accept="image/*">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" form="formUstadz" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>