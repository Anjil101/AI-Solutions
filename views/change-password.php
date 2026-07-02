<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

$message = "";

if(isset($_POST['change'])){

    $username = $_SESSION['admin'];

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $result = mysqli_query($conn,"SELECT * FROM admin WHERE username='$username'");

    $row = mysqli_fetch_assoc($result);

    if($row['password'] != $current){

        $message = "<div class='error-msg'>Current password is incorrect.</div>";

    }elseif($new != $confirm){

        $message = "<div class='error-msg'>New passwords do not match.</div>";

    }else{

        mysqli_query($conn,"UPDATE admin SET password='$new' WHERE username='$username'");

        $message = "<div class='success-msg'>Password changed successfully.</div>";

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Change Password</title>

<link rel="stylesheet"
href="http://localhost/AI-Solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="dashboard">

<!-- Sidebar -->

<aside class="sidebar">

<div class="logo">

<i class="fa-solid fa-robot"></i>

<h2>AI Solutions</h2>

</div>

<ul>

<li>
<a href="dashboard.php">
<i class="fa-solid fa-gauge-high"></i>
Dashboard
</a>
</li>

<li>
<a href="service-management.php">
<i class="fa-solid fa-robot"></i>
Service Management
</a>
</li>

<li>
<a href="event-management.php">
<i class="fa-solid fa-calendar-days"></i>
Event Management
</a>
</li>

<li>
<a href="gallery-management.php">
<i class="fa-solid fa-images"></i>
Photo Management
</a>
</li>

<li>
<a href="contact-management.php">
<i class="fa-solid fa-envelope"></i>
Contact Management
</a>
</li>

<li class="active">
<a href="change-password.php">
<i class="fa-solid fa-key"></i>
Change Password
</a>
</li>

<li>
<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>
</li>

</ul>

</aside>

<!-- Main -->

<main class="main">

<div class="topbar">

<h1>

<i class="fa-solid fa-key"></i>

Change Password

</h1>

</div>

<div class="form-container">

<?php echo $message; ?>

<form method="POST">

<label>Current Password</label>

<input
type="password"
name="current_password"
required>

<label>New Password</label>

<input
type="password"
name="new_password"
required>

<label>Confirm Password</label>

<input
type="password"
name="confirm_password"
required>

<br><br>

<button
class="export-btn"
type="submit"
name="change">

<i class="fa-solid fa-floppy-disk"></i>

Update Password

</button>

</form>

</div>

</main>

</div>

</body>

</html>