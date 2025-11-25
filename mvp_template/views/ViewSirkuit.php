<?php

include_once ("KontrakViewSirkuit.php");
include_once ("models/Sirkuit.php");

class ViewSirkuit implements KontrakViewSirkuit{

    public function __construct(){
        // Konstruktor kosong
    }

    // Method untuk menampilkan daftar sirkuit
    public function tampilSirkuit($listSirkuit): string {
        // Build table rows
        $tbody = '';
        $no = 1;
        foreach($listSirkuit as $sirkuit){
            $tbody .= '<tr>';
            $tbody .= '<td class="col-id">'. $no .'</td>';
            $tbody .= '<td>'. htmlspecialchars($sirkuit->getNama()) .'</td>';
            $tbody .= '<td>'. htmlspecialchars($sirkuit->getLokasi()) .'</td>';
            $tbody .= '<td>'. htmlspecialchars($sirkuit->getPanjang()) .' km</td>';
            $tbody .= '<td>'. htmlspecialchars($sirkuit->getKapasitas()) .'</td>';
            $tbody .= '<td>'. htmlspecialchars($sirkuit->getTahunDibangun()) .'</td>';
            $tbody .= '<td class="col-actions">
                    <a href="index.php?table=sirkuit&screen=edit&id='. $sirkuit->getId() .'" class="btn btn-edit">Edit</a>
                    <button data-id="'. $sirkuit->getId() .'" class="btn btn-delete">Hapus</button>
                  </td>';
            $tbody .= '</tr>';
            $no++;
        }

        // Load the page template and inject rows + total count
        $templatePath = __DIR__ . '/../template/skin_sirkuit.html';
        $template = '';
        if (file_exists($templatePath)) {
            $template = file_get_contents($templatePath);
            $template = str_replace('<!-- PHP will inject rows here -->', $tbody, $template);
            $total = count($listSirkuit);
            $template = str_replace('Total:', 'Total: ' . $total, $template);
            return $template;
        }

        // Fallback: just return the rows if template is missing
        return $tbody;
    }

    // Method untuk menampilkan form tambah/ubah sirkuit
    public function tampilFormSirkuit($data = null): string {
        $template = file_get_contents(__DIR__ . '/../template/form_sirkuit.html');
        if ($data) {
            $template = str_replace('value="add" id="sirkuit-action"', 'value="edit" id="sirkuit-action"', $template);
            $template = str_replace('value="" id="sirkuit-id"', 'value="' . htmlspecialchars($data['id']) . '" id="sirkuit-id"', $template);
            $template = str_replace('id="nama" name="nama" type="text" placeholder="Nama sirkuit"', 'id="nama" name="nama" type="text" placeholder="Nama sirkuit" value="' . htmlspecialchars($data['nama']) . '"', $template);
            $template = str_replace('id="lokasi" name="lokasi" type="text" placeholder="Lokasi sirkuit"', 'id="lokasi" name="lokasi" type="text" placeholder="Lokasi sirkuit" value="' . htmlspecialchars($data['lokasi']) . '"', $template);
            $template = str_replace('id="panjang" name="panjang" type="number" min="0" step="0.01" placeholder="0.00"', 'id="panjang" name="panjang" type="number" min="0" step="0.01" placeholder="0.00" value="' . htmlspecialchars($data['panjang']) . '"', $template);
            $template = str_replace('id="kapasitas" name="kapasitas" type="number" min="0" step="1" placeholder="0"', 'id="kapasitas" name="kapasitas" type="number" min="0" step="1" placeholder="0" value="' . htmlspecialchars($data['kapasitas']) . '"', $template);
            $template = str_replace('id="tahunDibangun" name="tahunDibangun" type="number" min="1900" step="1" placeholder="1900"', 'id="tahunDibangun" name="tahunDibangun" type="number" min="1900" step="1" placeholder="1900" value="' . htmlspecialchars($data['tahunDibangun']) . '"', $template);
        }
        return $template;
    }
}

?>

