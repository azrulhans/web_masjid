<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMessage;
use App\Models\Berita;
use App\Models\JadwalKajian;
use App\Models\Kalender;
use App\Models\Pengajar;
use App\Models\Ustadz;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LandingPagesController extends Controller
{
    public function index()
    {
        // Setel bahasa Carbon ke Indonesia
        Carbon::setLocale('id');
        
        // 1. Tentukan Bulan dan Tahun yang Ingin Ditampilkan
        $year = 2025;
        $month = 11; // November
        $date = Carbon::create($year, $month, 1);

        // 2. Ambil Jadwal Kajian HANYA untuk bulan ini
        // Kelompokkan berdasarkan 'hari' dalam bulan (misal: '14' untuk tgl 14)
        $jadwals = Kalender::whereYear('clicked_date', $year) // <-- DIUBAH: Menggunakan 'clicked_date'
            ->whereMonth('clicked_date', $month) // <-- DIUBAH: Menggunakan 'clicked_date'
            ->get()
            // Mengelompokkan hasil berdasarkan nomor hari
            ->groupBy(function ($jadwal) {
                // <-- DIUBAH: Menggunakan 'clicked_date'
                return Carbon::parse($jadwal->clicked_date)->format('j'); 
            });

        // 3. Siapkan Grid Kalender (Logika ini tetap sama)
        Carbon::setWeekStartsAt(Carbon::SUNDAY);
        Carbon::setWeekEndsAt(Carbon::SATURDAY);

        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();

        $startOfCalendar = $startOfMonth->copy()->startOfWeek();
        $endOfCalendar = $endOfMonth->copy()->endOfWeek();

        $period = CarbonPeriod::create($startOfCalendar, $endOfCalendar);

        // 4. Definisikan Urutan Hari (Sesuai Gambar)
        $daysOrder = ['Ahad', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('landingpages/index', compact(
            'date',
            'period',
            'jadwals',
            'daysOrder',
            'startOfMonth'
        ));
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