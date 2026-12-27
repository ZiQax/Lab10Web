<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo htmlspecialchars("$this->nim | $this->nama | $this->programStudi") . "<br>";
    }

    public function ubahProgramStudi($baru)
    {
        $this->programStudi = $baru;
    }
}

$a = new Mahasiswa("001", "Mahasiswa A", "Teknik Informatika");
$b = new Mahasiswa("002", "Mahasiswa B", "Sistem Informasi");
$c = new Mahasiswa("003", "Mahasiswa C", "Teknik Industri");
echo "<h3>Data awal</h3>";
foreach ([$a, $b, $c] as $m) $m->tampilkanData();
$b->ubahProgramStudi("Teknik Informatika");
echo "<h3>Setelah program studi objek B diubah</h3>";
foreach ([$a, $b, $c] as $m) $m->tampilkanData();
