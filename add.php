<?php
$conn = new mysqli("localhost", "fashionuser", "password123", "fashion_db");

if($_POST){
  $name=$_POST['name'];
  $price=$_POST['price'];
  $conn->query("INSERT INTO products(name,price) VALUES('$name','$price')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

<style>
body {
  font-family: 'Segoe UI';
  background: linear-gradient(135deg,#2c3e50,#4ca1af);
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

<h1>➕ Add Product</h1>

<form method="POST">
<input name="name" placeholder="Product Name"><br>
<input name="price" placeholder="Price"><br>
<button>Add</button>
</form>

<a href="index.php">Back</a>

</body>
</html>
