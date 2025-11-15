<!-- Write a PHP program that prints numbers from 1-20 but skips even numbers. -->
<?php
for ($number = 1; $number <= 20; $number++) {
    if ($number % 2 == 0) {
        continue; // Skip even numbers
    }
    echo $number . "<br>";
}
?>