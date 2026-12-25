<?php
    // single quote
    echo 'Name: ';
    echo 'Muhamad Fardan';

    // double quote
    echo "\n";
    echo "Name: ";
    echo "Muhamad\t Fardan\n";

    // multiline string
    echo <<<ADAN
    Bismillah semangat belajar PHP
    sekarang lagi belajar tipe data string
    ini adalah cara ke-3 membuat string
    bisa menggunakan heredoc
    
    ADAN;

    echo <<<'ADAN'
    Bismillah semangat belajar PHP
    sekarang lagi belajar tipe data string
    ini adalah cara ke-3 membuat string
    bisa menggunakan nowdoc
    ADAN;
?>