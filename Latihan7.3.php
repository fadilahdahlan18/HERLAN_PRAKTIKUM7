<?php
//class manusia
class manusia{
    //menentukan property dengan protected
    protected $nama = "Ardi";
    protected $kelas = "SI 2"; // Disempurnakan: Menggunakan protected, bukan var

    //method protected
    protected function get_nama(){ // Disempurnakan: Nama method lebih deskriptif
        return "Nama : " . $this->nama;
    }

    public function tampilkan_nama(){
        return $this->get_nama(); // Memanggil method protected dari dalam class
    }

    protected function get_kelas(){ // Disempurnakan: Nama method lebih deskriptif
        return "Kelas : " . $this->kelas;
    }

    // Disempurnakan: Menambahkan method public untuk mengakses get_kelas()
    public function tampilkan_kelas(){
        return $this->get_kelas();
    }
}

//instansiasi class manusia
$manusia = new manusia();

//memanggil method public dari class manusia
echo $manusia->tampilkan_nama()."<br />";
echo $manusia->tampilkan_kelas(); // Disempurnakan: Memanggil tampilkan_kelas() yang public
?>