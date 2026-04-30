<?php
$conn = new mysqli("localhost", "fashionuser", "password123", "fashion_db");

if($_POST){
  echo "<h2>🎉 Order Placed Successfully!</h2>";
  $conn->query("DELETE FROM cart");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

<style>
body {
  font-family: 'Segoe UI';
  background: linear-gradient(135deg,#000000,#434343);
  color:white;
  text-align:center;
}

form {
  background:white;
  color:black;
  padding:20px;
  margin:50px auto;
  width:300px;
  border-radius:15px;
}

input, button {
  width:90%;
  padding:10px;
  margin:10px;
}

button {
  background:black;
  color:white;
  border:none;
}
</style>
</head>

<body>

<h1>💳 Checkout</h1>

<form method="POST">
<input name="name" placeholder="Your Name"><br>
<input name="address" placeholder="Your Address"><br>
<button>Place Order</button>
</form>

<a href="index.php">Back to Home</a>

</body>
</html>
