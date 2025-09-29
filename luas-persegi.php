<?php
// Rumus luas persegi: sisi × sisi

function luasPersegi($sisi) {
    return $sisi * $sisi;
}

// Contoh penggunaan
$sisi = 5; 
echo "Sisi persegi: " . $sisi . "<br>";
echo "Luas persegi: " . luasPersegi($sisi);
?>
