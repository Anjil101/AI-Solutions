<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

if(isset($_GET['id'])){

    $id = $_GET['id'];

    // Prevent deleting the currently logged-in admin
    $result = mysqli_query($conn,"SELECT username FROM admin WHERE id='$id'");
    $user = mysqli_fetch_assoc($result);

    if($user['username'] == $_SESSION['admin']){

        echo "<script>
        alert('You cannot delete the currently logged-in account.');
        window.location='user-management.php';
        </script>";

        exit();

    }

    mysqli_query($conn,"DELETE FROM admin WHERE id='$id'");

}

header("Location:user-management.php");

exit();

?>