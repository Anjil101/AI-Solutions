<?php

include("../db.php");

if(isset($_POST['name'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $company = mysqli_real_escape_string($conn,$_POST['company']);
    $rating = mysqli_real_escape_string($conn,$_POST['rating']);
    $message = mysqli_real_escape_string($conn,$_POST['message']);

    $sql = "INSERT INTO feedback(name,company,rating,message)
            VALUES('$name','$company','$rating','$message')";

    if(mysqli_query($conn,$sql)){

        echo "<script>

        alert('Thank you! Your feedback has been submitted successfully.');

        window.location='feedback.php';

        </script>";

    }else{

        echo "Database Error.";

    }

}else{

    header("Location: feedback.php");

}

?>