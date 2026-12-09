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