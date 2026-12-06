# Tugas Praktikum 10 DPBO

## Janji
Saya Ingrid Gabryella Nainggolan dengan NIM 2506442 mengerjakan TP 4 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## PetStay - Sistem Informasi Penitipan Hewan

## Deskripsi Program

PetStay merupakan aplikasi Sistem Informasi Penitipan Hewan yang dikembangkan menggunakan PHP Native dengan menerapkan konsep Object-Oriented Programming (OOP) dan arsitektur Model-View-ViewModel (MVVM).

Aplikasi ini dirancang untuk membantu pengelolaan data pemilik hewan, data hewan, data kamar, dan data penitipan. Pengguna dapat melakukan pengelolaan data melalui fitur CRUD (Create, Read, Update, Delete).

PetStay menggunakan database MySQL dengan nama `PetStay`. Database ini terdiri dari empat tabel utama yang saling berhubungan melalui Primary Key (PK) dan Foreign Key (FK).

## Fitur Aplikasi

1. **Manajemen Data Pemilik**
   - Menambahkan data pemilik hewan.
   - Menampilkan seluruh data pemilik.
   - Mengubah data pemilik.
   - Menghapus data pemilik.

2. **Manajemen Data Hewan**
   - Menambahkan data hewan beserta pemiliknya.
   - Menampilkan data hewan dan nama pemilik.
   - Mengubah data hewan.
   - Menghapus data hewan.

3. **Manajemen Data Kamar**
   - Menambahkan data kamar penitipan.
   - Menampilkan informasi kamar.
   - Mengubah data kamar.
   - Menghapus data kamar.

4. **Manajemen Data Penitipan**
   - Menambahkan data penitipan hewan.
   - Memilih hewan beserta nama pemiliknya melalui dropdown.
   - Memilih kamar yang digunakan.
   - Mengatur tanggal masuk dan tanggal keluar.
   - Mengatur status penitipan.
   - Menampilkan informasi penitipan.
   - Mengubah data penitipan.
   - Menghapus data penitipan.

## Arsitektur MVVM

Aplikasi PetStay menerapkan arsitektur Model-View-ViewModel (MVVM) dengan pembagian tanggung jawab sebagai berikut:

1. **Model**
   - Mengelola interaksi dengan database.
   - Menjalankan operasi CRUD.
   - Mengambil dan mengolah data dari database.
   - Menggunakan PDO untuk menjalankan perintah SQL.

2. **View**
   - Menampilkan antarmuka aplikasi menggunakan file HTML.
   - Menggunakan placeholder `{{...}}` sebagai tempat data yang akan ditampilkan.
   - Tidak menggunakan tag PHP di dalam file template HTML.

3. **ViewModel**
   - Menjadi penghubung antara Model dan View.
   - Mengambil data dari Model.
   - Mengolah data menjadi tampilan HTML.
   - Menggunakan `file_get_contents()` dan `str_replace()` untuk melakukan data binding.
   - Menggunakan `htmlspecialchars()` untuk melakukan sanitasi data sebelum ditampilkan.

4. **index.php**
   - Menjadi titik masuk utama aplikasi.
   - Mengatur navigasi dan pemanggilan ViewModel berdasarkan entity dan action yang dipilih.
   - Mengatur proses CRUD melalui ViewModel.

## Struktur Folder

```text
TP10DPBO2526C2/
│
├── project/
│   ├── config/
│   │   └── database.php
│   │
│   ├── database/
│   │   └── tp10-mvvm.sql
│   │
│   ├── Models/
│   │   ├── PemilikModel.php
│   │   ├── HewanModel.php
│   │   ├── KamarModel.php
│   │   └── PenitipanModel.php
│   │
│   ├── ViewModels/
│   │   ├── PemilikViewModel.php
│   │   ├── HewanViewModel.php
│   │   ├── KamarViewModel.php
│   │   └── PenitipanViewModel.php
│   │
│   ├── Views/
│   │   ├── layout.html
│   │   ├── pemilik_list.html
│   │   ├── pemilik_form.html
│   │   ├── hewan_list.html
│   │   ├── hewan_form.html
│   │   ├── kamar_list.html
│   │   ├── kamar_form.html
│   │   ├── penitipan_list.html
│   │   └── penitipan_form.html
│   │
│   └── index.php
│
├── dokumentasi/
│   └── Dokumentasi_TP10.mp4
│
└── README.md
```

## Struktur Database

Database yang digunakan dalam aplikasi ini bernama `PetStay` dan terdiri dari empat tabel utama, yaitu `pemilik`, `hewan`, `kamar`, dan `penitipan`.

### 1. Tabel Pemilik

Tabel `pemilik` digunakan untuk menyimpan informasi mengenai pemilik hewan yang menggunakan layanan penitipan.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_pemilik | INT | Primary Key, Auto Increment |
| nama_pemilik | VARCHAR(100) | Nama pemilik hewan |
| no_hp | VARCHAR(15) | Nomor telepon pemilik |

**Penjelasan:**
- `id_pemilik` merupakan Primary Key (PK) yang menjadi identitas unik setiap pemilik.
- `nama_pemilik` menyimpan nama lengkap pemilik hewan.
- `no_hp` menyimpan nomor telepon pemilik untuk keperluan komunikasi.

### 2. Tabel Hewan

