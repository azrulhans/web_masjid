<?php

namespace App\Http\Controllers\DashboardController;

use App\Http\Controllers\Controller;
use App\Models\Kalender;
use App\Models\Pengajar;
use App\Models\Ustadz;
use Illuminate\Http\Request;

    class KalenderController extends Controller
    {
    public function index()
    {
        // Ambil semua nama dari tabel pengajar dan ustadz
        $pengajar = Pengajar::pluck('nama_pengajar')->toArray();
        $ustadz = Ustadz::pluck('nama_ustadz')->toArray();
            
        // Gabungkan jadi satu array untuk dropdown
        $pemateriList = array_merge($pengajar, $ustadz);

        // Ambil semua data kalender
       $kalenderData = Kalender::all();

        return view('dashboard.jadwal.kalender', compact('pemateriList', 'kalenderData'));
    }

    public function store(Request $request)
    {
       /** @var \Illuminate\Http\Request $request */
    // Validasi input
    $validatedData = $request->validate([
        'waktu' => 'required|string|max:255',
        'tema' => 'required|string|max:255',
        'pemateri' => 'required|string|max:255',
        'kegiatan' => 'required|string|max:255',
        'status' => 'required|in:aktif,dibatalkan',
        'clicked_date' => 'required|date', // tambahkan validasi tanggal jika perlu
    ]);

    // Simpan data ke tabel kalender
    Kalender::create($validatedData);

    // Redirect dengan pesan sukses
    return redirect()->back()->with('success', 'Data jadwal berhasil disimpan!');
}
    // ===== UPDATE DATA =====
    public function update(Request $request, $id)
    {
    /** @var \Illuminate\Http\Request $request */

        $validatedData = $request->validate([
            'waktu' => 'required|string|max:255',
            'tema' => 'required|string|max:255',
            'pemateri' => 'required|string|max:255',
            'kegiatan' => 'required|string|max:255',
            'status' => 'required|in:aktif,dibatalkan',
            'clicked_date' => 'nullable|date',
        ]);

        $kalender = Kalender::findOrFail($id);
        $kalender->update($validatedData);

        return redirect()->back()->with('success', 'Data jadwal berhasil diperbarui!');
    }

    // ===== HAPUS DATA =====
    public function destroy($id)
    {
        $kalender = Kalender::findOrFail($id);
        $kalender->delete();

        return redirect()->back()->with('success', 'Data jadwal berhasil dihapus!');
    }
}