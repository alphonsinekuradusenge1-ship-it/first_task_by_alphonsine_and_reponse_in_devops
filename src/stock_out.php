<?php include 'config.php';

if(isset($_POST['submit'])){
    $id = $_POST['product_id'];
    $qty = $_POST['qty'];

    $conn->query("UPDATE products SET quantity = quantity - $qty WHERE id=$id");

    $conn->query("INSERT INTO stock(product_id, type, quantity)
        VALUES($id, 'OUT', $qty)");

    header("Location: index.php");
}
?>

<form method="POST">
<select name="product_id">
<?php
$res = $conn->query("SELECT * FROM products");
while($row = $res->fetch_assoc()){
    echo "<option value='{$row['id']}'>{$row['name']}</option>";
}
?>
</select>

<input type="number" name="qty" required>
<button name="submit">Remove Stock</button>
</form>