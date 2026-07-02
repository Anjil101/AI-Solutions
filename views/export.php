<?php

include("../db.php");

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="inquiries.csv"');

$output = fopen("php://output", "w");

fputcsv($output, array(
    'ID',
    'Name',
    'Email',
    'Phone',
    'Service'
));

$query = mysqli_query($conn,"SELECT * FROM inquiries");

while($row = mysqli_fetch_assoc($query))
{
    fputcsv($output, array(
        $row['id'],
        $row['name'],
        $row['email'],
        $row['phone'],
        $row['service']
    ));
}

fclose($output);

?>