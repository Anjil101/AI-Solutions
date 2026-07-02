<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

$result = mysqli_query($conn,"SELECT * FROM admin ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Management</title>

<link rel="stylesheet"
href="http://localhost/AI-Solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="dashboard">

<!-- ================= Sidebar ================= -->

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

<li>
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
<a href="gallery-management.php">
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
<a href="testimonial-management.php">
<i class="fa-solid fa-star"></i>
Testimonials
</a>
</li>

<li class="active">
<a href="user-management.php">
<i class="fa-solid fa-users"></i>
User Management
</a>
</li>

<li>
<a href="change-password.php">
<i class="fa-solid fa-key"></i>
Change Password
</a>
</li>

<li>
<a href="settings.php">
<i class="fa-solid fa-gear"></i>
Settings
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

<!-- ================= Main ================= -->

<main class="main">

<div class="topbar">

<div>

<h1>User Management</h1>

<p>Manage administrator accounts.</p>

</div>

<a href="add-user.php" class="export-btn">

<i class="fa-solid fa-user-plus"></i>

Add User

</a>

</div>

<div class="search-box">

<input
type="text"
id="searchInput"
placeholder="Search Username...">

</div>

<div class="table-section">

<div class="table-responsive">

<table id="userTable">

<thead>

<tr>

<th>ID</th>

<th>Username</th>

<th>Password</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['username']; ?></td>

<td>********</td>

<td>

<a
href="edit-user.php?id=<?php echo $row['id']; ?>"
class="edit-btn">

<i class="fa-solid fa-pen"></i>

Edit

</a>

<a
href="delete-user.php?id=<?php echo $row['id']; ?>"
class="delete-btn"
onclick="return confirm('Delete this user?')">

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

let tr=document.querySelectorAll("#userTable tbody tr");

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