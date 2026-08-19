<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $price = $_POST["price"];
    $quantity = $_POST["quantity"];

    if (!is_numeric($price) || !is_numeric($quantity)) {

        echo "Please enter numbers only.";

    } elseif ($price < 0 || $quantity < 0) {

        echo "Negative numbers are not allowed.";

    } else {

        $total = $price * $quantity;

        if ($total < 1000) {
            $discount = 10;
        } else {
            $discount = 15;
        }

        $discountValue = $total * $discount / 100;

        $afterDiscount = $total - $discountValue;

        echo "Total before discount = " . $total . " EGP<br>";
        echo "Discount = " . $discount . "%<br>";
        echo "Total after discount = " . $afterDiscount . " EGP";
    }
}

?>

<form method="POST">

    <label>Product Price:</label>
    <input type="text" name="price">

    <br><br>

    <label>Quantity:</label>
    <input type="text" name="quantity">

    <br><br>

    <input type="submit" value="Calculate">

</form>