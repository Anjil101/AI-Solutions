<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

$result=mysqli_query($conn,"SELECT * FROM testimonials ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Testimonials Management</title>

<link rel="stylesheet"
href="http://localhost/AI-Solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="dashboard">

<main class="main">

<div class="topbar">

<h1>Testimonials Management</h1>

<a href="add-testimonial.php" class="export-btn">

<i class="fa-solid fa-plus"></i>

Add Testimonial

</a>

</div>

<div class="search-box">

<input
type="text"
id="searchInput"
placeholder="Search Client...">

</div>

<div class="table-section">

<div class="table-responsive">

<table id="myTable">

<thead>

<tr>

<th>ID</th>

<th>Photo</th>

<th>Name</th>

<th>Company</th>

<th>Rating</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<img
src="../public/images/<?php echo $row['image'];?>"
width="70"
height="70"
style="border-radius:50%;object-fit:cover;">

</td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['company']; ?></td>

<td>

<?php

for($i=1;$i<=$row['rating'];$i++){

echo "⭐";

}

?>

</td>

<td>

<a
href="edit-testimonial.php?id=<?php echo $row['id'];?>"
class="edit-btn">

Edit

</a>

<a
href="delete-testimonial.php?id=<?php echo $row['id'];?>"
class="delete-btn"
onclick="return confirm('Delete testimonial?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</main>

</div>

<script>

document.getElementById("searchInput").addEventListener("keyup",function(){

let filter=this.value.toUpperCase();

let tr=document.querySelectorAll("#myTable tbody tr");

tr.forEach(function(row){

let td=row.cells[2];

if(td){

row.style.display=

td.innerText.toUpperCase().includes(filter)

? ""

: "none";

}

});

});

</script>

</body>

</html>