<?php
    $gender = "L";
    $hi = null;

    if ($gender == "L") {
        $hi = "Hi Bro!";
    } else {
        $hi = "Hi Nona!";
    }

    echo $hi . PHP_EOL;

    $gender = "W";
    $hi = $gender == "L" ? "Hi Bro!" : "Hi Nona!"; // ternary operator
    echo $hi . PHP_EOL;
?>