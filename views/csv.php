<?php

include("../db.php");

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="inquiries.csv"');

$output = fopen("php://output","w");

fputcsv($output,[
'ID',
'Full Name',
'Email',
'Phone',
'Company',
'Country',
'Service',
'Message'
]);

$query = mysqli_query($conn,"SELECT * FROM inquiries");

while($row=mysqli_fetch_assoc($query)){

fputcsv($output,[
$row['id'],
$row['fullname'],
$row['email'],
$row['phone'],
$row['company'],
$row['country'],
$row['service'],
$row['message']
]);

}

fclose($output);
?>