<<<<<<< HEAD
WJL PACKAGING CRM - PETUNJUK INSTALASI

Kebutuhan: XAMPP (Apache + MySQL), PHP 7.4+.

1. Ekstrak folder Management_Pelanggan_WJL ke C:\xampp\htdocs\
2. Buka XAMPP, jalankan Apache dan MySQL.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, pilih file database.sql dari folder Management_Pelanggan_WJL, lalu klik Import/Go.
   File ini membuat database Management_Pelanggan_WJL beserta tabel users, contacts, leads, followups.
5. Buka http://localhost/Management_Pelanggan_WJL/setup_admin.php satu kali untuk membuat akun awal.
6. Login melalui http://localhost/Management_Pelanggan_WJL/login.php
   Username: admin
   Password: admin123
7. Setelah berhasil membuat akun, hapus setup_admin.php dari folder demi keamanan.

Jika MySQL Anda memakai password, ubah $pass di config.php.
Alur penggunaan:
- Tambah Contacts terlebih dahulu (perusahaan/prospek).
- Tambah Packaging Leads dan hubungkan ke Contact.
- Catat komunikasi melalui Follow-ups.
- Dashboard menampilkan ringkasan data dan pipeline.

Catatan bisnis:
Nama modul dan kolom dirancang mengikuti contoh CRM pada slide. Kategori produk/layanan seperti dus/kotak kemasan hanya contoh pengisian; sesuaikan dengan katalog dan proses bisnis resmi perusahaan.
Keamanan untuk demo kelas: gunakan hanya data dummy, bukan data pelanggan asli.
=======
====================================================================
MINI CRM WAJATRI — PT Wangsa Jatra Lestari (Packaging Solutions)
====================================================================

1. STRUKTUR DIREKTORI
   - assets/style.css     : Master stylesheet seluruh halaman sistem
   - assets/logo.png      : Logo perusahaan (opsional)
   - config.php           : Koneksi database PDO & helper autentikasi
   - database.sql         : Skema & data awal database MySQL (mini_crm_wjl)
   - login.php            : Halaman masuk sistem
   - logout.php           : Proses keluar & hapus sesi
   - index.php            : Dashboard utama (KPI, Pipeline, Grafik, Performa)
   - contacts.php         : Manajemen data perusahaan prospek & pelanggan
   - contact_form.php     : Form tambah & edit data contact
   - contact_delete.php   : Hapus data contact
   - leads.php            : Manajemen peluang penjualan & status pipeline
   - lead_form.php        : Form tambah & edit data lead
   - lead_delete.php      : Hapus data lead
   - followups.php        : Riwayat aktivitas tindak lanjut sales
   - followup_form.php    : Form pencatatan follow-up & jadwal berikutnya
   - reports.php          : Laporan penjualan per kategori & performa sales
   - users.php            : Manajemen pengguna (khusus Admin)
   - profile.php          : Pengaturan profil & ubah password pengguna

2. CARA INSTALASI LOKAL (XAMPP / LARAGON)
   a. Letakkan folder proyek ke dalam direktori root web server:
      - Laragon : C:\laragon\www\Management_Pelanggan
      - XAMPP   : C:\xampp\htdocs\Management_Pelanggan
   b. Buka phpMyAdmin (http://localhost/phpmyadmin), buat database
      bernama `mini_crm_wjl` lalu import file `database.sql`.
   c. Sesuaikan pengaturan database di `config.php` jika diperlukan
      (default: host=localhost, db=mini_crm_wjl, user=root, pass=1234).
   d. Akses sistem melalui browser:
      http://localhost/Management_Pelanggan/login.php

3. AKUN DEFAULT ADMINISTRATOR
   - Username : admin
   - Password : admin1234
====================================================================
>>>>>>> d448d315af394fc90cfbfd5cf12bfc0f26bec9fb
