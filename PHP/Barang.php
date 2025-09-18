<!-- Buat class Barang dengan 4 atribut -->
<?php

class Barang{
    private string $kode;
    private string $nama;
    private int $harga;
    private int $stok;
    public string $foto; 

    public function __construct(string $kode, string $nama, int $harga, int $stok, string $foto){
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
        $this->foto = $foto;
    }

    //Membuat getter dan setter setiap atribut
    public function getKode(): string{
        return $this->kode;
    }

    public function setKode(string $kode): void{
        $this->kode = $kode;
    }

    public function getNama(): string{
        return $this->nama;
    }

    public function setNama(string $nama): void{
        $this->nama = $nama;
    }

    public function getHarga(): int{
        return $this->harga;
    }

    public function setHarga(int $harga): void{
        $this->harga = $harga;
    }

    public function getStok(): int{
        return $this->stok;
    }

    public function setStok(int $stok): void{
        $this->stok = $stok;
    }

    public function getFoto(): string {
        return $this->foto;
    }
    
    public function setFoto(string $foto): void {
        $this->foto = $foto;
    }
}