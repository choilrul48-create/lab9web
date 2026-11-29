# Lab9Web - PHP Modular
Nama  :  CHOIRUL MAJID
NIM   :  312510174

Praktikum 9 Pemrograman Web: modularisasi program PHP menggunakan template, function, struktur direktori, dan routing sederhana.

## Tujuan
- Memahami modularisasi program dan manfaatnya.
- Membedakan `include`, `require`, `include_once`, dan `require_once`.
- Membuat template bersama (header dan footer).
- Membuat function PHP dengan parameter dan return.
- Menerapkan routing berbasis parameter `page` dengan whitelist dan halaman 404.
- Mengintegrasikan struktur modular ke aplikasi CRUD praktikum sebelumnya.

## Kebutuhan
- PHP 8 atau lebih baru
- Web server lokal (Apache via XAMPP/Laragon)
- MySQL/MariaDB
- Browser dan editor kode (VS Code)

## Cara Menjalankan
1. Salin folder project ke docroot (`htdocs` atau `www`), misalnya `Lab9Web`.
2. Buat database `db_latihan` dan impor tabel dari praktikum sebelumnya.
3. Sesuaikan koneksi di `config/database.php`.
4. Jalankan Apache dan MySQL.
5. Buka `http://localhost/Lab9Web/index.php`.

## Struktur Direktori
```
Lab9Web/
├── index.php            # router / titik masuk
├── config/
│   └── database.php     # koneksi database
├── views/
│   ├── header.php
│   ├── footer.php
│   ├── dashboard.php
│   └── 404.php
├── helpers/
│   └── functions.php    # function umum
├── modules/
│   ├── user/            # list, add, edit, delete
│   └── auth/            # login, logout
└── assets/
    ├── css/
    └── js/
```

## Daftar Rute
| Rute | File |
|------|------|
| `dashboard` | `views/dashboard.php` |
| `user/list` | `modules/user/list.php` |
| `user/add` | `modules/user/add.php` |
| `user/edit` | `modules/user/edit.php` |
| `user/delete` | `modules/user/delete.php` |

Rute yang tidak terdaftar menampilkan halaman 404.

## Langkah Praktikum
1. Menguji `include` dan `require`.
   
    menggunakan 'include'
   
     ![Tampilan Halaman Web](modular/1.jpg)
   
    menggunakan 'require'
   
      ![Tampilan Halaman Web](modular/1a.jpg)
   
2. Membuat template `header.php` dan `footer.php`.
   
   template header.php
   
    ![Tampilan Halaman Web](modular/2.jpg)
    ![Tampilan Halaman Web](modular/2a.jpg)
   
   template footer.php
   
    ![Tampilan Halaman Web](modular/3.jpg)
   ![Tampilan Halaman Web](modular/3a.jpg)
   
3. Membuat function dan memindahkannya ke `helpers/functions.php`.
   
   Membuat function dengan nama file helpels.php
   
     ![Tampilan Halaman Web](modular/4.jpg)
   
   meletakkan dan memanggil  function  kedalam  file home.php
   
   ![Tampilan Halaman Web](modular/4b.jpg)
   ![Tampilan Halaman Web](modular/4s.jpg)
   
   setelah itu ditambahkan lagi ke halaman ke-2 pada file about.php
   
   ![Tampilan Halaman Web](modular/4d.jpg)
   ![Tampilan Halaman Web](modular/4f.jpg)
   
4. Menyusun struktur direktori modular.
   
   ![Tampilan Halaman Web](modular/5.jpg)
   
5. Membuat router dengan whitelist dan halaman 404.
   
   ![Tampilan Halaman Web](modular/6.jpg)
   ![Tampilan Halaman Web](modular/6a.jpg)
   


