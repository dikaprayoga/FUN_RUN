# Aplikasi Tiketing Fun Run (Web Laravel & Mobile Flutter)

Sistem pendaftaran dan manajemen tiket lomba lari (Fun Run) berbasis:
- **Backend & Web Admin**: Laravel 11, Blade + Tailwind CSS, MySQL (XAMPP).
- **RESTful API**: Laravel Sanctum, Midtrans Snap Gateway & Simulator, PDF E-Ticket generator (DomPDF), dan QR Code Engine.
- **Aplikasi Mobile**: Flutter 3.x, Provider State Management, Desain Sporty Material 3.

---

## 🏃 Fitur Utama

### 1. Web Admin & Panitia (Laravel)
- **Dashboard Analitik**: Ringkasan total pelari lunas, total omset tiket, grafik progres kuota kategori (5K, 10K, 21K), status Race Pack, dan check-in hari-H.
- **Scanner QR Code Lapangan**:
  - Live preview scanner menggunakan kamera laptop atau kamera HP panitia di lokasi (via HTML5-QRCode).
  - Feedback audio (suara chime sukses & peringatan).
  - Validasi instan status tiket, menampilkan ukuran jersey peserta secara mencolok untuk panitia.
  - Tombol 1-klik serah terima paket lomba: "Serahkan Race Pack".
  - Tombol 1-klik kehadiran: "Check-in Hari H".
  - Dilengkapi fitur pencarian manual BIB / kode tiket.
- **Data Peserta & Tiket**:
  - Tabel peserta lengkap dengan filter kategori, status bayar, status RPC, dan check-in.
  - Pencarian fleksibel berdasarkan nama, BIB, NIK, dan email.
  - **Export CSV / Excel** otomatis dengan format UTF-8 BOM.
  - Detail profil pelari, kontak darurat, dan tombol cetak PDF.
- **Pengaturan Event & Kategori**:
  - Form edit informasi event, tanggal flag-off, lokasi, Google Maps link, dan rundown.
  - Atur tanggal dan lokasi Race Pack Collection (RPC).
  - Atur harga tiket, kuota maksimal, dan prefix nomor BIB untuk setiap kategori jarak lari.

### 2. Aplikasi Mobile Peserta (Flutter)
- **Katalog & Detail Event Lari**:
  - Hero banner event lari dengan hitung mundur waktu ke hari lomba.
  - Informasi rute, fasilitas (jersey dry-fit, medali finisher, water station, refreshment).
  - Pilihan kategori jarak lari (5K, 10K, 21K) beserta harga dan sisa kuota real-time.
- **Pendaftaran Multi-Pelari**:
  - Pendaftaran fleksibel: bisa daftar sendiri atau mendaftarkan banyak orang sekaligus dalam 1 kali pembayaran.
  - Form data pelari: Nama lengkap, No. NIK/KTP, Email, No. WhatsApp, Pilihan Ukuran Jersey (S, M, L, XL, XXL), Golongan Darah (A, B, AB, O), dan Kontak Darurat (Nama & No HP).
- **Pembayaran Tiket (Midtrans & Simulator)**:
  - Ringkasan total tagihan.
  - Tombol integrasi Midtrans Snap Gateway (QRIS, VA Bank, E-Wallet).
  - Tombol **Simulasi Bayar Instan** untuk pengujian langsung tanpa perlu gateway eksternal.
- **E-Tiket & BIB Runner**:
  - Tampilan kartu E-Tiket sporty bergaya nomor dada pelari (BIB).
  - Nomor BIB otomatis digenerate berurutan per kategori saat pembayaran berhasil.
  - QR Code resolusi tinggi untuk ditunjukkan kepada panitia di lokasi lomba.
  - Status badge: "Race Pack: Siap Diambil / Sudah Diambil" dan "Kehadiran Hari-H".
  - Tombol **Unduh PDF E-Tiket Resmi** untuk disimpan offline atau dicetak.
