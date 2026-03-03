<?php
require 'db.php';
require 'functions.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item = $_POST['item'];
    $price = validateNumber($_POST['price']);
    $qty = validateNumber($_POST['qty']);

    $total = computeTotal($price, $qty);

    $sql = "UPDATE transactions
            SET item = :item,
                price = :price,
                qty = :qty,
                total = :total
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':item' => $item,
        ':price' => $price,
        ':qty' => $qty,
        ':total' => $total,
        ':id' => $id
    ]);

    redirectPage("read.php");
}
?>

<h2>Edit Transaction</h2>

<form method="POST">
    Item: <input type="text" name="item" value="<?= $data['item'] ?>" required><br><br>
    Price: <input type="number" step="0.01" name="price" value="<?= $data['price'] ?>" required><br><br>
    Quantity: <input type="number" name="qty" value="<?= $data['qty'] ?>" required><br><br>
    <button type="submit">Update</button>
</form>