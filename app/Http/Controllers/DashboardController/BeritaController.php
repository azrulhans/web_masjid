<?php

namespace App\Http\Controllers\DashboardController;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
class BeritaController extends Controller
{
     public function index(){
         $beritas = Berita::latest()->paginate(5);
        return view('dashboard/berita.index',compact('beritas'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_berita' => 'required|string|max:255',
            'tanggal_publikasi' => 'required|date',
            'isi_berita' => 'required|string',
            // PERBAIKAN: Gunakan 'gambar_utama' agar konsisten
            'gambar_berita' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $gambarPath = null;
        $folderPath = public_path('berita');

        if (!File::isDirectory($folderPath)) {
            File::makeDirectory($folderPath, 0755, true, true);
        }

        if ($request->hasFile('gambar_berita')) {
            $file = $request->file('gambar_berita');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move($folderPath, $namaFile);
            $gambarPath = $namaFile;
        }

        Berita::create([
            'judul_berita' => $validated['judul_berita'],
            'tanggal_publikasi' => $validated['tanggal_publikasi'],
            'isi_berita' => $validated['isi_berita'],
            'gambar_berita' => $gambarPath,
        ]);

        // PERBAIKAN: Redirect ke route index
        return redirect()->route('data_berita')->with('success', 'Berita berhasil ditambahkan!');
    }
  public function create()
    {
        return view('dashboard.berita.create');
    }
    public function edit($id)
{
    $berita = Berita::findOrFail($id);
    return view('dashboard.berita.edit', compact('berita'));
}
 
public function update(Request $request, $id)
{
    $request->validate([
        'judul_berita' => 'required|string|max:255',
        'isi_berita' => 'required|string',
        'tanggal_publikasi' => 'required|date',
        'gambar_berita' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $berita = Berita::findOrFail($id);
    $berita->judul_berita = $request->judul_berita;
    $berita->isi_berita = $request->isi_berita;
    $berita->tanggal_publikasi = $request->tanggal_publikasi;

    // Upload gambar langsung ke public/berita
    if ($request->hasFile('gambar_berita')) {
        // hapus gambar lama kalau ada
        if ($berita->gambar_berita && file_exists(public_path('berita/'.$berita->gambar_berita))) {
            unlink(public_path('berita/'.$berita->gambar_berita));
        }

        $file = $request->file('gambar_berita');
        $namaFile = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('berita'), $namaFile);

        $berita->gambar_berita = $namaFile;
    }

    $berita->save();

    return redirect()->route('data_berita')->with('success', 'Data berita berhasil diperbarui!');
}

public function destroy($id)
{
    $berita = Berita::findOrFail($id);

    // hapus gambar dari folder public/berita
    if ($berita->gambar_berita && file_exists(public_path('berita/'.$berita->gambar_berita))) {
        unlink(public_path('berita/'.$berita->gambar_berita));
    }

    $berita->delete();

    return redirect()->route('data_berita')->with('success', 'Data berita berhasil dihapus!');
}

}