- **Profil & Pengaturan Server**:
  - Info akun peserta.
  - Dialog konfigurasi IP server API backend (memudahkan running di HP Android fisik via jaringan Wi-Fi).

---

## 💻 Panduan Menjalankan Sistem

### 1. Prasyarat Lingkungan
- **PHP** >= 8.2 & **Composer** (tersedia di sistem)
- **MySQL** (via XAMPP aktif di port 3306)
- **Flutter SDK** >= 3.x (tersedia di sistem)

---

### 2. Menjalankan Backend & Web Admin

1. Pastikan MySQL di XAMPP telah berjalan:
   ```bash
   # MySQL aktif pada port 3306 dengan database fun_run_db
   ```

2. Masuk ke direktori backend:
   ```bash
   cd backend
   ```

3. Jalankan server Laravel:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8001
   ```

4. Buka browser:
   - **Portal Admin**: [http://127.0.0.1:8001/admin](http://127.0.0.1:8001/admin)
   - **Kredensial Super Admin**:
     - Email: `admin@funrun.test`
     - Password: `password`
   - **Scanner Kamera QR**: [http://127.0.0.1:8001/admin/scan](http://127.0.0.1:8001/admin/scan)
   - **API Endpoint Event**: [http://127.0.0.1:8001/api/event/active](http://127.0.0.1:8001/api/event/active)

---

### 3. Menjalankan Aplikasi Mobile Flutter

1. Masuk ke direktori mobile:
   ```bash
   cd mobile
   ```

2. Jalankan aplikasi di Chrome / Android Emulator / Perangkat Fisik:
   ```bash
   # Menjalankan di Chrome Web (untuk uji coba cepat di browser)
   flutter run -d chrome

   # ATAU Menjalankan di Android Emulator / HP fisik
   flutter run
   ```

3. **Akun Peserta**:
   - Pengguna dapat langsung mendaftar akun baru dengan email apa saja melalui menu **"Daftar Baru"** di aplikasi mobile atau web.
   - Masuk menggunakan email & kata sandi yang telah didaftarkan.

---

## 📂 Struktur Proyek

```
fun_run/
├── backend/                  # Proyek Laravel 11
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   ├── Admin/        # Auth, Dashboard, Event, Scan, Ticket Controllers
│   │   │   └── Api/          # Auth, Event, Order, Ticket, Payment Webhook Controllers
│   │   ├── Models/           # User, Event, Category, Order, Ticket
│   │   └── Services/         # MidtransService, TicketService (BIB, QR, PDF)
│   ├── database/
│   │   ├── migrations/       # Schema events, categories, orders, tickets
│   │   └── seeders/          # DatabaseSeeder (Data demo lengkap)
│   ├── resources/views/
│   │   ├── admin/            # Dashboard, Scanner QR, Data Tiket, Edit Event
│   │   ├── layouts/          # Layout admin Tailwind CSS & FontAwesome
│   │   └── tickets/          # Template PDF E-Tiket resmi
│   └── routes/               # web.php & api.php
│
└── mobile/                   # Proyek Flutter 3.x
    └── lib/
        ├── models/           # UserModel, EventModel, CategoryModel, TicketModel, OrderModel
        ├── providers/        # AuthProvider, EventProvider, RegistrationProvider, TicketProvider
        ├── screens/
        │   ├── auth/         # LoginScreen, RegisterScreen
        │   ├── checkout/     # PaymentScreen (Midtrans Snap & Simulasi)
        │   ├── home/         # EventDetailScreen (Hero banner, kategori, rute)
        │   ├── profile/      # ProfileScreen & Pengaturan IP Server
        │   ├── registration/ # RegistrationFormScreen (Multi-runner dynamic form)
        │   ├── tickets/      # MyTicketsScreen, TicketDetailScreen (QR high-res & PDF)
        │   ├── main_navigation_screen.dart
        │   └── splash_screen.dart
        ├── services/         # ApiService
        └── main.dart
```

---

## YOUR_MIDTRANS_SERVER_KEY