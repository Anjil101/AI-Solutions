<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Events | AI-Solutions</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f4f7fc;
}

/* NAVBAR */

nav{
background:#0f172a;
padding:20px 50px;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
color:white;
font-size:28px;
font-weight:bold;
}

nav ul{
display:flex;
list-style:none;
}

nav ul li{
margin-left:20px;
}

nav ul li a{
color:white;
text-decoration:none;
}

/* HERO */

.hero{
background:linear-gradient(135deg,#2563eb,#1e40af);
color:white;
text-align:center;
padding:80px 20px;
}

.hero h1{
font-size:50px;
margin-bottom:10px;
}

/* EVENTS */

.events{
width:90%;
max-width:1200px;
margin:50px auto;
}

.events h2{
margin-bottom:20px;
color:#2563eb;
}

.event-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:25px;
margin-bottom:50px;
}

.card{
background:white;
border-radius:15px;
overflow:hidden;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
transition:0.3s;
}

.card:hover{
transform:translateY(-8px);
}

.card img{
width:100%;
height:220px;
object-fit:cover;
}

.card-content{
padding:20px;
}

.card h3{
margin-bottom:10px;
}

.card p{
color:#555;
line-height:1.6;
}

.badge{
display:inline-block;
margin-top:10px;
padding:6px 12px;
border-radius:20px;
font-size:12px;
color:white;
}

.upcoming{
background:#2563eb;
}

.completed{
background:#16a34a;
}

/* FOOTER */

footer{
background:#0f172a;
color:white;
text-align:center;
padding:20px;
margin-top:50px;
}

</style>

</head>

<body>

<nav>

<div class="logo">AI-Solutions</div>

<ul>
<li><a href="index.php">Home</a></li>
<li><a href="services.php">Services</a></li>
<li><a href="gallery.php">Gallery</a></li>
<li><a href="events.php">Events</a></li>
<li><a href="contact.php">Contact</a></li>
</ul>

</nav>

<section class="hero">

<h1>AI Events & Conferences</h1>

<p>Explore our latest and previous AI technology events.</p>

</section>

<div class="events">

<h2>🚀 Upcoming Events</h2>

<div class="event-grid">

<div class="card">
<img src="../public/images/ai1.png">
<div class="card-content">
<h3>AI Innovation Summit 2026</h3>
<p>Date: July 15, 2026</p>
<p>Explore the future of Artificial Intelligence and Automation.</p>
<span class="badge upcoming">Upcoming</span>
</div>
</div>

<div class="card">
<img src="../public/images/ai2.png">
<div class="card-content">
<h3>Machine Learning Workshop</h3>
<p>Date: August 28, 2026</p>
<p>Hands-on workshop on Machine Learning projects.</p>
<span class="badge upcoming">Upcoming</span>
</div>
</div>

<div class="card">
<img src="../public/images/ai3.png">
<div class="card-content">
<h3>Cloud AI Conference</h3>
<p>Date: September 10, 2026</p>
<p>Learn AI-powered cloud technologies.</p>
<span class="badge upcoming">Upcoming</span>
</div>
</div>

</div>

<h2>🏆 Past Events</h2>

<div class="event-grid">

<div class="card">
<img src="../public/images/ai4.png">
<div class="card-content">
<h3>AI Business Forum 2025</h3>
<p>Date: December 20, 2025</p>
<p>500+ participants attended this successful event.</p>
<span class="badge completed">Completed</span>
</div>
</div>

<div class="card">
<img src="../public/images/ai5.png">
<div class="card-content">
<h3>Cyber Security Awareness Program</h3>
<p>Date: October 10, 2025</p>
<p>Focused on AI security and cyber defence.</p>
<span class="badge completed">Completed</span>
</div>
</div>

<div class="card">
<img src="../public/images/ai6.png">
<div class="card-content">
<h3>AI Startup Networking</h3>
<p>Date: August 05, 2025</p>
<p>Connected startups, investors and AI experts.</p>
<span class="badge completed">Completed</span>
</div>
</div>

</div>

</div>

<footer>

<p>© 2026 AI-Solutions. All Rights Reserved.</p>

</footer>

</body>
</html>