<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

$result=mysqli_query($conn,"SELECT * FROM settings LIMIT 1");
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$website_name=$_POST['website_name'];
$tagline=$_POST['tagline'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$address=$_POST['address'];
$footer=$_POST['footer'];

$logo=$row['logo'];

if($_FILES['logo']['name']!=""){

$logo=$_FILES['logo']['name'];

move_uploaded_file(

$_FILES['logo']['tmp_name'],

"../public/images/".$logo

);

}

mysqli_query($conn,"UPDATE settings SET

website_name='$website_name',

tagline='$tagline',

email='$email',

phone='$phone',

address='$address',

footer='$footer',

logo='$logo'

WHERE id=".$row['id']);

header("Location: settings.php");

exit();

}

$result=mysqli_query($conn,"SELECT * FROM settings LIMIT 1");
$row=mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

<title>Website Settings</title>

<link rel="stylesheet"
href="http://localhost/AI-Solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="form-container">

<h2>
<i class="fa-solid fa-gear"></i>
Website Settings
</h2>

<form method="POST" enctype="multipart/form-data">

<label>Website Name</label>

<input
type="text"
name="website_name"
value="<?php echo $row['website_name'];?>">

<label>Tagline</label>

<input
type="text"
name="tagline"
value="<?php echo $row['tagline'];?>">

<label>Email</label>

<input
type="email"
name="email"
value="<?php echo $row['email'];?>">

<label>Phone</label>

<input
type="text"
name="phone"
value="<?php echo $row['phone'];?>">

<label>Address</label>

<textarea
name="address"
rows="3"><?php echo $row['address'];?></textarea>

<label>Footer Text</label>

<textarea
name="footer"
rows="3"><?php echo $row['footer'];?></textarea>

<label>Current Logo</label>

<br>

<img
src="../public/images/<?php echo $row['logo'];?>"
width="120"
style="margin:15px 0;border-radius:10px;">

<label>Change Logo</label>

<input
type="file"
name="logo">

<br><br>

<button
class="export-btn"
name="update">

<i class="fa-solid fa-floppy-disk"></i>

Save Settings

</button>

<a
href="dashboard.php"
class="delete-btn">

Cancel

</a>

</form>

</div>

</body>

</html>