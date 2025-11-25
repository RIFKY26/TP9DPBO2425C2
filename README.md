# TP9DPBO2425

## Janji

Saya RIFKY FADHILLAH AKBAR dengan NIM 2401248 mengerjakan Tugas Praktikum 9 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## Struktur Folder

Berikut adalah struktur direktori dari implementasi arsitektur MVP pada proyek ini:

```
mvp_template/
├── models/                     # Layer Model (Akses Database & Objek Data)
│   ├── DB.php                  # Konfigurasi koneksi PDO Database
│   ├── KontrakModel.php        # Interface untuk Model Pembalap
│   ├── KontrakModelSirkuit.php # Interface untuk Model Sirkuit
│   ├── Pembalap.php            # Class Object (POJO) Pembalap
│   ├── Sirkuit.php             # Class Object (POJO) Sirkuit
│   ├── TabelPembalap.php       # Implementasi Query CRUD Pembalap
│   └── TabelSirkuit.php        # Implementasi Query CRUD Sirkuit
│
├── presenters/                 # Layer Presenter (Penghubung Model & View)
│   ├── KontrakPresenter.php        # Interface Presenter Pembalap
│   ├── KontrakPresenterSirkuit.php # Interface Presenter Sirkuit
│   ├── PresenterPembalap.php       # Logic menangani data Pembalap
│   └── PresenterSirkuit.php        # Logic menangani data Sirkuit
│
├── template/                   # File HTML Murni (Skin)
│   ├── form_sirkuit.html       # Template Form Tambah/Edit Sirkuit
│   ├── form.html               # Template Form Tambah/Edit Pembalap
│   ├── skin_sirkuit.html       # Template Tabel List Sirkuit
│   └── skin.html               # Template Tabel List Pembalap
│
├── views/                      # Layer View (Output Generator)
│   ├── KontrakView.php         # Interface View Pembalap
│   ├── KontrakViewSirkuit.php  # Interface View Sirkuit
│   ├── ViewPembalap.php        # Logic merender HTML Pembalap
│   └── ViewSirkuit.php         # Logic merender HTML Sirkuit
│
├── index.php                   # Main Entry Point & Routing
├── mvp_db.sql                  # File Query Database MySQL
└── README.md                   # Dokumentasi Proyek
```

## 🗄️ Desain Program

```
<img width="555" height="286" alt="image" src="https://github.com/user-attachments/assets/64d2df8c-bfd2-437f-98a7-d02fae89f9ea" />

```

## 📄 Tabel: pembalap

Menyimpan data statistik dan informasi pembalap F1.

| Atribut | Tipe Data | Keterangan |
|---------|-----------|------------|
| id | INT | Primary Key, Auto Increment |
| nama | VARCHAR(255) | Nama Lengkap Pembalap |
| tim | VARCHAR(255) | Nama Tim (Constructor) |
| negara | VARCHAR(255) | Asal Negara |
| poinMusim | INT | Total Poin Musim Ini |
| jumlahMenang | INT | Total Kemenangan (Podium 1) |

## 📄 Tabel: sirkuit

Menyimpan data informasi lintasan balap.

| Atribut | Tipe Data | Keterangan |
|---------|-----------|------------|
| id | INT | Primary Key, Auto Increment |
| nama | VARCHAR(255) | Nama Resmi Sirkuit |
| lokasi | VARCHAR(255) | Lokasi Sirkuit |
| panjang | DECIMAL(5,2) | Panjang Lintasan (KM) |
| kapasitas | INT | Kapasitas Penonton |
| tahunDibangun | INT | Tahun Sirkuit Dibangun |

## 🚀 Fitur Yang Tersedia

- **CRUD Pembalap** → melihat, menambah, mengedit, menghapus data Pembalap
- **CRUD Sirkuit** → melihat, menambah, mengedit, menghapus data Sirkuit
- **Navigasi Modul** → berpindah antara menu Pembalap & Sirkuit

## 🔄 Alur Program (Arsitektur MVP)

1. **User mengakses index.php dengan parameter table**
   - `?table=sirkuit` → memanggil PresenterSirkuit
   - `default` → memanggil PresenterPembalap

2. **Presenter meminta data ke Model** (TabelPembalap/TabelSirkuit)

3. **Model melakukan query ke database** dan mengembalikan objek data

4. **Presenter meneruskan data ke View**

5. **View membaca template HTML** dan mengisi data ke dalamnya

6. **Output HTML ditampilkan ke browser user**

## 📌 Data Manipulation (POST)

1. **User submit form** → data dikirim ke index.php

2. **Presenter validasi data** → Model lakukan INSERT / UPDATE / DELETE

3. **Setelah sukses** → dilakukan redirect ke halaman utama

## 🔍 Detail Alur CRUD

### Create (Tambah Data)
```
User klik "Tambah" 
  → GET: index.php?table=pembalap&screen=add
  → Presenter->tampilkanFormPembalap()
  → View->tampilFormPembalap(null)
  → Render form kosong
  
User isi form & submit
  → POST: index.php dengan action=add
  → Presenter->tambahPembalap(...)
  → Model->addPembalap(...)
  → Database INSERT
  → Redirect ke list
```

### Read (Lihat Data)
```
User buka halaman utama
  → GET: index.php
  → Presenter->tampilkanPembalap()
  → Model->getAllPembalap()
  → Database SELECT
  → Convert ke object Pembalap
  → View->tampilPembalap($list)
  → Render tabel dengan data
```

### Update (Edit Data)
```
User klik "Edit"
  → GET: index.php?table=pembalap&screen=edit&id=1
  → Presenter->tampilkanFormPembalap($id)
  → Model->getPembalapById($id)
  → View->tampilFormPembalap($data)
  → Render form dengan prefill data
  
User edit & submit
  → POST: index.php dengan action=edit
  → Presenter->ubahPembalap(...)
  → Model->updatePembalap(...)
  → Database UPDATE
  → Redirect ke list
```

### Delete (Hapus Data)
```
User klik "Hapus"
  → Konfirmasi dialog
  → GET: index.php?table=pembalap&action=delete&id=1
  → Presenter->hapusPembalap($id)
  → Model->deletePembalap($id)
  → Database DELETE
  → Redirect ke list
```

# DOKUMENTASI


https://github.com/user-attachments/assets/211a0d66-3f11-4ec1-984f-16b96aafb003



