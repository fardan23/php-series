<?php
    $data = [
        "action" => "Create"
    ];

    if (isset($data["action"])){
        $action = $data["action"];
    } else {
        $action = "Nothing";
    }

    echo $action . PHP_EOL; // Create

    $data = [
        "action" => null
    ];

    if (isset($data["action"])){
        $action = $data["action"];
    } else {
        $action = "Nothing";
    }

    echo $action . PHP_EOL; // nothing

    $data = [];

    if (isset($data["action"])){
        $action = $data["action"];
    } else {
        $action = "Nothing";
    }

    echo $action . PHP_EOL; // Nothing

    $data = [];
    $action = $data["action"] ?? "Nothing";
    echo $action . PHP_EOL; // Nothing

    $data = [
        "action" => "Create"
    ];
    $action = $data["action"] ?? "Nothing";
    echo $action . PHP_EOL; // Create
?>