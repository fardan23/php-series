<?php
    function sayHello($firstName, $lastName = "Anonymous"){
        echo "Hello $firstName $lastName" . PHP_EOL;
    }

    sayHello("Adan");
    sayHello("Godun");
    sayHello("Muhamad", "Fardan");

    function sum(int $first,int $last){
        $total = $first + $last;
        echo "Total $first + $last = $total" . PHP_EOL;
    }

    sum(25, 25);
    sum("40", "40");
    sum(true, false);

    function sumAll_before(array $values){
        $total = 0;
        foreach($values as $value){
            $total += $value;
        }
        echo "Total " . implode(",", $values) . " = $total" . PHP_EOL;
    }

    sumAll_before([1, 2, 3, 4, 5]);

    function sumAll(...$values){
        $total = 0;
        foreach($values as $value){
            $total += $value;
        }
        echo "Total " . implode(",", $values) . " = $total" . PHP_EOL;
    }

    $values = [1, 2, 3, 4, 5];
    
    sumAll(1, 2, 3, 4, 5);
    sumAll(...$values);
?>