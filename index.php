<?php

$a = 10;
$b = 2;
$c = 3;
$d = 4;
$liczba = 8;
$n1 = 15;
$n2 = 5;
$liczba_prosta = -5;
$x1 = 5; $x2 = 12; $x3 = 8;
$rok_ur = 2005; $mies_ur = 4; $dzien_ur = 20;
$rok_teraz = 2026; $mies_teraz = 4; $dzien_teraz = 20;
$znak = 'A';
$liczba3 = 121;
$liczba2 = 22;
$pkt = 85;

if ($b != 0) {
    $wynik = $a / $b;
    echo "1. Wynik: " . $wynik . "<br>";
} else {
    echo "1. Nie można obliczyć wyniku<br>";
}

if ($b != 0 && $d != 0) {
    $wynik = ($a / $b) + ($c / $d);
    echo "2. Wynik: " . $wynik . "<br>";
} else {
    echo "2. Nie można obliczyć wyniku<br>";
}

if ($b - 4 != 0) {
    $wynik = ($a + 6) / ($b - 4);
    echo "3. Wynik: " . $wynik . "<br>";
} else {
    echo "3. Nie można obliczyć wyniku<br>";
}

if ($liczba % 2 == 0) {
    echo "4. Liczba jest parzysta<br>";
} else {
    echo "4. Liczba jest nieparzysta<br>";
}

if ($n2 != 0) {
    if ($n1 % $n2 == 0) {
        echo "5. Pierwsza jest podzielna przez drugą<br>";
    } else {
        echo "5. Pierwsza nie jest podzielna przez drugą<br>";
    }
} else {
    echo "5. Nie można obliczyć wyniku<br>";
}

if ($liczba_prosta > 0) {
    echo "6. Liczba jest dodatnia<br>";
} elseif ($liczba_prosta < 0) {
    echo "6. Liczba jest ujemna<br>";
} else {
    echo "6. Liczba jest równa 0<br>";
}

if ($x1 >= $x2 && $x1 >= $x3) {
    echo "7. Największa: " . $x1 . "<br>";
} elseif ($x2 >= $x1 && $x2 >= $x3) {
    echo "7. Największa: " . $x2 . "<br>";
} else {
    echo "7. Największa: " . $x3 . "<br>";
}

echo "8. Kolejność rosnąca: ";
if ($x1 <= $x2 && $x1 <= $x3) {
    if ($x2 <= $x3) echo $x1 . ", " . $x2 . ", " . $x3;
    else echo $x1 . ", " . $x3 . ", " . $x2;
} elseif ($x2 <= $x1 && $x2 <= $x3) {
    if ($x1 <= $x3) echo $x2 . ", " . $x1 . ", " . $x3;
    else echo $x2 . ", " . $x3 . ", " . $x1;
} else {
    if ($x1 <= $x2) echo $x3 . ", " . $x1 . ", " . $x2;
    else echo $x3 . ", " . $x2 . ", " . $x1;
}
echo "<br>";

$pelnoletni = false;
if ($rok_teraz - $rok_ur > 18) {
    $pelnoletni = true;
} elseif ($rok_teraz - $rok_ur == 18) {
    if ($mies_teraz > $mies_ur) {
        $pelnoletni = true;
    } elseif ($mies_teraz == $mies_ur) {
        if ($dzien_teraz >= $dzien_ur) {
            $pelnoletni = true;
        }
    }
}
if ($pelnoletni) echo "9. Osoba jest pełnoletnia<br>";
else echo "9. Osoba nie jest pełnoletnia<br>";

if ($znak >= 'A' && $znak <= 'Z') {
    echo "10. Duża litera<br>";
} elseif ($znak >= 'a' && $znak <= 'z') {
    echo "10. Mała litera<br>";
} elseif ($znak >= '0' && $znak <= '9') {
    echo "10. Cyfra<br>";
} else {
    echo "10. Inny znak<br>";
}

$s = (string)$liczba3;
if ($s[0] == $s[2]) {
    echo "11. Liczba jest palindromem<br>";
} else {
    echo "11. Liczba nie jest palindromem<br>";
}

$c1 = (int)($liczba2 / 10);
$c2 = $liczba2 % 10;
if (($c1 % 2 == 0 && $c2 % 2 == 0) || ($c1 + $c2 == 4)) {
    echo "12. Warunek spełniony<br>";
} else {
    echo "12. Warunek niespełniony<br>";
}

if ($pkt >= 0 && $pkt <= 29) {
    echo "13. ocena niedostateczna<br>";
} elseif ($pkt >= 30 && $pkt <= 59) {
    echo "13. ocena dopuszczająca<br>";
} elseif ($pkt >= 60 && $pkt <= 74) {
    echo "13. ocena dostateczna<br>";
} elseif ($pkt >= 75 && $pkt <= 89) {
    echo "13. ocena dobra<br>";
} elseif ($pkt >= 90 && $pkt <= 99) {
    echo "13. ocena bardzo dobra<br>";
} elseif ($pkt == 100) {
    echo "13. ocena celująca<br>";
} else {
    echo "13. Błędna liczba punktów<br>";
}

?>