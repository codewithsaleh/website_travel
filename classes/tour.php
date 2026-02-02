<?php

class Tour {
    // Properti (Data yang dimiliki setiap paket wisata)
    public $name;
    public $price;
    public $description;
    public $image;

    // Constructor: Fungsi yang otomatis jalan saat objek dibuat
    public function __construct($name, $price, $description, $image) {
        $this->name = $name;
        $this->price = $price;
        $this->description = $description;
        $this->image = $image;
    }

    // Method: Fungsi untuk memformat harga agar rapi (Rp 1.000.000)
    public function getFormattedPrice() {
        return "Rp " . number_format($this->price, 0, ',', '.');
    }
}