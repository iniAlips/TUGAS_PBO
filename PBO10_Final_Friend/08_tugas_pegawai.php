<?php
class Pegawai {
    private $nip;
    private $nama;
    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }
    final public function getNip() { return $this->nip; }
    public function getNama() { return $this->nama; }
    public function setNama($nama) { $this->nama = $nama; }
    public function getJenis() { return "Umum"; }
    public function hitungGaji() { return 0; }
}
class PegawaiTetap extends Pegawai {
    public function getJenis() { return "Tetap"; }
    public function hitungGaji() { return 6000000; }
}
class PegawaiKontrak extends Pegawai {
    public function getJenis() { return "Kontrak"; }
    public function hitungGaji() { return 4000000; }
}
final class LaporanPegawai {
    public function tampilkan(Pegawai $p) {
        echo "NIP : " . $p->getNip() . "<br>";
        echo "Nama : " . $p->getNama() . "<br>";
        echo "Jenis : " . $p->getJenis() . "<br>";
        echo "Gaji : Rp " . number_format($p->hitungGaji(), 0, ',', '.');
        echo "<hr>";
    }
}
$data = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];
$laporan = new LaporanPegawai();
foreach ($data as $p) {
    $laporan->tampilkan($p);
}
