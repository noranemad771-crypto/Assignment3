<?php

function sumArray($numbers)
{
    $sum = 0;

    foreach ($numbers as $number) {
        $sum += $number;
    }

    return $sum;
}

$tests = array(1, 2, 3, 4, 5);

echo "Sum = " . sumArray($tests);

?>