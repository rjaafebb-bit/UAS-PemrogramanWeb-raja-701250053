
<?php

// CLASS KASIR
class Kasir {

    // PROPERTY (ENCAPSULATION)
    private $namaBarang;
    private $harga;
    private $jumlah;

    // CONSTRUCTOR
    public function __construct($namaBarang, $harga, $jumlah) {
        $this->namaBarang = $namaBarang;
        $this->harga = $harga;
        $this->jumlah = $jumlah;
    }

    // METHOD UNTUK MENGHITUNG SUBTOTAL
    public function hitungSubtotal() {
        return $this->harga * $this->jumlah;
    }

    // METHOD UNTUK MENGHITUNG DISKON
    public function hitungDiskon() {

        $subtotal = $this->hitungSubtotal();

        if ($subtotal >= 100000) {
            return $subtotal * 0.10;
        } else {
            return 0;
        }
    }

    // METHOD UNTUK MENGHITUNG TOTAL BAYAR
    public function hitungTotal() {

        $subtotal = $this->hitungSubtotal();
        $diskon = $this->hitungDiskon();

        return $subtotal - $diskon;
    }

    // METHOD GETTER NAMA BARANG
    public function getNamaBarang() {
        return $this->namaBarang;
    }

    // METHOD GETTER HARGA
    public function getHarga() {
        return $this->harga;
    }

    // METHOD GETTER JUMLAH
    public function getJumlah() {
        return $this->jumlah;
    }

}
