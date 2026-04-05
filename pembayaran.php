<?php
# Penggunaan Abstrak Class
abstract class Pembayaran {
    protected $jumlah;
    protected $diskon = 0.10; // 10%
    protected $pajak = 0.11;   // 11%

    // Constructor yang benar
    public function __construct($jumlah) {
        $this->jumlah = $jumlah;
    }

    // Method wajib diimplementasikan
    abstract public function prosesPembayaran();

    // Method umum validasi
    public function validasi() {
        return $this->jumlah > 0;
    }

    // Method hitung total setelah diskon dan pajak
    protected function hitungTotal() {
        $setelahDiskon = $this->jumlah - ($this->jumlah * $this->diskon);
        $total = $setelahDiskon + ($setelahDiskon * $this->pajak);
        return round($total, 2); // Pembulatan 2 angka di belakang koma
    }
}
?>