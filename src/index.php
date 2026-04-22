<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Stock Management System</h2>

<nav>
    <a href="stock_in.php">Stock In</a>
    <a href="stock_out.php">Stock Out</a>
    <a href="report.php">Reports</a>
</nav>

<div class="container">

<h3>Products</h3>

<div class="table-wrapper">
<table>
<tr><th>Name</th><th>Quantity</th></tr>

<?php
$result = $conn->query("SELECT * FROM products");
while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['quantity']}</td>
          </tr>";
}
?>
</table>
</div>

</div>
</body>
</html>