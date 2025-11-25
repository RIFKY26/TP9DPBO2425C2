<?php

include_once ("models/DB.php");
include_once ("KontrakModelSirkuit.php");

class TabelSirkuit extends DB implements KontrakModelSirkuit {

    // Konstruktor untuk inisialisasi database
    public function __construct($host, $db_name, $username, $password) {
        parent::__construct($host, $db_name, $username, $password);
    }

    // Method untuk mendapatkan semua sirkuit
    public function getAllSirkuit(): array {
        $query = "SELECT * FROM sirkuit";
        $this->executeQuery($query);
        return $this->getAllResult();
    }

    // Method untuk mendapatkan sirkuit berdasarkan ID
    public function getSirkuitById($id): ?array {
        $this->executeQuery("SELECT * FROM sirkuit WHERE id = :id", ['id'=>$id]);
        $result = $this->getAllResult();
        return $result[0] ?? null;
    }

    // implementasikan metode CRUD di bawah ini sesuai kebutuhan

    public function addSirkuit($nama, $lokasi, $panjang, $kapasitas, $tahunDibangun): void 
    {
        $query = "INSERT INTO sirkuit (nama, lokasi, panjang, kapasitas, tahunDibangun) 
                  VALUES (:nama, :lokasi, :panjang, :kapasitas, :tahunDibangun)";
        
        $this->executeQuery($query, [
            'nama' => $nama,
            'lokasi' => $lokasi,
            'panjang' => $panjang,
            'kapasitas' => $kapasitas,
            'tahunDibangun' => $tahunDibangun
        ]);
    }

    // Method untuk mengubah data sirkuit berdasarkan ID
    public function updateSirkuit($id, $nama, $lokasi, $panjang, $kapasitas, $tahunDibangun): void 
    {
        $query = "UPDATE sirkuit 
                  SET nama=:nama, lokasi=:lokasi, panjang=:panjang, kapasitas=:kapasitas, tahunDibangun=:tahunDibangun 
                  WHERE id=:id";
        
        $this->executeQuery($query, [
            'id' => $id,
            'nama' => $nama,
            'lokasi' => $lokasi,
            'panjang' => $panjang,
            'kapasitas' => $kapasitas,
            'tahunDibangun' => $tahunDibangun
        ]);
    }

    // Method untuk menghapus sirkuit berdasarkan ID
    public function deleteSirkuit($id): void 
    {
        $query = "DELETE FROM sirkuit WHERE id=:id";
        $this->executeQuery($query, ['id' => $id]);
    }
}
?>

