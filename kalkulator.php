<?php
echo "=== Kalkulator PHP ===\n";

echo "Masukkan Penyembut: ";
$a = trim(fgets(STDIN));

echo "Masukkan Pembilang: ";
$b = trim(fgets(STDIN));

echo "Pilih operasi:\n1. Tambah (+)\n2. Kurang (-)\n3. Kali   (*)\n4. Bagi   (:)\nPilihan: ";
$op = trim(fgets(STDIN));

switch ($op) {
    case "+":
        $hasil = $a + $b;
        break;
    case "-":
        $hasil = $a - $b;
        break;
    case "*":
        $hasil = $a * $b;
        break;
    case ":":
        if ($b == 0) {
            $hasil = "Error: tidak bisa membagi dengan nol!";
        } else {
            $hasil = $a / $b;
        }
        break;
    default:
        $hasil = "Operasi tidak dikenal!";
}

echo "\nHasil: $hasil\n";
