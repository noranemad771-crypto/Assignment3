<?php

$films = array("Fast", "Predestination", "Persuit", "Prestige");
$keyword = "avatar";

$found = false;

foreach ($films as $film) {

    if ($film == $keyword) {
        echo "Yes";
        $found = true;
        break;
    }
}

if ($found == false) {
    echo "No";
}

?>