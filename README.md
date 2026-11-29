# Lab9Web - PHP Modular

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
     ![Tampilan Halaman Web](modular/1.jpg)
   
3. Membuat template `header.php` dan `footer.php`.
4. Membuat function dan memindahkannya ke `helpers/functions.php`.
5. Menyusun struktur direktori modular.
6. Membuat router dengan whitelist dan halaman 404.
7. Refactoring aplikasi CRUD ke struktur modular.

## Kendala dan Solusi
| Kendala | Solusi |
|---------|--------|
| (isi kendala yang ditemukan) | (isi cara mengatasinya) |

## Screenshot
Tambahkan screenshot struktur direktori, template, function, routing, dan hasil pengujian CRUD.
