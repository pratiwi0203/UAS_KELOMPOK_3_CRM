====================================================================
**MINI CRM WAJATRI — PT Wangsa Jatra Lestari (Packaging Solutions)**
====================================================================

1. Autentikasi & Hak Akses (Role-Based Access)
   - **Admin**: Memiliki akses penuh untuk mengelola akun pengguna (menu *Users*), memantau statistik seluruh tim di Dashboard, serta melihat/mengelola semua data *Contacts*, *Leads*, dan *Follow-ups*.
   - **Sales**: Hanya dapat mengakses, mengedit, dan memantau data *Contacts*, *Leads*, *Follow-ups*, serta notifikasi yang ditugaskan kepada dirinya sendiri.
2. STRUKTUR DIREKTORI
Mini_crm_wjl
├── assets/
│   ├── style.css         # Master stylesheet seluruh halaman sistem
│   └── logo.png          # Logo perusahaan (opsional)
├── config.php            # Koneksi database PDO & helper autentikasi
├── database.sql          # Skema & data awal database MySQL (mini_crm_wjl)
├── header.php            # Layout sidebar, topbar, search, notifikasi & dropdown profil
├── footer.php            # Footer & script JS interaktif
├── login.php             # Halaman masuk sistem
├── logout.php            # Proses keluar & hapus sesi
├── index.php             # Dashboard utama (KPI, Pipeline, Grafik, Performa)
├── contacts.php          # Manajemen data perusahaan prospek & pelanggan
├── contact_form.php      # Form tambah & edit data contact
├── contact_delete.php    # Hapus data contact
├── leads.php             # Manajemen peluang penjualan & status pipeline
├── lead_form.php         # Form tambah & edit data lead
├── lead_delete.php       # Hapus data lead
├── followups.php         # Riwayat aktivitas tindak lanjut sales
├── followup_form.php     # Form pencatatan follow-up & jadwal berikutnya
├── reports.php           # Laporan penjualan per kategori & performa sales
├── users.php             # Manajemen pengguna (khusus Admin)
└── profile.php           # Pengaturan profil & ubah password pengguna

2. CARA INSTALASI LOKAL (LARAGON)
   a. Letakkan folder proyek ke dalam direktori root web server:
      - Laragon : C:\laragon\www\mini_crm_wjl
   b. Buka phpMyAdmin (http://localhost/phpmyadmin), buat database
      bernama `mini_crm_wjl` lalu import file `database.sql`.
   c. Sesuaikan pengaturan database di `config.php` jika diperlukan
      (default: host=localhost, db=mini_crm_wjl, user=root, pass=1234).
   d. Akses sistem melalui browser:
      http://localhost/mini_crm_wjl/login.php

3. AKUN DEFAULT ADMINISTRATOR
   - Username : admin
   - Password : admin1234
====================================================================