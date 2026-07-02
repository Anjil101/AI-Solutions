<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AI Gallery</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f1f5f9;
}

/* NAVBAR */

nav{
    background:#0f172a;
    padding:18px 40px;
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
    margin-left:25px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    transition:0.3s;
}

nav ul li a:hover{
    color:#3b82f6;
}

/* HEADER */

.gallery-header{
    text-align:center;
    padding:60px 20px;
}

.gallery-header h1{
    font-size:42px;
    color:#2563eb;
    margin-bottom:15px;
}

.gallery-header p{
    color:gray;
    font-size:18px;
}

/* GALLERY */

.gallery-container{
    width:90%;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:30px;
    padding-bottom:60px;
}

.gallery-card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.gallery-card:hover{
    transform:translateY(-8px);
}

.gallery-card img{
    width:100%;
    height:240px;
    object-fit:cover;
}

.gallery-content{
    padding:22px;
}

.gallery-content h3{
    margin-bottom:10px;
    color:#0f172a;
    font-size:22px;
}

.gallery-content p{
    color:gray;
    line-height:1.6;
}

/* FOOTER */

footer{
    background:#0f172a;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:20px;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav>

<div class="logo">AI-Solutions</div>

<ul>

<li><a href="index.php">Home</a></li>

<li><a href="services.php">Services</a></li>

<li><a href="gallery.php">Gallery</a></li>

<li><a href="events.php">Events</a></li>

<li><a href="contact.php">Contact</a></li>

<li><a href="login.php">Login</a></li>

</ul>

</nav>

<!-- HEADER -->

<section class="gallery-header">

<h1>AI Innovation Gallery</h1>

<p>Explore our advanced artificial intelligence solutions and future technologies</p>

</section>

<!-- GALLERY -->

<section class="gallery-container">

<div class="gallery-card">

<img src="../public/images/ai1.png">

<div class="gallery-content">

<h3>AI Analytics</h3>

<p>Advanced AI-powered business analytics platform for smart decision making.</p>

</div>

</div>

<div class="gallery-card">

<img src="../public/images/ai2.png">

<div class="gallery-content">

<h3>Machine Learning</h3>

<p>Modern machine learning solutions for automation and intelligent systems.</p>

</div>

</div>

<div class="gallery-card">

<img src="../public/images/ai3.png">

<div class="gallery-content">

<h3>Virtual Assistant</h3>

<p>Interactive AI chatbot assistant for customer support and communication.</p>

</div>

</div>

<div class="gallery-card">

<img src="../public/images/ai4.png">

<div class="gallery-content">

<h3>Cloud AI System</h3>

<p>Cloud-based artificial intelligence integration for modern enterprises.</p>

</div>

</div>

<div class="gallery-card">

<img src="../public/images/ai5.png">

<div class="gallery-content">

<h3>Automation Technology</h3>

<p>AI automation systems designed to improve business productivity.</p>

</div>

</div>

<div class="gallery-card">

<img src="../public/images/ai6.png">

<div class="gallery-content">

<h3>Future Innovation</h3>

<p>Next-generation AI innovations transforming the digital world.</p>

</div>

</div>

</section>

<!-- FOOTER -->

<footer>

<p>© 2026 AI-Solutions | Artificial Intelligence Business Platform</p>

</footer>

</body>

</html>