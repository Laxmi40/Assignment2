<!-- Write a PHP program to display numbers 1–20, but skip even numbers using continue. -->
<?php
for ($number = 1; $number <= 20; $number++) {
    if ($number % 2 == 0) {
        continue; // Skip even numbers
    }
    echo $number . "<br>";
}
?>