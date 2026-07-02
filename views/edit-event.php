<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM events WHERE id='$id'");
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $title=$_POST['title'];
    $description=$_POST['description'];
    $event_date=$_POST['event_date'];
    $location=$_POST['location'];

    if($_FILES['image']['name']!=""){

        $image=$_FILES['image']['name'];
        $tmp=$_FILES['image']['tmp_name'];

        move_uploaded_file($tmp,"../public/images/".$image);

    }else{

        $image=$row['image'];

    }

    mysqli_query($conn,"UPDATE events SET

    title='$title',
    description='$description',
    event_date='$event_date',
    location='$location',
    image='$image'

    WHERE id='$id'");

    header("Location:event-management.php");
    exit();
}
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Edit Event</title>

<link rel="stylesheet"
href="http://localhost/AI-Solutions/public/css/style.css">

</head>

<body>

<div class="dashboard">

<main class="main">

<div class="topbar">

<h1>Edit Event</h1>

<a href="event-management.php" class="export-btn">

Back

</a>

</div>

<div class="form-container">

<form method="POST" enctype="multipart/form-data">

<label>Event Title</label>

<input
type="text"
name="title"
value="<?php echo $row['title'];?>"
required>

<label>Description</label>

<textarea
name="description"
rows="5"
required><?php echo $row['description'];?></textarea>

<label>Date</label>

<input
type="date"
name="event_date"
value="<?php echo $row['event_date'];?>"
required>

<label>Location</label>

<input
type="text"
name="location"
value="<?php echo $row['location'];?>"
required>

<label>Current Image</label>

<br><br>

<img
src="../public/images/<?php echo $row['image'];?>"
width="180">

<br><br>

<label>Change Image</label>

<input
type="file"
name="image">

<br><br>

<button
type="submit"
name="update"
class="export-btn">

Update Event

</button>

</form>

</div>

</main>

</div>

</body>

</html>