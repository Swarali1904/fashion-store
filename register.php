<?php
$conn = new mysqli("localhost", "fashionuser", "password123", "fashion_db");

if($_POST){
  $user=$_POST['username'];
  $pass=password_hash($_POST['password'], PASSWORD_DEFAULT);

  $conn->query("INSERT INTO users(username,password) VALUES('$user','$pass')");
  echo "Registered!";
}
?>

<h2>Register</h2>
<form method="POST">
Username: <input name="username"><br><br>
Password: <input type="password" name="password"><br><br>
<button>Register</button>
</form>
