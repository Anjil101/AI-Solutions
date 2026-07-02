<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

if(isset($_POST['save'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];

    // Image Upload
    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp,"../public/images/".$image);

    $sql = "INSERT INTO events(title,description,event_date,location,image)
            VALUES('$title','$description','$event_date','$location','$image')";

    mysqli_query($conn,$sql);

    header("Location: event-management.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Add Event</title>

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
<i class="fa-solid fa-gauge"></i>
Dashboard
</a>
</li>

<li>
<a href="service-management.php">
<i class="fa-solid fa-robot"></i>
Service Management
</a>
</li>

<li class="active">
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

<li>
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

<h1>Add New Event</h1>

<a href="event-management.php" class="export-btn">

<i class="fa-solid fa-arrow-left"></i>

Back

</a>

</div>

<div class="form-container">

<form method="POST" enctype="multipart/form-data">

<label>Event Title</label>

<input
type="text"
name="title"
required>

<label>Description</label>

<textarea
name="description"
rows="5"
required></textarea>

<label>Event Date</label>

<input
type="date"
name="event_date"
required>

<label>Location</label>

<input
type="text"
name="location"
required>

<label>Event Image</label>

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

<i class="fa-solid fa-floppy-disk"></i>

Save Event

</button>

</form>

</div>

</main>

</div>

</body>

</html>