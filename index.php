<?php
$conn = new mysqli("localhost", "fashionuser", "password123", "fashion_db");
?>

<!DOCTYPE html>
<html>
<head>
<title>Fashion Store</title>

<style>
body {
  margin:0;
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(135deg,#1e1e2f,#3a3a5f);
  color:white;
}

h1 {
  text-align:center;
  padding:20px;
}

.nav {
  text-align:center;
  margin-bottom:20px;
}

.nav a {
  color:white;
  margin:10px;
  text-decoration:none;
  font-weight:bold;
}

.grid {
  display:flex;
  flex-wrap:wrap;
  justify-content:center;
}

.card {
  background:white;
  color:black;
  width:250px;
  margin:15px;
  padding:15px;
  border-radius:15px;
  box-shadow:0 10px 20px rgba(0,0,0,0.3);
  transition:0.3s;
}

.card:hover {
  transform:scale(1.05);
}

button {
  width:100%;
  padding:10px;
  background:black;
  color:white;
  border:none;
  border-radius:5px;
  cursor:pointer;
}
</style>
</head>

<body>

<h1>🛍️ Unisex Fashion Store</h1>

<div class="nav">
<a href="add.php">Add Product</a>
<a href="cart.php">View Cart</a>
</div>

<div class="grid">

<?php
$result = $conn->query("SELECT * FROM products");

while($row = $result->fetch_assoc()){
  echo "<div class='card'>";
  echo "<h3>".$row['name']."</h3>";
  echo "<p>₹".$row['price']."</p>";
  echo "<a href='cart.php?id=".$row['id']."'><button>Add to Cart</button></a>";
  echo "</div>";
}
?>

</div>

</body>
</html>
