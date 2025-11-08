<?php

namespace App\Http\Controllers\DashboardController;

use App\Http\Controllers\Controller;
use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
class UstadzController extends Controller
{
    public function index(){
        $ustadzs = Ustadz::latest()->paginate(5);
        // Pastikan path view Anda benar
        return view('dashboard.ustadz.index', compact('ustadzs'));
    }

     public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ustadz' => 'required|string|max:255',
            'keahlian' => 'required|string|max:255',
            'foto_ustadz' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:3048',
        ]);

        $fotoPath = null;
        $folderPath = public_path('ustadz');

        // Membuat folder jika belum ada
        if (!File::isDirectory($folderPath)) {
            File::makeDirectory($folderPath, 0755, true, true);
        }

        // Proses upload file
        if ($request->hasFile('foto_ustadz')) {
            $file = $request->file('foto_ustadz');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move($folderPath, $namaFile);
            $fotoPath = $namaFile;
        }

        Ustadz::create([
            'nama_ustadz' => $validated['nama_ustadz'],
            'keahlian' => $validated['keahlian'],
            'foto_ustadz' => $fotoPath,
        ]);

        return redirect()->route('data_ustadz')->with('success', 'Data ustadz berhasil ditambahkan!');
    }

    /**
     * Memperbarui data ustadz di database.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_ustadz' => 'required|string|max:255',
            'keahlian' => 'required|string|max:255',
            'foto_ustadz' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $ustadz = Ustadz::findOrFail($id);
        $ustadz->nama_ustadz = $validated['nama_ustadz'];
        $ustadz->keahlian = $validated['keahlian'];

        if ($request->hasFile('foto_ustadz')) {
            // Hapus foto lama jika ada
            if ($ustadz->foto_ustadz && file_exists(public_path('ustadz/' . $ustadz->foto_ustadz))) {
                unlink(public_path('ustadz/' . $ustadz->foto_ustadz));
            }

            $file = $request->file('foto_ustadz');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('ustadz'), $namaFile);
            $ustadz->foto_ustadz = $namaFile;
        }

        $ustadz->save();

        return redirect()->route('data_ustadz')->with('success', 'Data ustadz berhasil diperbarui!');
    }

    /**
     * Menghapus data ustadz dari database.
     */
    public function destroy($id)
    {
        $ustadz = Ustadz::findOrFail($id);

        // Hapus foto dari folder public
        if ($ustadz->foto_ustadz && file_exists(public_path('ustadz/' . $ustadz->foto_ustadz))) {
            unlink(public_path('ustadz/' . $ustadz->foto_ustadz));
        }

        $ustadz->delete();

        return redirect()->route('data_ustadz')->with('success', 'Data ustadz berhasil dihapus!');
    }
}