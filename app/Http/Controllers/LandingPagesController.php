<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMessage;
use App\Models\Berita;
use App\Models\JadwalKajian;
use App\Models\Pengajar;
use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LandingPagesController extends Controller
{
    public function index(){
        $ustadzs = Ustadz::latest()->get();
         // Ambil semua jadwal kajian, urutkan, lalu kelompokkan berdasarkan pekan
        $jadwalsByPekan = JadwalKajian::orderBy('waktu')->get()->groupBy('pekan');

        // Definisikan urutan hari untuk ditampilkan di tabel
        $daysOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Ahad'];
        return view('landingpages/index',compact('ustadzs','jadwalsByPekan', 'daysOrder'));
    }
    public function profile(){
        return view('landingpages/profile');
    }
   
    public function berita(){
        $beritas = Berita::latest()->paginate(4); // tampil 6 berita per halaman
        return view('landingpages/berita/berita',compact('beritas'));
    }
    public function show($id){
    $berita = Berita::where('id', $id)->firstOrFail(); // Cari berita berdasarkan slug
    $beritaTerbaru = Berita::latest()->take(5)->get();
        return view('landingpages/berita/show',compact('berita','beritaTerbaru'));
    }
    public function kajian_umum(){
        return view('landingpages/program/kajian_umum');
    }
    public function kajian_muslimat(){
        $pengajars = Pengajar::latest()->get();
        return view('landingpages/program/kajian_muslimat',compact('pengajars'));
    }
    public function ngopi(){
        return view('landingpages/program/ngopi');
    }
    public function cbq(){
        return view('landingpages/kegiatan/cbq');
    }
    public function mahad(){
        return view('landingpages/kegiatan/mahad');
    }
     public function kontak(){
        return view('landingpages/kontak/kontak');
    }
     public function sendMessage(Request $request)
     {
   // 1. Validasi input (gunakan validated() untuk keamanan)
    $validatedData = $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    // Ambil alamat email tujuan dari file .env agar fleksibel
    $recipientEmail = env('MAIL_TO_ADDRESS', 'mdaarussalaam@gmail.com');

    // 2. Kirim email menggunakan Mailable Class (lebih bersih!)
    Mail::to($recipientEmail)->send(new ContactFormMessage($validatedData));

    // 3. Kembalikan response
    return back()->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }
}