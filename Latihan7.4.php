<?php
class komputer {
    private $jenis_processor = "Intel Core i7-4790 3.60GHz";
    protected $jenis_RAM = "DDR 4";
    public $jenis_VGA = "PCI Express";

    public function tampilkan_processor() {
        return $this->jenis_processor;
    }

    // Perbaikan Baris 15: Mengakses property, bukan method
    public function tampilkan_jenisprocessor() {
        return $this->jenis_processor; 
    }

    private function tampilkan_jenisram() {
        return $this->jenis_RAM;
    }

    protected function tampilkan_vga() {
        return $this->jenis_VGA;
    }

    public function tampilkan_vga2() {
        return $this->jenis_VGA;
    }
}

// buat kelas laptop
class laptop extends komputer {

    // Perbaikan Baris 35: Mengakses private property melalui public getter method dari parent
    public function display_processor() {
        return $this->tampilkan_processor(); 
    }

    public function tampilkan_display_processor2() {
        return $this->tampilkan_jenisprocessor();
    }

    public function display_ram() {
        return $this->jenis_RAM; // OK: Protected property
    }

    // Perbaikan Baris 48: Tidak bisa memanggil private method dari parent.
    public function display_ram2() {
        // Contoh akses yang benar, atau kembalikan nilai default/error message
        return $this->jenis_RAM; 
    }

    public function display_vga() {
        return $this->tampilkan_vga2();
    }

    // Perbaikan Baris 56: Mengakses private property melalui public getter method dari parent
    private function display_processorkomputer() {
        return $this->tampilkan_processor(); 
    }
    
    // Helper method untuk memanggil method private di baris 56
    public function run_display_processorkomputer() {
        return $this->display_processorkomputer();
    }
}

// buat objek dari class laptop (instansiasi)
$komputer = new komputer();
$laptop = new laptop();

// jalankan method dari class komputer
echo "Line 61 : ".$komputer->tampilkan_processor()."<br />";
echo "Line 62 : ".$laptop->display_processor()."<br />";
echo "Line 63 : ".$laptop->tampilkan_display_processor2()."<br />";
echo "Line 64 : ".$laptop->tampilkan_jenisprocessor()."<br />";
echo "Line 65 : ".$laptop->display_ram()."<br />";
echo "Line 66 : ".$laptop->display_vga()."<br />";
// Menggunakan helper method untuk memanggil method private/protected dari dalam class
echo "Line 67 : ".$laptop->run_display_processorkomputer()."<br />"; 
?>