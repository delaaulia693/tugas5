<?php
// Rumus luas permukaan kubus: 6 × sisi × sisi

function luasKubus($sisi) {
    return 6 * ($sisi * $sisi);
}

// Contoh penggunaan
$sisi = 4; 
echo "Sisi kubus: " . $sisi . "<br>";
echo "Luas permukaan kubus: " . luasKubus($sisi);
?>
