<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

if(isset($_POST['save'])){

    $title=$_POST['title'];

    $image=$_FILES['image']['name'];

    $tmp=$_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"../public/images/".$image);

    mysqli_query($conn,"INSERT INTO gallery(title,image)
    VALUES('$title','$image')");

    header("Location: gallery-management.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Photo</title>

<link rel="stylesheet"
href="http://localhost/AI-Solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="form-container">

<h2>📷 Add Gallery Photo</h2>

<form method="POST" enctype="multipart/form-data">

<label>Photo Title</label>

<input
type="text"
name="title"
required>

<label>Select Image</label>

<input
type="file"
name="image"
accept="image/*"
required>

<br><br>

<button
type="submit"
name="save"
class="export-btn">

<i class="fa fa-save"></i>

Save Photo

</button>

<a
href="gallery-management.php"
class="delete-btn">

Cancel

</a>

</form>

</div>

</body>

</html>