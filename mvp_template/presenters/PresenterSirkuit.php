<?php

include_once(__DIR__ . "/KontrakPresenterSirkuit.php");
include_once(__DIR__ . "/../models/TabelSirkuit.php");
include_once(__DIR__ . "/../models/Sirkuit.php");
include_once(__DIR__ . "/../views/ViewSirkuit.php");

class PresenterSirkuit implements KontrakPresenterSirkuit
{
    // Model TabelSirkuit untuk operasi database
    private $tabelSirkuit; // Instance dari TabelSirkuit (Model)
    private $viewSirkuit; // Instance dari ViewSirkuit (View)

    // Data list sirkuit
    private $listSirkuit = []; // Menyimpan array objek Sirkuit

    public function __construct($tabelSirkuit, $viewSirkuit)
    {
        $this->tabelSirkuit = $tabelSirkuit;
        $this->viewSirkuit = $viewSirkuit;
        $this->initListSirkuit();
    }

    // Method untuk initialisasi list sirkuit dari database
    public function initListSirkuit()
    {
        $data = $this->tabelSirkuit->getAllSirkuit();

        //buat objek sirkuit dari database
        $this->listSirkuit = [];
        foreach ($data as $item){
            $sirkuit = new Sirkuit(
                $item['id'],
                $item['nama'],
                $item['lokasi'],
                $item['panjang'],
                $item['kapasitas'],
                $item['tahunDibangun']
            );
            $this->listSirkuit[] = $sirkuit;
        }
    }

    // Method untuk menampilkan daftar sirkuit menggunakan View
    public function tampilkanSirkuit(): string
    {
        return $this->viewSirkuit->tampilSirkuit($this->listSirkuit);
    }

    // Method untuk menampilkan form
    public function tampilkanFormSirkuit($id = null): string
    {
        $data = null;
        if($id !== null){
            $data = $this->tabelSirkuit->getSirkuitById($id);
        }
        return $this->viewSirkuit->tampilFormSirkuit($data);
    }

    // implementasikan metode

    public function tambahSirkuit($nama, $lokasi, $panjang, $kapasitas, $tahunDibangun): void 
    {
        $this->tabelSirkuit->addSirkuit($nama, $lokasi, $panjang, $kapasitas, $tahunDibangun);
        // Refresh list setelah data baru ditambahkan
        $this->initListSirkuit();
        // Redirect kembali ke halaman utama
        header("Location: index.php?table=sirkuit");
    }

    // Method untuk memproses perubahan data sirkuit
    public function ubahSirkuit($id, $nama, $lokasi, $panjang, $kapasitas, $tahunDibangun): void 
    {
        $this->tabelSirkuit->updateSirkuit($id, $nama, $lokasi, $panjang, $kapasitas, $tahunDibangun);
        // Refresh list setelah data diubah
        $this->initListSirkuit();
        // Redirect kembali ke halaman utama
        header("Location: index.php?table=sirkuit");
    }

    // Method untuk memproses penghapusan sirkuit
    public function hapusSirkuit($id): void 
    {
        $this->tabelSirkuit->deleteSirkuit($id);
        // Refresh list setelah data dihapus
        $this->initListSirkuit();
        // Redirect kembali ke halaman utama
        header("Location: index.php?table=sirkuit");
    }
}

?>

