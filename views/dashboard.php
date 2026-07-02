<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../db.php");

$result = mysqli_query($conn,"SELECT * FROM inquiries ORDER BY id ASC");
$totalInquiry = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AI Solutions | Dashboard</title>

<link rel="stylesheet" href="http://localhost/ai-solutions/public/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->

    <aside class="sidebar">

    <div class="logo">
        <i class="fa-solid fa-robot"></i>
        <h2>AI Solutions</h2>
    </div>

    <ul>

        <li class="active">
            <a href="dashboard.php">
                <i class="fa-solid fa-gauge-high"></i>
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
                <i class="fa-solid fa-images"></i>
                Photo Management
            </a>
        </li>

        <li>
            <a href="contact-management.php">
                <i class="fa-solid fa-envelope-open-text"></i>
                Contact Management
            </a>
        </li>

        <li>
            <a href="testimonial-management.php">
                <i class="fa-solid fa-star"></i>
                Testimonials
            </a>
        </li>

        <li>
            <a href="users.php">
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
    <!-- Main -->

    <main class="main">

        <div class="topbar">

            <div>

                <h1>Dashboard</h1>

                <p>Welcome back, <?php echo $_SESSION['admin']; ?> 👋</p>

            </div>

            <div class="admin-profile">

                <i class="fa-solid fa-circle-user"></i>

                <span><?php echo $_SESSION['admin']; ?></span>

            </div>

        </div>
        <!-- ================= DASHBOARD CARDS ================= -->

<div class="cards">

    <div class="card blue">

        <div class="card-icon">
            <i class="fa-solid fa-envelope"></i>
        </div>

        <div class="card-info">
            <h3><?php echo $totalInquiry; ?></h3>
            <p>Total Inquiries</p>
        </div>

    </div>

    <div class="card green">

        <div class="card-icon">
            <i class="fa-solid fa-robot"></i>
        </div>

        <div class="card-info">
            <h3>8</h3>
            <p>AI Services</p>
        </div>

    </div>

    <div class="card orange">

        <div class="card-icon">
            <i class="fa-solid fa-calendar-days"></i>
        </div>

        <div class="card-info">
            <h3>6</h3>
            <p>Events</p>
        </div>

    </div>

    <div class="card purple">

        <div class="card-icon">
            <i class="fa-solid fa-gears"></i>
        </div>

        <div class="card-info">
            <h3>24</h3>
            <p>Automation</p>
        </div>

    </div>

</div>
<!-- ================= ANALYTICS ================= -->

<div class="analytics">

    <div class="chart-box">

        <h2>📊 AI Analytics</h2>

        <canvas id="myChart"></canvas>

    </div>

    <div class="notification-box">

        <h2>🔔 Notifications</h2>

        <ul>

            <li>✅ New Inquiry Received</li>

            <li>🤖 AI Services Active</li>

            <li>📅 Upcoming AI Workshop</li>

            <li>📁 CSV Export Available</li>

            <li>🟢 System Running Normally</li>

        </ul>

    </div>

</div>
<!-- ================= CUSTOMER INQUIRIES ================= -->

<div class="table-section">

    <div class="table-header">

        <h2>📋 Customer Inquiries</h2>

        <a href="csv.php" class="export-btn">

            <i class="fa-solid fa-file-csv"></i>

            Export CSV

        </a>

    </div>

    <div class="search-box">

        <input
        type="text"
        id="searchInput"
        placeholder="🔍 Search customer by name...">

    </div>

    <div class="table-responsive">

        <table id="myTable">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Phone</th>

                    <th>Service</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php while($row=mysqli_fetch_assoc($result)){ ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo $row['fullname']; ?></td>

                    <td><?php echo $row['email']; ?></td>

                    <td><?php echo $row['phone']; ?></td>

                    <td><?php echo $row['service']; ?></td>

                    <td>

                        <span class="status pending">

                            Pending

                        </span>

                    </td>

                    <td>

                        <a
                        href="edit.php?id=<?php echo $row['id']; ?>"
                        class="edit-btn">

                        <i class="fa-solid fa-pen"></i>

                        Edit

                        </a>

                        <a
                        href="delete.php?id=<?php echo $row['id']; ?>"
                        class="delete-btn"
                        onclick="return confirm('Delete this inquiry?')">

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
<script>

const ctx=document.getElementById("myChart");

new Chart(ctx,{

type:"bar",

data:{

labels:[
"AI Chatbot",
"Cloud AI",
"Cyber Security",
"Automation",
"Machine Learning"
],

datasets:[{

label:"Service Requests",

data:[18,24,15,12,20],

backgroundColor:[
"#3b82f6",
"#22c55e",
"#f59e0b",
"#8b5cf6",
"#ef4444"
]

}]

},

options:{

responsive:true,

plugins:{

legend:{

display:false

}

}

}

});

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

</main>

</div>

</body>

</html>