<?php
// CLASS INDUK
class Tabungan {
    private $saldo; 
    protected $nama;
    
    public function __construct($nama, $saldoAwal) {
        $this->nama = $nama;
        $this->saldo = max(0, $saldoAwal);
    }

    protected function ubahSaldo($jumlah) {
        $this->saldo += $jumlah;
    }
    
    public function getSaldo() {
        return $this->saldo;
    }
    
    public function getNama() {
        return $this->nama;
    }
}

// CLASS ANAK
class Siswa extends Tabungan {
    private $id_unik;

    public function __construct($id, $nama, $saldoAwal) {
        parent::__construct($nama, $saldoAwal);
        $this->id_unik = $id;
    }

    public function setor($jumlah) {
        if ($jumlah > 0) {
            $this->ubahSaldo($jumlah); // Menggunakan method protected
            return "Setor berhasil. Saldo: Rp " . number_format($this->getSaldo());
        }
        return "Setor GAGAL. Jumlah harus positif.";
    }

    public function tarik($jumlah) {
        if ($jumlah > 0 && $jumlah <= $this->getSaldo()) {
            $this->ubahSaldo(-$jumlah); // Menggunakan method protected
            return "Tarik berhasil. Saldo: Rp " . number_format($this->getSaldo());
        }
        return "Tarik GAGAL. Saldo tidak cukup atau jumlah tidak valid.";
    }
    
    public function getIdUnik() {
        return $this->id_unik;
    }
}

// FUNGSI UTAMA CLI
$siswaList = [
    1 => new Siswa(1, "Siswa 1 (Budi)", 100000),
    2 => new Siswa(2, "Siswa 2 (Citra)", 150000),
    3 => new Siswa(3, "Siswa 3 (Ahmad)", 20000)
];

while (true) {
    echo "\n=== Menu Tabungan Sekolah ===\n1. Saldo\n2. Setor\n3. Tarik\n4. Keluar\nPilih menu: ";
    $pilih = trim(fgets(STDIN));
    
    if ($pilih == 4) {
        echo "Terima kasih!\n";
        break;
    }
    
    if ($pilih == 1) {
        echo "\n--- Laporan Saldo Siswa ---\n";
        foreach ($siswaList as $siswa) {
            echo "{$siswa->getIdUnik()}. {$siswa->getNama()}: Rp " . number_format($siswa->getSaldo()) . "\n";
        }
        continue;
    }
    
    if ($pilih == 2 || $pilih == 3) {
        echo "\nPilih siswa (1/2/3): ";
        $id = (int)trim(fgets(STDIN));
        
        if (!isset($siswaList[$id])) {
            echo "ID Siswa tidak valid!\n";
            continue;
        }
        
        $siswaAktif = $siswaList[$id];
        $aksi = ($pilih == 2 ? "setor" : "tarik");
        
        echo "Jumlah $aksi: ";
        $jumlah = (int)trim(fgets(STDIN));
        
        echo $siswaAktif->getNama() . ": ";
        if ($pilih == 2) {
            echo $siswaAktif->setor($jumlah) . "\n";
        } else {
            echo $siswaAktif->tarik($jumlah) . "\n";
        }
        
    } else {
        echo "Menu tidak valid!\n";
    }
}
?>