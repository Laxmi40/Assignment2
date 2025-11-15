<!-- Write a program that calculates factorial of a number using do-while loop. -->
<?php
$number = 5;
$factorial = 1;
do {
    $factorial *= $number;
    $number--;
} while ($number > 0);
echo "The factorial is: " . $factorial . "<br>";
?>