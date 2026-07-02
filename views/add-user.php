<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

if(isset($_POST['save'])){

    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $check = mysqli_query($conn,"SELECT * FROM admin WHERE username='$username'");

    if(mysqli_num_rows($check)>0){

        $message = "Username already exists!";

    }else{

        mysqli_query($conn,"INSERT INTO admin(username,password)

        VALUES('$username','$password')");

        header("Location:user-management.php");

        exit();

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Add User</title>

<link rel="stylesheet"
href="http://localhost/AI-Solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="dashboard">

<main class="main">

<div class="topbar">

<h1>Add New User</h1>

<a href="user-management.php" class="export-btn">

<i class="fa-solid fa-arrow-left"></i>

Back

</a>

</div>

<div class="form-container">

<?php

if(isset($message)){

echo "<p style='color:red;font-weight:bold;'>$message</p>";

}

?>

<form method="POST">

<label>Username</label>

<input
type="text"
name="username"
placeholder="Enter Username"
required>

<label>Password</label>

<input
type="password"
id="password"
name="password"
placeholder="Enter Password"
required>

<div style="margin:15px 0;">

<input
type="checkbox"
onclick="showPassword()">

Show Password

</div>

<button
type="submit"
name="save"
class="export-btn">

<i class="fa-solid fa-user-plus"></i>

Add User

</button>

</form>

</div>

</main>

</div>

<script>

function showPassword(){

var x=document.getElementById("password");

if(x.type==="password"){

x.type="text";

}else{

x.type="password";

}

}

</script>

</body>

</html>