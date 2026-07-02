<?php

include("../db.php");

$id=$_GET['id'];

$result=mysqli_query($conn,
"SELECT * FROM inquiries WHERE id='$id'");

$data=mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$fullname=$_POST['fullname'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$service=$_POST['service'];

mysqli_query($conn,"
UPDATE inquiries
SET
fullname='$fullname',
email='$email',
phone='$phone',
service='$service'
WHERE id='$id'
");

header("Location: dashboard.php");
exit();

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Inquiry</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
padding:50px;
}

form{
max-width:600px;
margin:auto;
background:white;
padding:30px;
border-radius:15px;
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
}

button{
padding:12px 20px;
background:#2563eb;
border:none;
color:white;
cursor:pointer;
}

</style>

</head>
<body>

<form method="POST">

<h2>Edit Inquiry</h2>

<input
type="text"
name="fullname"
value="<?php echo $data['fullname']; ?>"
required>

<input
type="email"
name="email"
value="<?php echo $data['email']; ?>"
required>

<input
type="text"
name="phone"
value="<?php echo $data['phone']; ?>"
required>

<input
type="text"
name="service"
value="<?php echo $data['service']; ?>"
required>

<button name="update">
Update Inquiry
</button>

</form>

</body>
</html>