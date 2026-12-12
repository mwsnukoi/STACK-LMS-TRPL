# STACK LMS — Learning Management System (CodeIgniter 4)

**STACK LMS** adalah aplikasi web *Learning Management System* (LMS) modern berbasis **CodeIgniter 4** untuk mempermudah pengelolaan kelas perkuliahan, distribusi modul materi, pengumpulan serta penilaian tugas, hingga notifikasi akademik otomatis melalui **Bot Telegram** secara *real-time*.

---

## Fitur Utama

### Portal Dosen
- **Manajemen Kelas & Kode Gabung Unik:** Pembuatan kelas dengan kode unik otomatis, foto sampul kelas, arsip kelas (*archive*), duplikasi kelas, serta pengelolaan peserta mahasiswa.
- **Distribusi Materi Perkuliahan:** Unggah modul pembelajaran (`.pdf`, `.ppt/.pptx`, `.doc/.docx`, `.xls/.xlsx`, gambar, `.zip`) maupun tautan video YouTube dengan pratinjau langsung di browser.
- **Manajemen Penugasan & Penilaian:** Penerbitan tugas dengan batas waktu (*deadline*), lampiran soal, aksi massal (*bulk update deadline* & *bulk delete*), serta penilaian pengumpulan mahasiswa.
- **Integrasi Bot Telegram Dosen:** Koneksi cepat via QR Code / *Deep Link* untuk menerima notifikasi otomatis saat mahasiswa mengumpulkan tugas atau mengajukan bimbingan.

### Portal Mahasiswa
- **Gabung Kelas Instan:** Bergabung ke mata kuliah menggunakan kode unik dari dosen.
- **Akses Materi & Pengumpulan Tugas:** Membaca atau memutar materi langsung di browser, mengunggah jawaban tugas sebelum tenggat waktu, serta memantau status dan nilai.
- **Pengingat Otomatis Telegram:** Notifikasi instan saat ada materi baru, tugas baru, maupun pengingat otomatis H-1 menjelang batas waktu pengumpulan.

### Antarmuka Responsif (Mobile-First UI)
- Tampilan adaptif yang dioptimalkan untuk perangkat desktop maupun ponsel (*side-drawer*, *card view* otomatis pada layar kecil, serta navigasi yang ringkas).

---

## Teknologi yang Digunakan
- **Backend:** PHP 8.2+, CodeIgniter 4
- **Frontend:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons, Vanilla JavaScript
- **Database:** MySQL / MariaDB (dengan *Database Session Handler* `ci_sessions`)
- **Integrasi Eksternal:** Telegram Bot API

---

## Kebutuhan Server (Server Requirements)
- **PHP versi 8.2 atau lebih tinggi**
- Ekstensi PHP aktif:
  - `intl`
  - `mbstring`
  - `json`
  - `mysqlnd` (untuk koneksi database MySQL/MariaDB)
  - `libcurl` (untuk pengiriman notifikasi HTTP ke Telegram Bot API)

---

## Panduan Instalasi Lokal

1. **Clone repository ini ke folder web server (misalnya `htdocs`):**
   ```bash
   git clone [https://github.com/USERNAME_ANDA/NAMA_REPO.git](https://github.com/USERNAME_ANDA/NAMA_REPO.git) STACK
   cd STACK