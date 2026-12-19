# Kaganga

Aplikasi Android untuk belajar membaca dan menulis **aksara Lampung**.

## Fitur
- Kenali aksara: 20 huruf induk (Ka sampai Gha)
- Belajar membaca: kuis kosakata dan pola kalimat
- Belajar menulis: tebalkan aksara dengan jari, lalu diberi nilai perkiraan
- Uji kompetensi dan riwayat nilai
- Login dengan token

## Teknologi
- Android: Java, Android Studio (minSdk 26), Retrofit, Glide
- Server: CodeIgniter 4, PHP 8.2
- Database: MySQL

## Struktur
- `android/` : proyek Android Studio
- `backend/` : server CodeIgniter 4 (API)
- `backend/database/kaganga_db.sql` : struktur dan data awal database

## Cara menjalankan
1. Nyalakan MySQL (XAMPP), lalu impor `backend/database/kaganga_db.sql` lewat phpMyAdmin.
2. Salin `backend/.env.example` menjadi `backend/.env`, lalu sesuaikan `app.baseURL` dan pengaturan database.
3. Di folder `backend`, jalankan: `php spark serve --host 127.0.0.1`
4. Buka folder `android` di Android Studio.
5. Atur `BASE_URL` di `ApiClient.java`:
   - emulator: `http://10.0.2.2:8080/`
   - HP lewat kabel USB: `http://127.0.0.1:8080/` dan jalankan `adb -d reverse tcp:8080 tcp:8080`
   - HP lewat Wi-Fi/hotspot: `http://IP-LAPTOP:8080/` (jalankan server dengan `--host 0.0.0.0`)
6. Jalankan aplikasi (tombol Run).

## Catatan
- Gambar aksara dan kosakata perlu diperiksa oleh guru atau penutur bahasa Lampung.
- Sumber foto dan ilustrasi Menara Siger: [isi sumbernya].

## Pembuat
Berillia Zahra
