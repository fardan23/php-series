<?php
    $sayHello = function(string $name){
        echo "Hello $name" . PHP_EOL;
    };

    $sayHello("Fardan");
    $sayHello("Godun");

    function sayGoodBye(string $name, $filter){
        $finalName = $filter($name);
        echo "Good bye $finalName" . PHP_EOL;
    }

    sayGoodBye("Fardan", function(string $name): string{
        return strtoupper($name);
    });

    $filterFunction = function(string $name): string{
        return strtoupper($name);
    };

    sayGoodBye("Godun", $filterFunction);

    $firstName = "Muhamad";
    $lastName = "Fardan";

    $sayHelloFardan = function() use($firstName, $lastName){
        echo "Hello $firstName $lastName" . PHP_EOL;
    };

    $sayHelloFardan();

    $firstName = "Adan"; // tidak berubah
    $lastName = "Adun"; // tidak berubah
    $sayHelloFardan();
?>