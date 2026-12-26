<?php
    for($counter = 1; $counter <= 100; $counter++){
        if($counter % 2 == 1){ // genap
            continue;
        }
        echo "Counter: $counter" . PHP_EOL;
    }

    for($counter = 1; $counter <= 100; $counter++){
        if($counter % 2 == 0){ // ganjil 
            continue;
        }
        echo "Counter: $counter" . PHP_EOL;
    }
?>