<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM admin WHERE id='$id'");

$user = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    mysqli_query($conn,"
    UPDATE admin
    SET
    username='$username',
    password='$password'
    WHERE id='$id'
    ");

    header("Location:user-management.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Edit User</title>

<link rel="stylesheet"
href="http://localhost/AI-Solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="dashboard">

<main class="main">

<div class="topbar">

<div>

<h1>Edit User</h1>

<p>Update administrator information.</p>

</div>

<a href="user-management.php" class="export-btn">

<i class="fa-solid fa-arrow-left"></i>

Back

</a>

</div>

<div class="form-container">

<form method="POST">

<label>Username</label>

<input
type="text"
name="username"
value="<?php echo $user['username']; ?>"
required>

<label>Password</label>

<input
type="password"
id="password"
name="password"
value="<?php echo $user['password']; ?>"
required>

<div style="margin:15px 0;">

<input
type="checkbox"
onclick="showPassword()">

Show Password

</div>

<button
type="submit"
name="update"
class="export-btn">

<i class="fa-solid fa-floppy-disk"></i>

Update User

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