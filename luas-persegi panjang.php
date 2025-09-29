<?php
// Rumus luas persegi panjang: panjang × lebar

function luasPersegiPanjang($panjang, $lebar) {
    return $panjang * $lebar;
}

// Contoh penggunaan
$panjang = 10;
$lebar = 5;

echo "Panjang: " . $panjang . "<br>";
echo "Lebar: " . $lebar . "<br>";
echo "Luas persegi panjang: " . luasPersegiPanjang($panjang, $lebar);
?>
