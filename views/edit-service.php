<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM services WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $icon = mysqli_real_escape_string($conn,$_POST['icon']);

    mysqli_query($conn,"
        UPDATE services
        SET
        title='$title',
        description='$description',
        icon='$icon'
        WHERE id='$id'
    ");

    header("Location: service-management.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Edit Service</title>

<link rel="stylesheet"
href="http://localhost/AI-Solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="form-container">

<div class="form-card">

<h2>

<i class="fa-solid fa-pen-to-square"></i>

Edit Service

</h2>

<form method="POST">

<label>Service Title</label>

<input
type="text"
name="title"
value="<?php echo htmlspecialchars($row['title']); ?>"
required>

<label>Description</label>

<textarea
name="description"
rows="6"
required><?php echo htmlspecialchars($row['description']); ?></textarea>

<label>Font Awesome Icon</label>

<input
type="text"
name="icon"
value="<?php echo htmlspecialchars($row['icon']); ?>"
required>

<small>

Examples:
fa-comments,
fa-cloud,
fa-brain,
fa-gears,
fa-chart-line

</small>

<br><br>

<button
type="submit"
name="update"
class="save-btn">

<i class="fa-solid fa-floppy-disk"></i>

Update Service

</button>

<a
href="service-management.php"
class="cancel-btn">

Cancel

</a>

</form>

</div>

</div>

</body>
</html>