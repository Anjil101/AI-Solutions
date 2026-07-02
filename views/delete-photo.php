<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

if(isset($_GET['id'])){

    $id = $_GET['id'];

    // Get image name
    $result = mysqli_query($conn,"SELECT * FROM gallery WHERE id='$id'");
    $row = mysqli_fetch_assoc($result);

    // Delete image from folder
    if(file_exists("../public/images/".$row['image'])){
        unlink("../public/images/".$row['image']);
    }

    // Delete database record
    mysqli_query($conn,"DELETE FROM gallery WHERE id='$id'");

}

header("Location: gallery-management.php");
exit();
?>