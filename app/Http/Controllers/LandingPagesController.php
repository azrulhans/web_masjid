<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Sholat Digital - Masjid Jabal Nur</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
    :root {
        /* Warna untuk setiap jadwal sholat (bisa disesuaikan) */
        --shubuh-color: #0476D0;
        --terbit-color: #F8972E;
        --dzuhur-color: #26A14A;
        --ashar-color: #E84D2F;
        --maghrib-color: #D32729;
        --isya-color: #1A3589;
        --active-glow: #00ffaa;
    }

    body,
    html {
        margin: 0;
        padding: 0;
        height: 100%;
        color: white;
        overflow: hidden;
        font-family: 'Poppins', sans-serif;
        background-color: #000;
    }

    .video-background {
        position: fixed;
        top: 50%;
        left: 50%;
        width: 100vw;
        height: 100vh;
        min-width: 100%;
        min-height: 100%;
        transform: translate(-50%, -50%);
        object-fit: cover;
        z-index: -2;
    }

    .overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: -1;
    }

    .main-container {
        display: flex;
        flex-direction: column;
        height: 100vh;
        padding: 20px;
        box-sizing: border-box;
    }

    /* --- Header --- */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
        flex-shrink: 0;
    }

    .header .date-info {
        text-align: left;
    }

    .header .masjid-info {
        text-align: center;
        margin: 0 15px;
    }

    .header .clock-info {
        text-align: right;
    }

    .masjid-info h1 {
        font-size: 1.8rem;
        margin: 0;
        font-weight: 700;
    }

    .masjid-info p {
        font-size: 0.9rem;
        margin: 0;
    }

    .clock {
        font-size: 3.5rem;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .date,
    .hijri-date {
        font-size: 1.2rem;
        font-weight: 600;
    }

    /* --- Main Content (Countdown) --- */
    .main-content {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    }

    .countdown-wrapper h2 {
        font-size: 2rem;
        margin: 0;
        font-weight: 400;
    }

    .countdown-timer {
        font-size: 5rem;
        font-weight: 700;
        margin: 10px 0;
        background-color: rgba(0, 0, 0, 0.3);
        padding: 5px 25px;
        border-radius: 15px;
    }

    .event-countdown {
        margin-top: 20px;
        font-size: 1.5rem;
        font-weight: 600;
        background-color: rgba(211, 39, 41, 0.7);
        padding: 8px 20px;
        border-radius: 10px;
    }

    /* --- Footer (Jadwal) --- */
    .footer {
        flex-shrink: 0;
    }

    .jadwal-sholat-container {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .jadwal-card {
        flex: 1;
        padding: 10px 5px;
        border-radius: 12px;
        text-align: center;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        min-width: 100px;
    }

    .jadwal-card h4 {
        font-size: 1.1rem;
        margin: 0 0 5px 0;
        font-weight: 600;
    }

    .jadwal-card h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
    }

    /* Memberi warna pada setiap card */
    #cshubuh {
        background-color: var(--shubuh-color);
    }

    #cterbit {
        background-color: var(--terbit-color);
    }

    #cdzuhur {
        background-color: var(--dzuhur-color);
    }

    #cashar {
        background-color: var(--ashar-color);
    }

    #cmaghrib {
        background-color: var(--maghrib-color);
    }

    #cisya {
        background-color: var(--isya-color);
    }

    .jadwal-card.active {
        transform: scale(1.1);
        border-color: var(--active-glow);
        box-shadow: 0 0 20px var(--active-glow);
    }

    /* --- Running Text --- */
    .running-text-container {
        background-color: rgba(0, 0, 0, 0.7);
        padding: 10px 0;
        overflow: hidden;
        white-space: nowrap;
    }

    .running-text-container p {
        margin: 0;
        font-size: 1.2rem;
        display: inline-block;
        padding-left: 100%;
        animation: marquee 25s linear infinite;
    }

    @keyframes marquee {
        0% {
            transform: translateX(0%);
        }

        100% {
            transform: translateX(-100%);
        }
    }

    /* --- Media Query untuk Mobile --- */
    @media (max-width: 768px) {
        .main-container {
            padding: 10px;
        }

        .header {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 15px;
        }

        .header .date-info,
        .header .masjid-info,
        .header .clock-info {
            text-align: center;
        }

        .clock {
            font-size: 2.5rem;
        }

        .date,
        .hijri-date {
            font-size: 1rem;
        }

        .masjid-info h1 {
            font-size: 1.5rem;
        }

        .masjid-info p {
            font-size: 0.8rem;
        }

        .countdown-wrapper h2 {
            font-size: 1.2rem;
        }

        .countdown-timer {
            font-size: 2.8rem;
        }

        .event-countdown {
            font-size: 1rem;
        }

        .jadwal-sholat-container {
            flex-wrap: wrap;
            /* Kartu akan turun ke bawah jika tidak muat */
            gap: 8px;
        }

        .jadwal-card {
            flex-basis: 30%;
            /* Tampil 3 kartu per baris */
            padding: 8px 4px;
            min-width: 80px;
        }

        .jadwal-card h4 {
            font-size: 0.8rem;
        }

        .jadwal-card h2 {
            font-size: 1.2rem;
        }

        .running-text-container p {
            font-size: 1rem;
            animation-duration: 18s;
        }
    }
    </style>
