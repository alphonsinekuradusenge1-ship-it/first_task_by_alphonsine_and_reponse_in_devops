<?php include 'config.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $qty = $_POST['qty'];

    $conn->query("INSERT INTO products(name, quantity)
        VALUES('$name', $qty)
        ON DUPLICATE KEY UPDATE quantity = quantity + $qty");

    $conn->query("INSERT INTO stock(product_id, type, quantity)
        VALUES((SELECT id FROM products WHERE name='$name'), 'IN', $qty)");

    header("Location: index.php");
}
?>

<form method="POST">
<input type="text" name="name" placeholder="Product name" required>
<input type="number" name="qty" placeholder="Quantity" required>
<button name="submit">Add Stock</button>
</form>