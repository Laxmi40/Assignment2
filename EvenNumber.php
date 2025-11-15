<!-- Write a PHP program to print even numbers between 1 and 20 using do...while. -->
<?php
$number = 1;
do {
    if ($number % 2 == 0) {
        echo $number . "<br>";
    }
    $number++;
} while ($number <= 20);
?>