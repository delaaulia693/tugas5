<?php
// Rumus keliling lingkaran: 2 × π × r

function kelilingLingkaran($jari) {
    return 2 * M_PI * $jari; // M_PI = konstanta π di PHP
}

// Contoh penggunaan
$r = 7; 
echo "Jari-jari lingkaran: " . $r . "<br>";
echo "Keliling lingkaran: " . kelilingLingkaran($r);
?>
