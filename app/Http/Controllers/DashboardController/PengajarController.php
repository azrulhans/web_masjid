<?php

namespace App\Http\Controllers\DashboardController;

use App\Http\Controllers\Controller;
use App\Models\Pengajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PengajarController extends Controller
{
     public function index()
    {
        $pengajars = Pengajar::latest()->paginate(5);
        // Pastikan path view Anda benar, misalnya 'dashboard.pengajar.index'
        return view('dashboard.pengajar.index', compact('pengajars'));
    }

    /**
     * Menyimpan data pengajar baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pengajar' => 'required|string|max:255',
            // 'keahlian' => 'required|string|max:255',
            'foto_pengajar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:3048',
        ]);

        $fotoPath = null;
        $folderPath = public_path('pengajar'); // Folder untuk menyimpan foto pengajar

        // Membuat folder jika belum ada
        if (!File::isDirectory($folderPath)) {
            File::makeDirectory($folderPath, 0755, true, true);
        }

        // Proses upload file
        if ($request->hasFile('foto_pengajar')) {
            $file = $request->file('foto_pengajar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move($folderPath, $namaFile);
            $fotoPath = $namaFile;
        }

        Pengajar::create([
            'nama_pengajar' => $validated['nama_pengajar'],
            // 'keahlian' => $validated['keahlian'],
            'foto_pengajar' => $fotoPath,
        ]);

        return redirect()->route('data_pengajar')->with('success', 'Data pengajar berhasil ditambahkan!');
    }

    /**
     * Memperbarui data pengajar di database.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_pengajar' => 'required|string|max:255',
            // 'keahlian' => 'required|string|max:255',
            'foto_pengajar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $pengajar = Pengajar::findOrFail($id);
        $pengajar->nama_pengajar = $validated['nama_pengajar'];
        // $pengajar->keahlian = $validated['keahlian'];

        if ($request->hasFile('foto_pengajar')) {
            // Hapus foto lama jika ada
            if ($pengajar->foto_pengajar && file_exists(public_path('pengajar/' . $pengajar->foto_pengajar))) {
                unlink(public_path('pengajar/' . $pengajar->foto_pengajar));
            }

            $file = $request->file('foto_pengajar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('pengajar'), $namaFile);
            $pengajar->foto_pengajar = $namaFile;
        }

        $pengajar->save();

        return redirect()->route('data_pengajar')->with('success', 'Data pengajar berhasil diperbarui!');
    }

    /**
     * Menghapus data pengajar dari database.
     */
    public function destroy($id)
    {
        $pengajar = Pengajar::findOrFail($id);

        // Hapus foto dari folder public
        if ($pengajar->foto_pengajar && file_exists(public_path('pengajar/' . $pengajar->foto_pengajar))) {
            unlink(public_path('pengajar/' . $pengajar->foto_pengajar));
        }

        $pengajar->delete();

        return redirect()->route('data_pengajar')->with('success', 'Data pengajar berhasil dihapus!');
    }

}