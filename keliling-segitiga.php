<?php
// Rumus keliling segitiga: a + b + c

function kelilingSegitiga($a, $b, $c) {
    return $a + $b + $c;
}

// Contoh penggunaan
$sisi1 = 5;
$sisi2 = 6;
$sisi3 = 7;

echo "Sisi 1: " . $sisi1 . "<br>";
echo "Sisi 2: " . $sisi2 . "<br>";
echo "Sisi 3: " . $sisi3 . "<br>";
echo "Keliling segitiga: " . kelilingSegitiga($sisi1, $sisi2, $sisi3);
?>

