<?php
    $first = [
        "first_name" => "Muhamad"
    ];

    $last = [
        "first_name" => "Adan",
        "last_name" => "Fardan"
    ];

    $full = $first + $last; // array pertama diutamakan jika ada key yang sama
    var_dump($full);

    $a = [
        "first_name" => "Muhamad",
        "last_name" => "Fardan"
    ];

    $b = [
        "last_name" => "Fardan",
        "first_name" => "Muhamad"
    ];

    var_dump($a == $b); // true, karena key dan value sama
    var_dump($a === $b); // false, karena urutan key berbeda
?>