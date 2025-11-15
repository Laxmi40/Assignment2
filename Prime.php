<!-- Write a PHP program to print prime numbers between 1 and 50. -->
<?php
for ($number = 2; $number <= 50; $number++) {
    $isPrime = true;
    for ($i = 2; $i <= sqrt($number); $i++) {
        if ($number % $i == 0) {
            $isPrime = false;
            break;
        }
    }
    if ($isPrime) {
        echo $number . "<br>";
    }
}
?>