<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

if(isset($_POST['save'])){

$title = mysqli_real_escape_string($conn,$_POST['title']);
$description = mysqli_real_escape_string($conn,$_POST['description']);
$icon = mysqli_real_escape_string($conn,$_POST['icon']);

$sql = "INSERT INTO services(title,description,icon)
VALUES('$title','$description','$icon')";

if(mysqli_query($conn,$sql)){
    header("Location: service-management.php");
    exit();
}else{
    $error="Failed to add service.";
}

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Add Service</title>

<link rel="stylesheet"
href="http://localhost/AI-Solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="form-container">

<div class="form-card">

<h2>

<i class="fa-solid fa-plus"></i>

Add New Service

</h2>

<?php
if(isset($error)){
echo "<p style='color:red'>$error</p>";
}
?>

<form method="POST">

<label>Service Title</label>

<input
type="text"
name="title"
required>

<label>Description</label>

<textarea
name="description"
rows="5"
required></textarea>

<label>Font Awesome Icon</label>

<select name="icon">

<option value="fa-comments">AI Chatbot</option>

<option value="fa-cloud">Cloud AI</option>

<option value="fa-brain">Machine Learning</option>

<option value="fa-shield-halved">Cyber Security</option>

<option value="fa-gears">Automation</option>

<option value="fa-chart-line">Analytics</option>

<option value="fa-microchip">Microchip</option>

<option value="fa-robot">Robot</option>

</select>

<div class="form-buttons">

<button
type="submit"
name="save"
class="save-btn">

Save Service

</button>

<a
href="service-management.php"
class="cancel-btn">

Cancel

</a>

</div>

</form>

</div>

</div>

</body>
</html>