<?php
// latihan/helpers.php
// Koleksi function latihan modular

function tampilkanSalam(): void {
    echo "<p class='badge badge-success'>Halo, selamat datang di modul latihan PHP!</p>";
}

function sapaPengguna(string $nama, string $waktu = "pagi"): string {
    return "Selamat " . htmlspecialchars($waktu) . ", " . htmlspecialchars($nama) . "!";
}

function hitungLuasPersegiPanjang(float $panjang, float $lebar): float {
    return $panjang * $lebar;
}

function hitungDiskon(float $totalBelanja, float $persenDiskon = 10): float {
    return $totalBelanja * ($persenDiskon / 100);
}

function konversiCelciusKeFahrenheit(float $celcius): float {
    return ($celcius * 9 / 5) + 32;
}

function tentukanStatusNilai(int $nilai): string {
    if ($nilai >= 60) {
        return "<span class='badge badge-success'>Lulus (Nilai: $nilai)</span>";
    } else {
        return "<span class='badge badge-danger'>Tidak Lulus (Nilai: $nilai)</span>";
    }
}

function hitungTotal(float $hargaBeli, int $jumlah, float $diskonPersen = 0): float {
    $subtotal = $hargaBeli * $jumlah;
    $potongan = $subtotal * ($diskonPersen / 100);
    return $subtotal - $potongan;
}
