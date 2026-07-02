<?php

session_start();
include("../db.php");

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin
            WHERE username='$username'
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['admin'] = $username;

        header("Location: dashboard.php");
        exit();

    }else{

        $error = "Invalid Username or Password";

    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>AI Solutions Login</title>

<style>

body{
margin:0;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
font-family:Arial;

background:
linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)),
url('../public/images/ai-login.jpg');

background-size:cover;
background-position:center;
background-repeat:no-repeat;
}

.login-box{
background:rgba(255,255,255,0.95);
padding:40px;
border-radius:20px;
width:420px;
box-shadow:0 10px 30px rgba(0,0,0,.3);
}

h2{
text-align:center;
margin-bottom:20px;
color:#111827;
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:10px;
}
.password-container{
position:relative;
}

.password-container input{
width:100%;
padding:12px;
padding-right:50px;
box-sizing:border-box;
}

#togglePassword{

position:absolute;

top:50%;

right:15px;

transform:translateY(-50%);

cursor:pointer;

font-size:20px;

user-select:none;

}

button{
width:100%;
padding:12px;
background:#2563eb;
color:white;
border:none;
border-radius:10px;
cursor:pointer;
font-size:16px;
}

button:hover{
background:#1d4ed8;
}

.error{
color:red;
text-align:center;
margin-bottom:10px;
}

</style>

</style>

</head>
<body>

<div class="login-box">

<h2>AI Solutions Admin Login</h2>

<?php
if(isset($error)){
    echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<input type="text"
name="username"
placeholder="Username"
required>

<div class="password-container">

<input
type="password"
id="password"
name="password"
placeholder="Password"
required>

<span id="togglePassword">
👁️
</span>

</div>

<button type="submit" name="login">
Login
</button>

</form>

</div>
<script>

const password =
document.getElementById("password");

const toggle =
document.getElementById("togglePassword");

toggle.addEventListener("click",function(){

if(password.type==="password"){

password.type="text";
toggle.innerHTML="🙈";

}else{

password.type="password";
toggle.innerHTML="👁️";

}

});

</script>

</body>
</html>