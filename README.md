# SPK SMART PHP

Sistem Pendukung Keputusan (SPK) menggunakan metode **SMART (Simple Multi-Attribute Rating Technique)** berbasis PHP.

## Fitur

- 🔐 **Autentikasi**: Login & Register
- 📊 **Manajemen Kriteria**: Tambah, edit, hapus kriteria penilaian
- 👥 **Manajemen Alternatif**: Kelola data alternatif yang akan dinilai
- ✅ **Penilaian**: Input nilai untuk setiap alternatif berdasarkan kriteria
- 🧮 **Perhitungan SMART**: Kalkulasi otomatis menggunakan metode SMART
- 🏆 **Perangkingan**: Hasil akhir berupa ranking alternatif terbaik
- 👤 **Manajemen User & Profil**

## Teknologi

- **Backend**: PHP
- **Frontend**: HTML, CSS, JavaScript, Bootstrap 5
- **Database**: MySQL

## Cara Penggunaan

1. **Clone repository**
   ```bash
   git clone https://github.com/username/spk-smart-php.git
   ```

2. **Konfigurasikan database**
   - Import file SQL yang tersedia (jika ada) ke MySQL
   - Sesuaikan konfigurasi database di `src/server/config/`

3. **Jalankan dengan Laragon/XAMPP**
   - Letakkan folder proyek di `www/` (Laragon) atau `htdocs/` (XAMPP)
   - Akses melalui browser: `http://localhost/spk-smart-php/src/views/`

## Struktur Folder

```
spk-smart-php/
├── src/
│   ├── assets/        # CSS, JS, gambar, dll
│   ├── components/    # Komponen PHP yang dapat digunakan ulang
│   ├── scripts/       # Script JavaScript
│   ├── server/        # Backend logic
│   │   ├── api/       # API endpoints
│   │   ├── config/    # Konfigurasi database
│   │   └── functions/ # Fungsi-fungsi PHP
│   └── views/         # Halaman-halaman UI
└── README.md
```

## Lisensi

MIT License
