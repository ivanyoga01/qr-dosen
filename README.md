# Sistem Absensi Dosen dengan QR Code

Aplikasi web untuk manajemen absensi dosen menggunakan teknologi QR Code yang dibangun dengan CodeIgniter 4. Sistem ini memungkinkan admin untuk mengelola data dosen, membuat agenda kegiatan, dan melacak kehadiran dosen melalui scan QR Code.

## Fitur Utama

### 🔐 Sistem Autentikasi
- Login dengan username dan password
- Role-based access (Admin dan Dosen)
- Session management yang aman

### 👨‍🏫 Manajemen Dosen
- CRUD (Create, Read, Update, Delete) data dosen
- Generate QR Code unik untuk setiap dosen
- Print QR Code untuk keperluan absensi
- View dan edit profil dosen

### 📅 Manajemen Agenda
- Buat agenda kegiatan/pertemuan
- Edit dan hapus agenda
- Validasi tanggal unik untuk setiap agenda
- Tracking agenda yang aktif

### ✅ Sistem Absensi
- Absensi menggunakan scan QR Code
- Real-time tracking kehadiran
- Laporan absensi per agenda
- Status kehadiran (hadir/tidak hadir)
- Detail absensi dengan informasi lengkap

### 📊 Dashboard & Laporan
- Dashboard utama dengan ringkasan data
- Laporan absensi per agenda
- Statistik kehadiran dosen
- Interface yang user-friendly dengan AdminLTE

## Teknologi yang Digunakan

- **Framework**: CodeIgniter 4
- **QR Code Generator**: Endroid QR Code & Bacon QR Code
- **Frontend**: AdminLTE (Bootstrap-based)
- **Database**: MySQL/MariaDB
- **PHP Version**: 7.4 atau lebih tinggi

## Instalasi & Setup

### 1. Clone Repository
```bash
git clone <repository-url>
cd qr-dosen
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Konfigurasi Environment
```bash
cp env .env
```

Edit file `.env` dan sesuaikan konfigurasi:
```env
# Database Configuration
database.default.hostname = localhost
database.default.database = qr_dosen_db
database.default.username = your_username
database.default.password = your_password
database.default.DBDriver = MySQLi

# Base URL
app.baseURL = 'http://localhost:8080/'
```

### 4. Setup Database
Buat database MySQL dan import struktur tabel yang diperlukan:
- `users` (untuk data dosen dan admin)
- `agenda` (untuk data agenda kegiatan)
- `absensi_dosen` (untuk data absensi)

### 5. Jalankan Aplikasi
```bash
php spark serve
```

Akses aplikasi di: `http://localhost:8080`

## Cara Penggunaan

### Login Sistem
1. Akses aplikasi melalui browser
2. Login menggunakan kredensial admin atau dosen
3. Sistem akan mengarahkan ke dashboard sesuai role

### Untuk Admin

#### Manajemen Dosen
1. **Tambah Dosen Baru**
   - Navigasi ke menu "Dosen" → "Tambah Dosen"
   - Isi form data dosen (nama, username, password)
   - Klik "Simpan" untuk menyimpan data

2. **Generate QR Code**
   - Pilih dosen dari daftar
   - Klik "Generate QR Code"
   - Print QR Code untuk keperluan absensi

#### Manajemen Agenda
1. **Buat Agenda Baru**
   - Navigasi ke menu "Agenda" → "Tambah Agenda"
   - Isi nama agenda dan tanggal
   - Klik "Simpan"

2. **Lihat Laporan Absensi**
   - Navigasi ke menu "Absensi Dosen"
   - Pilih agenda untuk melihat detail kehadiran
   - Export atau print laporan jika diperlukan

### Untuk Dosen
1. **Scan QR Code untuk Absensi**
   - Gunakan QR Code yang telah digenerate
   - Scan pada agenda yang aktif
   - Sistem akan mencatat kehadiran secara otomatis

2. **Lihat Riwayat Absensi**
   - Login ke sistem
   - Navigasi ke "Absensi Dosen"
   - Lihat riwayat kehadiran personal

## Struktur Database

### Tabel `users`
- `id` (Primary Key)
- `username`
- `password` (hashed)
- `nama_dosen`
- `role` (admin/dosen)

### Tabel `agenda`
- `id` (Primary Key)
- `nama_agenda`
- `tanggal`

### Tabel `absensi_dosen`
- `id` (Primary Key)
- `id_dosen` (Foreign Key ke users)
- `id_agenda` (Foreign Key ke agenda)
- `waktu_absen`

## Server Requirements

PHP version 7.4 atau lebih tinggi dengan ekstensi berikut:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)
- [gd](http://php.net/manual/en/image.installation.php) (untuk generate QR Code)
- [json](http://php.net/manual/en/json.installation.php) (default enabled)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) (untuk MySQL)
- [libcurl](http://php.net/manual/en/curl.requirements.php) (untuk HTTP requests)

## Fitur Keamanan

- ✅ Password hashing menggunakan PHP `password_hash()`
- ✅ Session management yang aman
- ✅ CSRF protection (CodeIgniter 4 built-in)
- ✅ Input validation dan sanitization
- ✅ Role-based access control
- ✅ SQL injection prevention (Query Builder)

## Troubleshooting

### QR Code tidak ter-generate
- Pastikan ekstensi GD terinstall
- Periksa permission folder `public/uploads/qr_codes/`
- Pastikan library Endroid QR Code terinstall dengan benar

### Database connection error
- Periksa konfigurasi database di file `.env`
- Pastikan MySQL service berjalan
- Verifikasi username dan password database

### Session tidak tersimpan
- Periksa permission folder `writable/session/`
- Pastikan konfigurasi session di `app/Config/Session.php`

## Kontribusi

Untuk berkontribusi pada proyek ini:
1. Fork repository
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## Lisensi

Proyek ini menggunakan lisensi MIT. Lihat file `LICENSE` untuk detail lengkap.

## Catatan Penting

⚠️ **Keamanan**: Pastikan untuk mengubah konfigurasi default sebelum deployment ke production

⚠️ **Backup**: Selalu lakukan backup database secara berkala

⚠️ **Update**: Periksa update CodeIgniter 4 secara berkala untuk patch keamanan

---

**Dikembangkan dengan ❤️ menggunakan CodeIgniter 4**
