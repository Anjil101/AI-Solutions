<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM gallery WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $title = $_POST['title'];

    if($_FILES['image']['name']!=""){

        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp,"../public/images/".$image);

    }else{

        $image = $row['image'];

    }

    mysqli_query($conn,"UPDATE gallery SET

    title='$title',
    image='$image'

    WHERE id='$id'");

    header("Location: gallery-management.php");
    exit();

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Photo</title>

<link rel="stylesheet"
href="http://localhost/AI-Solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="form-container">

<h2>🖼 Edit Gallery Photo</h2>

<form method="POST" enctype="multipart/form-data">

<label>Photo Title</label>

<input
type="text"
name="title"
value="<?php echo $row['title']; ?>"
required>

<label>Current Photo</label>

<br>

<img
src="../public/images/<?php echo $row['image']; ?>"
width="180"
style="border-radius:10px;margin-bottom:20px;">

<br>

<label>Replace Photo (Optional)</label>

<input
type="file"
name="image"
accept="image/*">

<br><br>

<button
type="submit"
name="update"
class="export-btn">

<i class="fa-solid fa-floppy-disk"></i>

Update Photo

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