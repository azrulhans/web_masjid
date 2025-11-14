<x-app-layout>
    @include('sweetalert::alert')

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Jadwal Kajian') }}
            </h2>
            <button id="openModalBtn"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow-sm text-sm font-medium">
                + Tambah Jadwal
            </button>
        </div>
    </x-slot>

    <main>
        <div class="p-4 md:p-8 space-y-8">
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold mb-4 text-gray-700">Kalender Kajian</h3>

                <div id="calendar"></div>

                <div id="daftarKajianView" class="hidden mt-6">
                    <div class="overflow-x-auto rounded-lg shadow-sm border border-gray-200">
                       <!-- Tabel Jadwal -->
    <table class="table table-bordered text-center align-middle">
        <thead class="table-warning">
            <tr>
                <th>Waktu</th>
                <th>Tema</th>
                <th>Pemateri</th>
                <th>Kegiatan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kalenderData as $item)
            <tr>
                <td>{{ $item->waktu }}</td>
                <td>{{ $item->tema }}</td>
                <td>{{ $item->pemateri }}</td>
                <td>{{ $item->kegiatan }}</td>
                <td>
                    <span class="badge bg-{{ $item->status == 'aktif' ? 'success' : 'danger' }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
                <td>
                    <!-- Tombol Edit -->
                    <button class="btn btn-sm btn-warning" 
                            data-bs-toggle="modal" 
                            data-bs-target="#editModal"
                            data-id="{{ $item->id }}"
                            data-waktu="{{ $item->waktu }}"
                            data-tema="{{ $item->tema }}"
                            data-pemateri="{{ $item->pemateri }}"
                            data-kegiatan="{{ $item->kegiatan }}"
                            data-status="{{ $item->status }}">
                        ✏️ Edit
                    </button>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('kalender.destroy', $item->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">🗑️ Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
{{-- modal edit --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">                                                                                    
      {{-- Form akan diisi oleh JavaScript --}}
      <form id="editForm" method="POST" action=""> 
        @csrf
        @method('PUT')

        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Jadwal Kajian</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-start">
          
          <div class="mb-3">
            <label for="edit_waktu" class="form-label">Waktu</label>
            <input type="text" class="form-control" id="edit_waktu" name="waktu" required>
          </div>

          <div class="mb-3">
            <label for="edit_tema" class="form-label">Tema</label>
            <input type="text" class="form-control" id="edit_tema" name="tema" required>
          </div>

          <div class="mb-3">
            <label for="edit_pemateri" class="form-label">Pemateri</label>
            {{-- Pastikan variabel $pemateriList tersedia dari Controller Anda --}}
            <select class="form-select" id="edit_pemateri" name="pemateri" required>
                <option value="">Pilih Pemateri</option>
                @foreach($pemateriList as $nama)
                    <option value="{{ $nama }}">{{ $nama }}</option>
                @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label for="edit_kegiatan" class="form-label">Kegiatan</label>
            <input type="text" class="form-control" id="edit_kegiatan" name="kegiatan" required>
          </div>

          <div class="mb-3">
            <label for="edit_status" class="form-label">Status</label>
            <select class="form-select" id="edit_status" name="status" required>
              <option value="aktif">Aktif</option>
              <option value="dibatalkan">Dibatalkan</option>
            </select>
          </div>

          {{-- Input tersembunyi untuk clicked_date jika Anda ingin mengeditnya juga --}}
          {{-- <input type="hidden" id="edit_clicked_date" name="clicked_date"> --}}

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>

    </div>
  </div>
</div>
{{-- modal hapus --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      {{-- Form akan diisi oleh JavaScript --}}
      <form id="deleteForm" method="POST" action="">
        @csrf
        @method('DELETE')

        <div class="modal-header">
          <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-start">
          <p>Anda yakin ingin menghapus jadwal kajian:</p>
          <p class="fw-bold" id="delete_info_tema"></p>
          <p>Tindakan ini tidak dapat dibatalkan.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        </div>
      </form>

    </div>
  </div>
</div>
    {{-- MODAL TAMBAH --}}
    <div id="scheduleModal"
         class="fixed inset-0 bg-gray-900 bg-opacity-60 flex items-center justify-center p-4 z-50 hidden">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg overflow-hidden animate-fade-in">
            <div class="flex justify-between items-center p-4 border-b bg-gray-50">
                <h3 id="modalTitle" class="text-lg font-semibold text-gray-700">Tambah Jadwal Kajian</h3>
                <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600 text-xl">×</button>
            </div>
            <form id="scheduleForm" action="{{ route('kalender.store') }}" method="POST">
                @csrf
                <input type="hidden" id="clickedDate" name="clicked_date">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Waktu</label>
                        <input type="text" name="waktu" id="inputWaktu"
                            class="mt-1 w-full border rounded-md px-3 py-2 text-sm focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tema</label>
                        <input type="text" name="tema" id="inputTema"
                            class="mt-1 w-full border rounded-md px-3 py-2 text-sm focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pemateri</label>
                        <select name="pemateri" id="inputPemateri"
                            class="mt-1 w-full border rounded-md px-3 py-2 text-sm focus:ring-green-500 focus:border-green-500">
                            <option value="">Pilih Pemateri</option>
                            @foreach($pemateriList as $nama)
                                <option value="{{ $nama }}">{{ $nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kegiatan</label>
                        <input type="text" name="kegiatan" id="inputKegiatan"
                            class="mt-1 w-full border rounded-md px-3 py-2 text-sm focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" id="inputStatus"
                            class="mt-1 w-full border rounded-md px-3 py-2 text-sm focus:ring-green-500 focus:border-green-500">
                            <option value="aktif">Aktif</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end items-center p-4 bg-gray-50 border-t">
                    <button type="button" id="cancelModalBtn"
                        class="px-4 py-2 text-sm border rounded-md bg-white hover:bg-gray-100 mr-2">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-sm bg-green-600 text-white rounded-md hover:bg-green-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />
        <style>
            .fc-col-header-cell {
                background-color: #f3b61f !important;
                color: #000;
                font-weight: 600;
                text-transform: uppercase;
            }
            .fc-day-today { background-color: #fff9e6 !important; }
            .fc-toolbar-title { font-weight: bold; color: #000; }
            .animate-fade-in { animation: fadeIn 0.25s ease-in-out; }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }

            /* ✅ RESPONSIVE TABLE */
            @media (max-width: 768px) {
                table thead { display: none; }
                table tbody tr {
                    display: block;
                    margin-bottom: 10px;
                    background: #fff;
                    border-radius: 10px;
                    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                }
                table tbody td {
                    display: flex;
                    justify-content: space-between;
                    padding: 10px 15px;
                    border: none;
                    border-bottom: 1px solid #f0f0f0;
                }
                table tbody td::before {
                    content: attr(data-label);
                    font-weight: 600;
                    text-transform: capitalize;
                }
            }
        </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@5.11.3/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/id.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const modal = document.getElementById('scheduleModal');
            const openBtn = document.getElementById('openModalBtn');
            const closeBtn = document.getElementById('closeModalBtn');
            const cancelBtn = document.getElementById('cancelModalBtn');
            const dateInput = document.getElementById('clickedDate');
            const daftarKajianView = document.getElementById('daftarKajianView');
            const modalTitle = document.getElementById('modalTitle');
            const form = document.getElementById('scheduleForm');

            function openModal(date = '', item = null) {
                modal.classList.remove('hidden');
                dateInput.value = date || item?.clicked_date || '';
                modalTitle.textContent = item ? 'Edit Jadwal Kajian' : 'Tambah Jadwal Kajian';

                // Isi form jika mode edit
                form.reset();
                if (item) {
                    document.getElementById('inputWaktu').value = item.waktu;
                    document.getElementById('inputTema').value = item.tema;
                    document.getElementById('inputPemateri').value = item.pemateri;
                    document.getElementById('inputKegiatan').value = item.kegiatan;
                    document.getElementById('inputStatus').value = item.status;
                }
            }

            function closeModal() { modal.classList.add('hidden'); }

            openBtn.addEventListener('click', () => openModal());
            closeBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });

            // ✅ Edit button
            document.querySelectorAll('.editBtn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const item = JSON.parse(btn.dataset.item);
                    openModal('', item);
                });
            });

            // FullCalendar setup
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'id',
                selectable: true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek,dayGridDay,daftarKajian'
                },
                buttonText: { today: 'Hari Ini', month: 'Bulan', week: 'Minggu', day: 'Hari' },
                customButtons: {
                    daftarKajian: {
                        text: 'Daftar Kajian',
                        click: function() {
                            calendarEl.querySelector('.fc-view-harness').style.display = 'none';
                            daftarKajianView.classList.remove('hidden');
                        }
                    }
                },
                datesSet: function() {
                    calendarEl.querySelector('.fc-view-harness').style.display = 'block';
                    daftarKajianView.classList.add('hidden');
                },
                events: [
                    @foreach($kalenderData as $item)
                        {
                            title: "{{ $item->tema }} ({{ $item->pemateri }})",
                            start: "{{ $item->clicked_date }}",
                            color: "{{ $item->status == 'aktif' ? '#16a34a' : '#dc2626' }}"
                        },
                    @endforeach
                ],
                dateClick: info => openModal(info.dateStr)
            });
            calendar.render();
        });
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // --- Event Listener untuk Modal Edit ---
        var editModal = document.getElementById('editModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            // Tombol yang memicu modal
            var button = event.relatedTarget;

            // Ambil data dari atribut data-*
            var id = button.getAttribute('data-id');
            var waktu = button.getAttribute('data-waktu');
            var tema = button.getAttribute('data-tema');
            var pemateri = button.getAttribute('data-pemateri');
            var kegiatan = button.getAttribute('data-kegiatan');
            var status = button.getAttribute('data-status');

            // URL untuk form action (sesuaikan 'kalender/' jika rute Anda berbeda)
            var actionUrl = `{{ url('/admin/kalender/update/') }}/${id}`;

            // Update elemen di dalam modal
            var modalForm = editModal.querySelector('#editForm');
            modalForm.setAttribute('action', actionUrl);

            editModal.querySelector('#edit_waktu').value = waktu;
            editModal.querySelector('#edit_tema').value = tema;
            editModal.querySelector('#edit_pemateri').value = pemateri;
            editModal.querySelector('#edit_kegiatan').value = kegiatan;
            editModal.querySelector('#edit_status').value = status;
        });


        // --- Event Listener untuk Modal Hapus ---
        var deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            // Tombol yang memicu modal
            var button = event.relatedTarget;

            // Ambil data
            var id = button.getAttribute('data-id');
            var tema = button.getAttribute('data-tema');

            // URL untuk form action (sesuaikan 'kalender/' jika rute Anda berbeda)
            var actionUrl = `{{ url('kalender') }}/${id}`;
            
            // Update elemen di dalam modal
            var modalForm = deleteModal.querySelector('#deleteForm');
            modalForm.setAttribute('action', actionUrl);
            
            deleteModal.querySelector('#delete_info_tema').textContent = tema;
        });

    });
</script>
    @endpush
</x-app-layout>
