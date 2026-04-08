<?php
require_once 'User.php';
require_once 'CetakLaporan.php';

class Mahasiswa extends User implements CetakLaporan {
    // Konsep: Encapsulation (Private)
    private $kumpulanNilai = [];
    private $ipk;

    public function getInfo() {
        return "Mahasiswa: [{$this->id}] {$this->nama}";
    }

    public function tambahNilai($matkul, $angka) {
        $this->kumpulanNilai[$matkul] = $angka;
    }

    public function hitungIPK() {
        if (empty($this->kumpulanNilai)) return 0;
        $total = array_sum($this->kumpulanNilai);
        // Menghitung rata-rata sederhana sebagai simulasi IPK
        $this->ipk = ($total / count($this->kumpulanNilai)) / 25; 
        return number_format($this->ipk, 2);
    }

    public function cetak() {
        $html = "<h3>Kartu Hasil Studi (KHS)</h3>";
        $html .= "<table><tr><th>Mata Kuliah</th><th>Nilai</th></tr>";
        foreach ($this->kumpulanNilai as $mk => $n) {
            $html .= "<tr><td>$mk</td><td>$n</td></tr>";
        }
        $html .= "</table>";
        $html .= "<p class='total'>IPK Akhir: " . $this->hitungIPK() . "</p>";
        return $html;
    }
}