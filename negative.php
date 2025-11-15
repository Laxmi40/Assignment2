<!-- Write a PHP program that reads 10 numbers and stops input when a negative number is entered. -->
<?php
$numbers = [];
for ($i = 0; $i < 10; $i++) {
    $number = rand(-10, 20); // Simulating user input with random numbers
    echo "Input number: " . $number . "<br>";
    if ($number < 0) {
        echo "Negative number entered. Stopping input.<br>";
        break;
    }
    $numbers[] = $number;
}
echo "You entered the following non-negative numbers:<br>";
foreach ($numbers as $num) {
    echo $num . "<br>";
}
?>