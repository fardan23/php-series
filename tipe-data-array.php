<?php
    // array
    $values = array(10, 9, 8, 7.5);
    var_dump($values);

    $names = ["Muhamad", "Fardan", "Adan"];
    var_dump($names);

    var_dump($names[0]);

    $names[0] = "Godun";
    var_dump($names);

    unset($names[1]);
    var_dump($names);

    $names[] = "Sahud";
    var_dump($names);

    var_dump(count($names));

    // array sebagai map
    $fardan = array(
        "id" => "fardan", // default 0 jika tidak diisi
        "name" => "Muhamad Fardan", // default 1
        "age" => 20 // default 2
    );
    var_dump($fardan);

    var_dump($fardan["id"]);
    var_dump($fardan["name"]);
    var_dump($fardan["age"]);

    $adan = [
        "id" => "adan", // default 0 jika tidak diisi
        "name" => "Adan Godun", // default 1
        "age" => 20 // default 2
    ];
    var_dump($adan);

    // array di dalam array
    $fardan = array(
        "id" => "fardan", // default 0 jika tidak diisi
        "name" => "Muhamad Fardan", // default 1
        "age" => 20, // default 2
        "address" => array(
            "city" => "Depok",
            "country" => "Indonesia"
        )
    );
    var_dump($fardan);
    
    var_dump($fardan["name"]);
    var_dump($fardan["address"]["country"]);

    $adan = [
        "id" => "adan", // default 0 jika tidak diisi
        "name" => "Adan Godun", // default 1
        "age" => 20, // default 2
        "address" => [
            "city" => "Depok",
            "country" => "Indonesia"
        ]
    ];
    var_dump($adan);
?>