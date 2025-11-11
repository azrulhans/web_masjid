<?php

namespace App\Http\Controllers\DashboardController;

use App\Http\Controllers\Controller;
use App\Models\JadwalKajian;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * Menampilkan halaman manajemen jadwal kajian.
     */
   public function index(Request $request)
    {
        // 1. Ambil query 'pekan' dari URL. Jika tidak ada, defaultnya adalah 'all'.
        $pekanAktif = $request->query('pekan', 'all');

        // 2. Mulai proses query ke database.
        $query = JadwalKajian::query()->latest();

        // 3. Jika pekan yang dipilih BUKAN 'all', tambahkan filter 'where'.
        if ($pekanAktif !== 'all') {
            $query->where('pekan', $pekanAktif);
        }

        // 4. Urutkan data dan lakukan paginasi.
        // `appends($request->query())` sangat penting agar filter tetap aktif saat Anda pindah halaman (misal ke page 2).
        $jadwals = $query->orderBy('pekan')->orderBy('hari')->paginate(10)->appends($request->query());

        // 5. Kirim data jadwal dan variabel `pekanAktif` ke view.
        return view('dashboard.jadwal.index', compact('jadwals', 'pekanAktif'));
    }

    /**
     * Menyimpan jadwal kajian baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pekan' => 'required|integer|min:1|max:5',
            'hari' => 'required|string|max:255',
            'waktu' => 'required|string|max:255',
            'tema_kajian' => 'required|string|max:255',
            'pemateri' => 'required|string|max:255',
            'tanggal' => 'required|date',
        ]);

        JadwalKajian::create($validated);

        // Arahkan kembali ke halaman index dengan filter pekan yang baru saja ditambahkan
        return redirect()->route('jadwal_kajian.index', ['pekan' => $request->pekan])->with('success', 'Jadwal kajian berhasil ditambahkan!');
    }

    /**
     * Memperbarui jadwal kajian.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'pekan' => 'required|integer|min:1|max:5',
            'hari' => 'required|string|max:255',
            'waktu' => 'required|string|max:255',
            'tema_kajian' => 'required|string|max:255',
            'pemateri' => 'required|string|max:255',
            'tanggal' => 'required|date',
        ]);

        $jadwal = JadwalKajian::findOrFail($id);
        $jadwal->update($validated);

        // Arahkan kembali ke halaman index dengan filter pekan yang baru saja di-update
        return redirect()->route('jadwal_kajian.index', ['pekan' => $request->pekan])->with('success', 'Jadwal kajian berhasil diperbarui!');
    }

    /**
     * Menghapus jadwal kajian.
     */
    public function destroy($id)
    {
        $jadwal = JadwalKajian::findOrFail($id);
        $jadwal->delete();

        // Kembali ke halaman sebelumnya (dengan filter pekan yang masih aktif)
        return back()->with('success', 'Jadwal kajian berhasil dihapus!');
    }
}