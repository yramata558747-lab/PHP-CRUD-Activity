<?php
function validateNumber($value) {
    if (!is_numeric($value) || $value < 0) {
        die("Error: Negative values are not allowed.");
    }
    return $value;
}

function computeTotal($price, $qty) {
    return $price * $qty;
}

function redirectPage($page) {
    header("Location: $page");
    exit();
}
?>