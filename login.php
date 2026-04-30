<?php
session_start();
$conn = new mysqli("localhost", "fashionuser", "password123", "fashion_db");

if($_POST){
  $user=$_POST['username'];
  $pass=$_POST['password'];

  $res=$conn->query("SELECT * FROM users WHERE username='$user'");
  $row=$res->fetch_assoc();

  if(password_verify($pass,$row['password'])){
    $_SESSION['user']=$user;
    echo "Login successful";
  } else {
    echo "Wrong password";
  }
}
?>

<h2>Login</h2>
<form method="POST">
Username: <input name="username"><br><br>
Password: <input type="password" name="password"><br><br>
<button>Login</button>
</form>
