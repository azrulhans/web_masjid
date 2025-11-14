<x-app-layout>
    {{-- Memuat pustaka untuk notifikasi pop-up --}}
    @include('sweetalert::alert')
    
<style>
        /* Menggunakan font Inter */
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Kustomisasi FullCalendar agar mirip gambar */
        :root {
            --fc-border-color: #e2e8f0; /* gray-200 */
            --fc-today-bg-color: #fefce8; /* yellow-50 */
            --fc-button-bg-color: #ffffff; /* white */
            --fc-button-border-color: #e2e8f0; /* gray-200 */
            --fc-button-hover-bg-color: #f8fafc; /* gray-50 */
            --fc-button-active-bg-color: #f1f5f9; /* gray-100 */
            --fc-button-text-color: #374151; /* gray-700 */
        }
        .fc .fc-button-primary {
            background-color: var(--fc-button-bg-color);
            border-color: var(--fc-button-border-color);
            color: var(--fc-button-text-color);
        }
        .fc .fc-button-primary:hover {
            background-color: var(--fc-button-hover-bg-color);
        }
        .fc .fc-button-primary:active,
        .fc .fc-button-primary:focus {
            background-color: var(--fc-button-active-bg-color);
            box-shadow: none;
        }
        .fc .fc-button-primary:disabled {
            background-color: var(--fc-button-bg-color);
            opacity: 0.7;
        }
        .fc .fc-daygrid-day.fc-day-today {
            background-color: var(--fc-today-bg-color);
        }
        .fc-event {
            background-color: #ecfdf5 !important; /* green-50 */
            border-color: #10b981 !important; /* green-500 */
            color: #065f46 !important; /* green-800 */
            border-radius: 4px;
            padding: 2px 4px;
            font-size: 0.8rem;
        }
        .fc-event-title {
            font-weight: 500;
        }
    </style>
    {{-- Header Halaman Dashboard --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Jadwal Kajian') }}
        </h2>
    </x-slot>

    <div class="container mt-4">
        <div class="card shadow-sm">
            {{-- Header Kartu: Judul dan Tombol Tambah --}}
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold mb-0">Daftar Jadwal Kajian Rutin</h3>
                <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addJadwalModal">
                    <i class="fas fa-plus-square"></i> Tambah Jadwal
                </button>
            </div>

            {{-- Isi Kartu --}}
            <div class="card-body">
                <div class="overflow-auto" style="white-space: nowrap;">
                    <ul class="nav nav-tabs mb-3">
                        <li class="nav-item">
                            <a class="nav-link {{ $pekanAktif == 'all' ? 'active' : '' }}" href="{{ route('jadwal_kajian.index') }}">Semua Pekan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ $pekanAktif == '1' ? 'active' : '' }}" href="{{ route('jadwal_kajian.index', ['pekan' => 1]) }}">Pekan 1</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ $pekanAktif == '2' ? 'active' : '' }}" href="{{ route('jadwal_kajian.index', ['pekan' => 2]) }}">Pekan 2</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ $pekanAktif == '3' ? 'active' : '' }}" href="{{ route('jadwal_kajian.index', ['pekan' => 3]) }}">Pekan 3</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ $pekanAktif == '4' ? 'active' : '' }}" href="{{ route('jadwal_kajian.index', ['pekan' => 4]) }}">Pekan 4</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ $pekanAktif == '5' ? 'active' : '' }}" href="{{ route('jadwal_kajian.index', ['pekan' => 5]) }}">Pekan Ekstra</a>
                        </li>
                    </ul>
                </div>

                <div class="d-none d-md-block">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Pekan</th>
                                    <th>Tanggal</th>
                                    <th>Hari</th>
                                    <th>Waktu</th>
                                    <th>Tema Kajian</th>
                                    <th>Pemateri</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($jadwals as $jadwal)
                                <tr>
                                    <td class="text-center" style="width: 5%;">{{ $loop->iteration + ($jadwals->currentPage()-1) * $jadwals->perPage() }}</td>
                                    <td class="text-center" style="width: 10%;">{{ $jadwal->pekan == 5 ? 'Ekstra' : $jadwal->pekan }}</td>
                                    <td>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}</td>
                                    <td>{{ $jadwal->hari }}</td>
                                    <td>{{ $jadwal->waktu }}</td>
                                    <td>{{ $jadwal->tema_kajian }}</td>
                                    <td>{{ $jadwal->pemateri }}</td>
                                    <td class="text-center" style="width: 15%;">
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $jadwal->id }}">Edit</button>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $jadwal->id }}">Hapus</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">Tidak ada data jadwal kajian untuk pekan ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="d-md-none">
                    @forelse ($jadwals as $jadwal)
                        <div class="card mb-3 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title fw-bold">{{ $jadwal->tema_kajian }}</h5>
                                <h6 class="card-subtitle mb-2 text-primary">{{ $jadwal->pemateri }}</h6>
                                
                                <div class="mt-3">
                                     <p class="mb-1 small text-muted">
                                        <i class="fas fa-calendar-alt fa-fw me-2"></i>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d F Y') }}
                                    </p>
                                    <p class="mb-1 small text-muted">
                                        <i class="fas fa-calendar-day fa-fw me-2"></i>{{ $jadwal->hari }}, Pekan {{ $jadwal->pekan == 5 ? 'Ekstra' : $jadwal->pekan }}
                                    </p>
                                    <p class="mb-0 small text-muted">
                                        <i class="fas fa-clock fa-fw me-2"></i>{{ $jadwal->waktu }}
                                    </p>
                                </div>
                            </div>
                            <div class="card-footer bg-white text-end">
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $jadwal->id }}">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $jadwal->id }}">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center p-4">
                            <p>Tidak ada data jadwal kajian untuk pekan ini.</p>
                        </div>
                    @endforelse
                </div>

            </div>

            {{-- Footer Kartu: Menampilkan Link Paginasi --}}
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-center">
                    {{ $jadwals->appends(request()->except('page'))->links() }}
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addJadwalModal" tabindex="-1" aria-labelledby="addJadwalModalLabel" aria-hidden="true">
        {{-- Konten Modal Tambah Anda --}}
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('jadwal_kajian.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addJadwalModalLabel">Tambah Jadwal Kajian Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Jadwal</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="pekan" class="form-label">Pekan</label>
                            <select name="pekan" id="pekan" class="form-select" required>
                                <option value="" disabled selected>Pilih Pekan</option>
                                <option value="1">Pekan 1</option>
                                <option value="2">Pekan 2</option>
                                <option value="3">Pekan 3</option>
                                <option value="4">Pekan 4</option>
                                <option value="5">Pekan Ekstra</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="hari" class="form-label">Hari</label>
                            <select name="hari" id="hari" class="form-select" required>
                                <option value="" disabled selected>Pilih Hari</option>
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Ahad', 'Ekstra'] as $day)
                                    <option value="{{ $day }}">{{ $day }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="waktu" class="form-label">Waktu</label>
                            <input type="text" name="waktu" id="waktu" class="form-control" placeholder="Contoh: Ba'da Maghrib" required>
                        </div>
                        <div class="mb-3">
                            <label for="tema_kajian" class="form-label">Tema / Kitab Kajian</label>
                            <input type="text" name="tema_kajian" id="tema_kajian" class="form-control" placeholder="Contoh: Kitab Al-Adab Al-Mufrod" required>
                        </div>
                        <div class="mb-3">
                            <label for="pemateri" class="form-label">Pemateri</label>
                            <input type="text" name="pemateri" id="pemateri" class="form-control" placeholder="Contoh: Ust. Fulan, Lc." required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach ($jadwals as $jadwal)
        <div class="modal fade" id="editModal{{ $jadwal->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $jadwal->id }}" aria-hidden="true">
            {{-- Konten Modal Edit Anda --}}
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('jadwal_kajian.update', $jadwal->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel{{ $jadwal->id }}">Edit Jadwal Kajian</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                           <div class="mb-3">
                                <label for="tanggal_edit_{{ $jadwal->id }}" class="form-label">Jadwal Kajian</label>
                                <input type="date" name="tanggal" id="tanggal_edit_{{ $jadwal->id }}" class="form-control" value="{{ $jadwal->tanggal }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="pekan_edit_{{ $jadwal->id }}" class="form-label">Pekan</label>
                                <select name="pekan" id="pekan_edit_{{ $jadwal->id }}" class="form-select" required>
                                    <option value="1" @if($jadwal->pekan == 1) selected @endif>Pekan 1</option>
                                    <option value="2" @if($jadwal->pekan == 2) selected @endif>Pekan 2</option>
                                    <option value="3" @if($jadwal->pekan == 3) selected @endif>Pekan 3</option>
                                    <option value="4" @if($jadwal->pekan == 4) selected @endif>Pekan 4</option>
                                    <option value="5" @if($jadwal->pekan == 5) selected @endif>Pekan Ekstra</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="hari_edit_{{ $jadwal->id }}" class="form-label">Hari</label>
                                <select name="hari" id="hari_edit_{{ $jadwal->id }}" class="form-select" required>
                                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Ahad', 'Ekstra'] as $day)
                                        <option value="{{ $day }}" @if($jadwal->hari == $day) selected @endif>{{ $day }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="waktu_edit_{{ $jadwal->id }}" class="form-label">Waktu</label>
                                <input type="text" name="waktu" id="waktu_edit_{{ $jadwal->id }}" class="form-control" value="{{ $jadwal->waktu }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="tema_kajian_edit_{{ $jadwal->id }}" class="form-label">Tema / Kitab Kajian</label>
                                <input type="text" name="tema_kajian" id="tema_kajian_edit_{{ $jadwal->id }}" class="form-control" value="{{ $jadwal->tema_kajian }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="pemateri_edit_{{ $jadwal->id }}" class="form-label">Pemateri</label>
                                <input type="text" name="pemateri" id="pemateri_edit_{{ $jadwal->id }}" class="form-control" value="{{ $jadwal->pemateri }}" required>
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

        <div class="modal fade" id="deleteModal{{ $jadwal->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $jadwal->id }}" aria-hidden="true">
            {{-- Konten Modal Hapus Anda --}}
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('jadwal_kajian.destroy', $jadwal->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteModalLabel{{ $jadwal->id }}">Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Anda yakin ingin menghapus jadwal: <br> <b>{{ $jadwal->tema_kajian }}</b> oleh <b>{{ $jadwal->pemateri }}</b>?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

</x-app-layout>