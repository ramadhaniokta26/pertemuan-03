<?php

declare(strict_types=1);

require_once __DIR__ . '/Rekening.php';
require_once __DIR__ . '/Siswa.php';

// Nama: Okta Ramadhani | NIM: 24.24.032095

echo "=== UJI CLASS REKENING ===\n";
$rek1 = new Rekening('001', 'Okta Ramadhani');
$rek2 = new Rekening('002', 'Andi');

$rek1->setor(100000);
var_dump($rek1->setor(-5));       // false (ditolak)
var_dump($rek1->tarik(200000));   // false (melebihi saldo)

$rek1->transfer($rek2, 40000);
echo "Saldo {$rek1->getPemilik()}: {$rek1->getSaldo()}\n";
echo "Saldo {$rek2->getPemilik()}: {$rek2->getSaldo()}\n";

echo "\nRiwayat Transaksi {$rek1->getPemilik()}:\n";
foreach ($rek1->getRiwayat() as $log) {
    echo "- {$log}\n";
}

echo "\n=== UJI CLASS SISWA ===\n";
$siswa = new Siswa('Okta Ramadhani', 90);
echo "Siswa: {$siswa->getNama()} | Nilai: {$siswa->getNilai()}\n";

try {
    $siswa->setNilai(150); // Ditolak karena > 100
} catch (InvalidArgumentException $e) {
    echo "Validasi ditolak: " . $e->getMessage() . "\n";
}

// ------------------------------------------------------------------
// 2 CONTOH AKSES ILEGAL YANG DITOLAK PHP (Fatal Error: Cannot access private property)
// ------------------------------------------------------------------
// Contoh 1: Mengubah properti private $saldo secara langsung dari luar class
// $rek1->saldo = 9999999;
//
// Contoh 2: Mengakses atau mengubah properti private $nilai secara langsung dari luar class
// $siswa->nilai = 150;
