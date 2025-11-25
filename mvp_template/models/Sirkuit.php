<?php

class Sirkuit{

    private $id;
    private $nama;
    private $lokasi;
    private $panjang;
    private $kapasitas;
    private $tahunDibangun;

    public function __construct($id, $nama, $lokasi, $panjang, $kapasitas, $tahunDibangun){
        $this->id = $id;
        $this->nama = $nama;
        $this->lokasi = $lokasi;
        $this->panjang = $panjang;
        $this->kapasitas = $kapasitas;
        $this->tahunDibangun = $tahunDibangun;
    }

    public function getId(){
        return $this->id;
    }
    public function getNama(){
        return $this->nama;
    }
    public function getLokasi(){
        return $this->lokasi;
    }
    public function getPanjang(){
        return $this->panjang;
    }
    public function getKapasitas(){
        return $this->kapasitas;
    }
    public function getTahunDibangun(){
        return $this->tahunDibangun;
    }

    public function setNama($nama){
        $this->nama = $nama;
    }
    public function setLokasi($lokasi){
        $this->lokasi = $lokasi;
    }
    public function setPanjang($panjang){
        $this->panjang = $panjang;
    }
    public function setKapasitas($kapasitas){
        $this->kapasitas = $kapasitas;
    }
    public function setTahunDibangun($tahunDibangun){
        $this->tahunDibangun = $tahunDibangun;
    }
}
?>

