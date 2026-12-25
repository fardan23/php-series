<?php
    $name = "Muhamad Fardan";
    $name = null;
    $age = null;

    echo "Name: ";
    echo $name;
    echo "\n";
    
    echo "Age: ";
    echo $age;
    echo "\n";

    echo "Is Name Null? ";
    var_dump(is_null($name));
    echo "\n";

    $name = "Muhamad Fardan";

    echo "Is Name Null? ";
    var_dump(is_null($name));
    echo "\n";

    $contoh = "Muhamad";
    unset($contoh); // menghapus variable

    $contoh = "Fardan"; // menambah kembali
    var_dump(isset($contoh)); // mengecek variable ada/tidak
?>