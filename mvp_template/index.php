<?php

// --- Includes and Setup ---
// Memasukkan semua file yang dibutuhkan
include_once("models/DB.php");
include("models/TabelPembalap.php");
include("views/ViewPembalap.php");
include("presenters/PresenterPembalap.php");
include("models/TabelSirkuit.php");
include("views/ViewSirkuit.php");
include("presenters/PresenterSirkuit.php");

// --- Inisialisasi Objek ---
// Membuat instance untuk Model, View, dan Presenter
$tabelPembalap = new TabelPembalap('localhost', 'mvp_db', 'root', ''); // Sesuaikan detail koneksi DB Anda
$viewPembalap = new ViewPembalap();
$presenter = new PresenterPembalap($tabelPembalap, $viewPembalap);

$tabelSirkuit = new TabelSirkuit('localhost', 'mvp_db', 'root', ''); // Sesuaikan detail koneksi DB Anda
$viewSirkuit = new ViewSirkuit();
$presenterSirkuit = new PresenterSirkuit($tabelSirkuit, $viewSirkuit);

// Tentukan tabel yang digunakan (default: pembalap)
$table = isset($_GET['table']) ? $_GET['table'] : (isset($_POST['table']) ? $_POST['table'] : 'pembalap');

// --- Logika Pengendali (Router) ---
// File ini bertindak sebagai "router" yang memutuskan
// aksi apa yang harus dilakukan berdasarkan input dari user (via GET atau POST)

// 1. Handle POST Submissions (Saat form Add/Edit di-submit)
// -----------------------------------------------------------
if (isset($_POST['action'])) {
    
    if ($table == 'sirkuit') {
        // Routing untuk Sirkuit
        if ($_POST['action'] == 'add') {
            $presenterSirkuit->tambahSirkuit(
                $_POST['nama'],
                $_POST['lokasi'],
                $_POST['panjang'],
                $_POST['kapasitas'],
                $_POST['tahunDibangun']
            );
            exit();
        } 
        else if ($_POST['action'] == 'edit') {
            $presenterSirkuit->ubahSirkuit(
                $_POST['id'], 
                $_POST['nama'],
                $_POST['lokasi'],
                $_POST['panjang'],
                $_POST['kapasitas'],
                $_POST['tahunDibangun']
            );
            exit();
        }
    } else {
        // Routing untuk Pembalap (default)
        if ($_POST['action'] == 'add') {
            // Memanggil presenter untuk menambah data baru
            $presenter->tambahPembalap(
                $_POST['nama'],
                $_POST['tim'],
                $_POST['negara'],
                $_POST['poinMusim'],
                $_POST['jumlahMenang']
            );
            // Setelah menambah, presenter akan me-redirect kembali ke index.php
            exit();

        } 
        else if ($_POST['action'] == 'edit') {
            // Memanggil presenter untuk mengubah data
            // Pastikan di form.html ada <input type="hidden" name="id" value="...">
            $presenter->ubahPembalap(
                $_POST['id'], 
                $_POST['nama'],
                $_POST['tim'],
                $_POST['negara'],
                $_POST['poinMusim'],
                $_POST['jumlahMenang']
            );
            // Setelah mengubah, presenter akan me-redirect kembali ke index.php
            exit();
        }
    }
}

// 2. Handle GET Actions (Saat link Delete diklik)
// -----------------------------------------------------------
else if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    
    $id = $_GET['id'];
    if ($table == 'sirkuit') {
        // Memanggil presenter untuk menghapus data sirkuit
        $presenterSirkuit->hapusSirkuit($id);
    } else {
        // Memanggil presenter untuk menghapus data pembalap
        $presenter->hapusPembalap($id);
    }
    // Setelah menghapus, presenter akan me-redirect kembali ke index.php
    exit();
}

// 3. Handle GET Screens (Saat link Add/Edit diklik untuk menampilkan form)
// -----------------------------------------------------------
else if (isset($_GET['screen'])) {
    
    if ($table == 'sirkuit') {
        // Routing untuk Sirkuit
        if ($_GET['screen'] == 'add') {
            $formHtml = $presenterSirkuit->tampilkanFormSirkuit();
            echo $formHtml;
        } 
        else if ($_GET['screen'] == 'edit' && isset($_GET['id'])) {
            $id = $_GET['id'];
            $formHtml = $presenterSirkuit->tampilkanFormSirkuit($id);
            echo $formHtml;
        }
        else {
            $html = $presenterSirkuit->tampilkanSirkuit();
            echo $html;
        }
    } else {
        // Routing untuk Pembalap (default)
        if ($_GET['screen'] == 'add') {
            // Menampilkan form tambah (kosong)
            // Method ini akan me-return string HTML
            $formHtml = $presenter->tampilkanFormPembalap();
            echo $formHtml;
        } 
        else if ($_GET['screen'] == 'edit' && isset($_GET['id'])) {
            // Menampilkan form edit (dengan data yang sudah ada)
            $id = $_GET['id'];
            // Kita kirim ID ke presenter agar ia bisa mengambil data
            // yang sesuai dan mengisinya ke form
            $formHtml = $presenter->tampilkanFormPembalap($id); // INI PERBAIKANNYA
            echo $formHtml;
        }
        else {
            // Jika parameter 'screen' tidak dikenal, tampilkan list default
            $html = $presenter->tampilkanPembalap();
            echo $html;
        }
    }
}

// 4. Default View (Tampilan utama saat halaman dibuka)
// -----------------------------------------------------------
else {
    if ($table == 'sirkuit') {
        // Tampilan utama untuk sirkuit
        $html = $presenterSirkuit->tampilkanSirkuit();
        echo $html;
    } else {
        // Tampilan utama, yaitu tabel list pembalap
        $html = $presenter->tampilkanPembalap();
        echo $html;
    }
}

?>