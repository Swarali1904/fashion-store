<?php
$conn = new mysqli("localhost", "fashionuser", "password123", "fashion_db");

if(isset($_GET['id'])){
  $id=$_GET['id'];
  $conn->query("INSERT INTO cart(product_id,quantity) VALUES($id,1)");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart</title>

<style>
body {
  font-family: 'Segoe UI';
  background: linear-gradient(135deg,#1e1e2f,#3a3a5f);
  color:white;
  text-align:center;
}

.container {
  background:white;
  color:black;
  margin:30px auto;
  padding:20px;
  width:300px;
  border-radius:15px;
}

a {
  color:white;
  text-decoration:none;
  margin:10px;
}
</style>
</head>

<body>

<h1>🛒 Your Cart</h1>

<div class="container">

<?php
$result = $conn->query("
SELECT products.name, products.price 
FROM cart 
JOIN products ON cart.product_id = products.id
");

$total = 0;

while($row = $result->fetch_assoc()){
  echo "<p>".$row['name']." - ₹".$row['price']."</p>";
  $total += $row['price'];
}

echo "<h3>Total: ₹".$total."</h3>";
?>

</div>

<a href="checkout.php">Checkout</a> |
<a href="index.php">Back</a>

</body>
</html>
