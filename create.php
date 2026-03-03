<?php
require 'db.php';
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = $_POST['item'];
    $price = validateNumber($_POST['price']);
    $qty = validateNumber($_POST['qty']);
    $total = computeTotal($price, $qty);

    $sql = "INSERT INTO transactions (item, price, qty, total) VALUES (:item, :price, :qty, :total)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':item' => $item, ':price' => $price, ':qty' => $qty, ':total' => $total]);

    redirectPage("read.php");
}
?>