</head>

<body>
    <div class="overlay"></div>
    <video src="tes1.mp4" class="video-background" autoplay loop muted playsinline></video>

    <div class="main-container">

        <header class="header">
            <div class="date-info">
                <div id="date" class="date"></div>
                <div id="hijri-date" class="hijri-date"></div>
            </div>
            <div class="masjid-info">
                <h1>Masjid Besar Jabal Nur</h1>
                <p>Jl. MH Thamrin Babakan Madang 16811 | 089638697006 (Abdul Kholik Muardy)</p>
            </div>
            <div class="clock-info">
                <div class="clock" id="clock"></div>
            </div>
        </header>

        <main class="main-content">
            <div class="countdown-wrapper">
                <h2 id="next-prayer-text">Memuat...</h2>
                <div id="countdown-timer" class="countdown-timer">-00:00:00</div>
            </div>
            <div class="event-countdown" id="event-countdown"></div>
        </main>

        <footer class="footer">
            <div class="jadwal-sholat-container">
                <div id="cshubuh" class="jadwal-card">
                    <h4>Subuh</h4>
                    <h2 id="shubuh">-</h2>
                </div>
                <div id="cterbit" class="jadwal-card">
                    <h4>Terbit</h4>
                    <h2 id="terbit">-</h2>
                </div>
                <div id="cdzuhur" class="jadwal-card">
                    <h4>Dzuhur</h4>
                    <h2 id="dzuhur">-</h2>
                </div>
                <div id="cashar" class="jadwal-card">
                    <h4>Ashar</h4>
                    <h2 id="ashar">-</h2>
                </div>
                <div id="cmaghrib" class="jadwal-card">
                    <h4>Maghrib</h4>
                    <h2 id="maghrib">-</h2>
                </div>
                <div id="cisya" class="jadwal-card">
                    <h4>Isya</h4>
                    <h2 id="isya">-</h2>
                </div>
            </div>
            <div class="running-text-container">
                <p>Sebaik-baik manusia adalah yang paling bermanfaat bagi manusia lain.</p>
            </div>
        </footer>

    </div>

    <script>
    // --- PENGATURAN ---
    const KOTA_ID = '0403'; // ID Kota Dumai
    const NAMA_KOTA = 'Dumai';
    const EVENT_NAMA = "Isra Mi'raj 1448 H";
    const EVENT_TANGGAL = "2027-01-17T00:00:00"; // Format: YYYY-MM-DDTHH:mm:ss

    // --- VARIABEL GLOBAL ---
    let prayerTimes = [];

    // Fungsi helper untuk format angka (01, 02, dst.)
    function padZero(num) {
        return num < 10 ? "0" + num : num;
    }

    // Fungsi untuk mengupdate jam, tanggal, dan countdown
    function updateTime() {
        const now = new Date();

        // Update Jam Digital
        document.getElementById('clock').innerHTML =
            `${padZero(now.getHours())}:${padZero(now.getMinutes())}:${padZero(now.getSeconds())}`;

        // Update Tanggal Masehi
        const optionsMasehi = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        document.getElementById('date').innerHTML = now.toLocaleDateString('id-ID', optionsMasehi);

        // Update Tanggal Hijriah
        try {
            const optionsHijri = {
                calendar: 'islamic',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            };
            document.getElementById('hijri-date').innerHTML = new Intl.DateTimeFormat('id-ID-u-ca-islamic',
                optionsHijri).format(now);
        } catch (e) {
            document.getElementById('hijri-date').innerHTML = "Kalender Hijriah tidak didukung";
        }

        updateCountdown();
        updateEventCountdown();
    }

    // Fungsi untuk mengambil dan menampilkan jadwal sholat
    async function getPrayerTimes() {
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');
        const url = `https://api.myquran.com/v2/sholat/jadwal/${KOTA_ID}/${yyyy}/${mm}/${dd}`;

        try {
            const response = await fetch(url);
            const data = await response.json();

            if (data.status) {
                const jadwal = data.data.jadwal;
                document.getElementById("shubuh").innerText = jadwal.subuh;
                document.getElementById("terbit").innerText = jadwal.terbit;
                document.getElementById("dzuhur").innerText = jadwal.dzuhur;
                document.getElementById("ashar").innerText = jadwal.ashar;
                document.getElementById("maghrib").innerText = jadwal.maghrib;
                document.getElementById("isya").innerText = jadwal.isya;

                // Simpan jadwal untuk countdown
                prayerTimes = [{
                        name: "Subuh",
                        time: jadwal.subuh,
                        id: "cshubuh"
                    },
                    {
                        name: "Dzuhur",
                        time: jadwal.dzuhur,
                        id: "cdzuhur"
                    },
                    {
                        name: "Ashar",
                        time: jadwal.ashar,
                        id: "cashar"
                    },
                    {
                        name: "Maghrib",
                        time: jadwal.maghrib,
                        id: "cmaghrib"
                    },
                    {
                        name: "Isya",
                        time: jadwal.isya,
                        id: "cisya"
                    }
                ];

            } else {
                console.error("Gagal mengambil data jadwal sholat.");
            }
        } catch (error) {
            console.error("Error fetching prayer times:", error);
        }
    }

    // Fungsi untuk mengupdate countdown sholat berikutnya
    function updateCountdown() {
        if (prayerTimes.length === 0) return;

        const now = new Date();
        const currentTime = `${padZero(now.getHours())}:${padZero(now.getMinutes())}`;
        let nextPrayer = null;
        let activePrayer = null;

        // Cari sholat berikutnya untuk hari ini
        for (const prayer of prayerTimes) {
            if (currentTime < prayer.time) {
                nextPrayer = prayer;
                break;
            }
            activePrayer = prayer; // Simpan sholat terakhir yang telah lewat
        }

        // Jika sudah melewati Isya, sholat berikutnya adalah Subuh besok
        if (!nextPrayer) {
            nextPrayer = prayerTimes[0];
        }

        // Highlight jadwal aktif
        document.querySelectorAll('.jadwal-card').forEach(card => card.classList.remove('active'));
        if (activePrayer) {
            document.getElementById(activePrayer.id)?.classList.add('active');
        } else {
            // Jika sebelum subuh, anggap Isya kemarin masih aktif
            document.getElementById('cisya')?.classList.add('active');
        }

        // Hitung waktu mundur
        const nextPrayerTime = new Date();
        const [hours, minutes] = nextPrayer.time.split(':');
        nextPrayerTime.setHours(hours, minutes, 0, 0);

        // Jika nextPrayer adalah Subuh dan sekarang sudah lewat Isya, tambahkan 1 hari
        if (!nextPrayer && nextPrayer.name === "Subuh") {
            nextPrayerTime.setDate(nextPrayerTime.getDate() + 1);
        }

        let diff = nextPrayerTime.getTime() - now.getTime();
        if (diff < 0) {
            // Handle jika next prayer adalah Subuh besok
            nextPrayerTime.setDate(nextPrayerTime.getDate() + 1);
            diff = nextPrayerTime.getTime() - now.getTime();
        }

        const diffHours = Math.floor(diff / (1000 * 60 * 60));
        diff -= diffHours * 1000 * 60 * 60;
        const diffMinutes = Math.floor(diff / (1000 * 60));
        diff -= diffMinutes * 1000 * 60;
        const diffSeconds = Math.floor(diff / 1000);

        document.getElementById('next-prayer-text').innerText = `Menuju Waktu ${nextPrayer.name}`;
        document.getElementById('countdown-timer').innerText =
            `-${padZero(diffHours)}:${padZero(diffMinutes)}:${padZero(diffSeconds)}`;
    }

    // Fungsi untuk countdown event khusus
    function updateEventCountdown() {
        const eventDate = new Date(EVENT_TANGGAL);
        const now = new Date();
        const diff = eventDate - now;

        if (diff > 0) {
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            document.getElementById('event-countdown').innerText = `${EVENT_NAMA} ${days + 1} hari lagi`;
        } else {
            document.getElementById('event-countdown').style.display = 'none'; // Sembunyikan jika sudah lewat
        }
    }


    // Jalankan semua fungsi saat halaman dimuat
    window.onload = function() {
        getPrayerTimes();
        updateTime(); // Panggil sekali agar tidak ada delay
        setInterval(updateTime, 1000); // Ulangi setiap detik
    };
    </script>

</body>

</html>