Tabel `hewan` digunakan untuk menyimpan informasi mengenai hewan yang dimiliki oleh setiap pemilik.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_hewan | INT | Primary Key, Auto Increment |
| id_pemilik | INT | Foreign Key |
| nama_hewan | VARCHAR(100) | Nama hewan |
| jenis_hewan | ENUM | Jenis hewan |

**Penjelasan:**
- `id_hewan` merupakan Primary Key (PK) yang menjadi identitas unik setiap hewan.
- `id_pemilik` merupakan Foreign Key (FK) yang mengacu pada `id_pemilik` di tabel `pemilik`.
- `nama_hewan` menyimpan nama hewan yang dimiliki.
- `jenis_hewan` menyimpan kategori hewan yang terdiri dari Kucing, Anjing, Kelinci, dan Hamster.

### 3. Tabel Kamar

Tabel `kamar` digunakan untuk menyimpan informasi mengenai kamar yang tersedia untuk layanan penitipan hewan.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_kamar | INT | Primary Key, Auto Increment |
| kode_kamar | VARCHAR(50) | Kode unik kamar |
| jenis_hewan | ENUM | Jenis hewan yang dapat menempati kamar |
| harga_per_hari | DECIMAL(10,2) | Harga penitipan per hari |
| status_kamar | ENUM | Status ketersediaan kamar |

**Penjelasan:**
- `id_kamar` merupakan Primary Key (PK) yang menjadi identitas unik setiap kamar.
- `kode_kamar` digunakan sebagai kode identifikasi kamar dan memiliki constraint UNIQUE.
- `jenis_hewan` menentukan jenis hewan yang dapat menempati kamar, yaitu Kucing, Anjing, Kelinci, atau Hamster.
- `harga_per_hari` menyimpan biaya penitipan hewan untuk setiap hari.
- `status_kamar` menunjukkan kondisi kamar, yaitu Tersedia atau Terisi.

### 4. Tabel Penitipan

Tabel `penitipan` digunakan untuk menyimpan informasi transaksi penitipan hewan, mulai dari pemilihan hewan dan kamar hingga periode penitipan.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_penitipan | INT | Primary Key, Auto Increment |
| id_hewan | INT | Foreign Key |
| id_kamar | INT | Foreign Key |
| tanggal_masuk | DATE | Tanggal mulai penitipan |
| tanggal_keluar | DATE | Tanggal selesai penitipan |
| status_penitipan | ENUM | Status transaksi penitipan |

**Penjelasan:**
- `id_penitipan` merupakan Primary Key (PK) yang menjadi identitas unik setiap transaksi penitipan.
- `id_hewan` merupakan Foreign Key (FK) yang mengacu pada `id_hewan` di tabel `hewan`.
- `id_kamar` merupakan Foreign Key (FK) yang mengacu pada `id_kamar` di tabel `kamar`.
- `tanggal_masuk` menyimpan tanggal dimulainya penitipan.
- `tanggal_keluar` menyimpan tanggal berakhirnya penitipan.
- `status_penitipan` menunjukkan kondisi transaksi, yaitu Dipesan, Berlangsung, Selesai, atau Dibatalkan.

## Relasi Antar Tabel

Database PetStay memiliki tiga relasi utama yang menghubungkan keempat tabel.

1. **Relasi Pemilik dengan Hewan (One-to-Many)**

   - Tabel `pemilik` memiliki Primary Key berupa `id_pemilik`.
   - Tabel `hewan` memiliki Foreign Key berupa `id_pemilik`.
   - Satu pemilik dapat memiliki lebih dari satu hewan.
   - Setiap hewan hanya terhubung dengan satu pemilik.

2. **Relasi Hewan dengan Penitipan (One-to-Many)**

   - Tabel `hewan` memiliki Primary Key berupa `id_hewan`.
   - Tabel `penitipan` memiliki Foreign Key berupa `id_hewan`.
   - Satu hewan dapat memiliki beberapa riwayat penitipan.
   - Setiap transaksi penitipan hanya mencatat satu hewan.

3. **Relasi Kamar dengan Penitipan (One-to-Many)**

   - Tabel `kamar` memiliki Primary Key berupa `id_kamar`.
   - Tabel `penitipan` memiliki Foreign Key berupa `id_kamar`.
   - Satu kamar dapat digunakan dalam beberapa transaksi penitipan pada waktu yang berbeda.
   - Setiap transaksi penitipan menggunakan satu kamar.

### Penerapan Primary Key dan Foreign Key

**Primary Key (PK)** merupakan atribut yang digunakan sebagai identitas unik untuk setiap record dalam suatu tabel. Setiap tabel memiliki Primary Key yang nilainya tidak boleh sama dan tidak boleh NULL.

**Foreign Key (FK)** merupakan atribut yang digunakan untuk menghubungkan suatu tabel dengan tabel lainnya melalui referensi ke Primary Key pada tabel yang berelasi.

Dalam database PetStay, penerapan Primary Key dan Foreign Key bertujuan untuk:
- Menjaga keunikan setiap data.
- Menghubungkan data antar tabel.
- Menjaga referential integrity atau konsistensi hubungan antar data.
- Mencegah data yang tidak memiliki referensi valid pada tabel terkait.

Database juga menerapkan beberapa aturan relasi:
- `ON DELETE RESTRICT` mencegah penghapusan data yang masih digunakan oleh tabel lain.
- `ON UPDATE CASCADE` memungkinkan perubahan nilai Primary Key diteruskan ke Foreign Key yang terkait.

## Dokumentasi
https://github.com/user-attachments/assets/02234200-c476-40a9-bf8e-3c36ea867bce

