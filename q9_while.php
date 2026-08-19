<?php

$tests = array(1, "tariq", 1.5, true, 7, 's', false);

$i = 0;

while ($i < count($tests)) {

    if (is_bool($tests[$i])) {

        if ($tests[$i] == true) {
            echo "Yes<br>";
        } else {
            echo "No<br>";
        }

    } else {
        echo $tests[$i] . "<br>";
    }

    $i++;
}

?>