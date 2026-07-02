<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

$result = mysqli_query($conn,"SELECT * FROM services ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Service Management</title>

<link rel="stylesheet" href="http://localhost/AI-Solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="dashboard">

<!-- ================= SIDEBAR ================= -->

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

<li class="active">
<a href="service-management.php">
<i class="fa-solid fa-robot"></i>
Service Management
</a>
</li>

<li>
<a href="event-management.php">
<i class="fa-solid fa-calendar-days"></i>
Event Management
</a>
</li>

<li>
<a href="photo-management.php">
<i class="fa-solid fa-image"></i>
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

<!-- ================= MAIN ================= -->

<main class="main">

<div class="topbar">

<div>

<h1>Service Management</h1>

<p>Manage AI services displayed on the website.</p>

</div>

<a href="add-service.php" class="export-btn">

<i class="fa-solid fa-plus"></i>

Add Service

</a>

</div>

<!-- Search -->

<div class="search-box">

<input
type="text"
id="searchInput"
placeholder="Search service...">

</div>

<!-- Table -->

<div class="table-section">

<div class="table-responsive">

<table id="myTable">

<thead>

<tr>

<th>ID</th>

<th>Service Title</th>

<th>Description</th>

<th>Icon</th>

<th>Created</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<strong>

<?php echo $row['title']; ?>

</strong>

</td>

<td>

<?php echo $row['description']; ?>

</td>

<td>

<i class="fa-solid <?php echo $row['icon']; ?>"></i>

&nbsp;

<?php echo $row['icon']; ?>

</td>

<td>

<?php echo $row['created_at']; ?>

</td>

<td>

<a
href="edit-service.php?id=<?php echo $row['id']; ?>"
class="edit-btn">

<i class="fa-solid fa-pen"></i>

Edit

</a>

<a
href="delete-service.php?id=<?php echo $row['id']; ?>"
class="delete-btn"
onclick="return confirm('Delete this service?')">

<i class="fa-solid fa-trash"></i>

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

let td=row.cells[1];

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