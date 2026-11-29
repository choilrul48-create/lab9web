<?php
// 1. Function konversi suhu Celcius ke Fahrenheit
function konversiCelciusKeFahrenheit(float $c): float
{
    return ($c * 9 / 5) + 32;
}

// 2. Function menentukan predikat berdasarkan rentang nilai
function tentukanStatusNilai(float $nilai): string
{
    if ($nilai >= 85) {
        return "A (Sangat Baik)";
    } elseif ($nilai >= 75) {
        return "B (Baik)";
    } elseif ($nilai >= 60) {
        return "C (Cukup)";
    } elseif ($nilai >= 50) {
        return "D (Kurang)";
    } else {
        return "E (Tidak Lulus)";
    }
}

// 3. Function menghitung total belanja
function hitungTotal(float $harga, int $jumlah): float
{
    return $harga * $jumlah;
}

// Function tambahan dari materi Point E untuk format Rupiah
function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
