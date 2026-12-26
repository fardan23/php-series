<?php
    $name = "Muhamad Fardan";

    echo "Name: " . $name . PHP_EOL;
    echo "Value: " . 100 . PHP_EOL;

    $valueString = (string)100;
    var_dump($valueString);

    $valueInt = (int)"100";
    var_dump($valueInt);

    $valueFloat = (float)"100.5";
    var_dump($valueFloat);

    $valueInt = (int)"salah";
    var_dump($valueInt); // default value 0 jika tidak bisa dikonversi ke integer

    $name = "Adan";
    echo $name[0] . PHP_EOL; // A
    echo $name[1] . PHP_EOL; // d
    echo $name[2] . PHP_EOL; // a
    echo $name[3] . PHP_EOL; // n

    echo "Hello " . $name . ", Selamat Belajar PHP" . PHP_EOL;
    echo "Hello $name, Selamat Belajar PHP" . PHP_EOL;

    $var = "var";
    echo "This is {$var}s" . PHP_EOL;
?>