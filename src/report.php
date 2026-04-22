<?php include 'config.php'; ?>

<h2>Reports</h2>

<h3>Daily</h3>
<?php
$res = $conn->query("SELECT * FROM stock WHERE DATE(date)=CURDATE()");
while($r = $res->fetch_assoc()){
    echo "{$r['type']} - {$r['quantity']}<br>";
}
?>

<h3>Monthly</h3>
<?php
$res = $conn->query("SELECT * FROM stock WHERE MONTH(date)=MONTH(CURDATE())");
while($r = $res->fetch_assoc()){
    echo "{$r['type']} - {$r['quantity']}<br>";
}
?>

<h3>Yearly</h3>
<?php
$res = $conn->query("SELECT * FROM stock WHERE YEAR(date)=YEAR(CURDATE())");
while($r = $res->fetch_assoc()){
    echo "{$r['type']} - {$r['quantity']}<br>";
}
?>