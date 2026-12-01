<?php

$numeri = [3, 8, 5, 10, 7, 4, 12];

$somma = 0;

$quantiPari = 0;

foreach ($numeri as $numero) {

    if ($numero % 2 === 0) {

        $somma = $somma + $numero;

        $quantiPari = $quantiPari + 1;

    }

}

if ($quantiPari > 0) {

    $media = $somma / $quantiPari;

    echo "La media dei numeri pari è: " . $media . PHP_EOL;

} else {

    echo "Non ci sono numeri pari nell'array" . PHP_EOL;
    
}