<!-- Write a PHP program using while loop to find the sum of first 10 natural numbers. -->
<?php
$sum = 0;
$number = 1;
while ($number <= 10) {
    $sum += $number;
    $number++;
}
echo "The sum of the first 10 natural numbers is: " . $sum . "<br>";
?>