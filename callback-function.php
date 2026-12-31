<?php
    function sayHello(string $name, callable $filter){
        $finalName = call_user_func($filter, $name);
        echo "Hello $finalName" . PHP_EOL;
    }

    sayHello("Fardan", "strtoupper");
    sayHello("Fardan", "strtolower");
    sayHello("Fardan", function (string $name): string{
        return strtoupper($name);
    });
    sayHello("Fardan", fn($name) => strtoupper($name));
?>