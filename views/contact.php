<?php

include("../db.php");

if(isset($_POST['submit'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $company = $_POST['company'];
    $country = $_POST['country'];
    $service = $_POST['service'];
    $message = $_POST['message'];

    $sql = "INSERT INTO inquiries
    (fullname,email,phone,company,country,service,message)
    VALUES
    ('$fullname','$email','$phone','$company','$country','$service','$message')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Thank you! We have received your inquiry.');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Us | AI-Solutions</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, sans-serif;
}

body{
background:#f4f7fc;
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
margin-left:20px;
}

nav ul li a{
color:white;
text-decoration:none;
}

/* HERO */

.hero{
background:linear-gradient(135deg,#2563eb,#1e40af);
padding:80px 20px;
text-align:center;
color:white;
}

.hero h1{
font-size:52px;
margin-bottom:15px;
}

.hero p{
font-size:18px;
}

/* CONTACT SECTION */

.contact-section{
width:90%;
max-width:1200px;
margin:60px auto;
display:grid;
grid-template-columns:1fr 1fr;
gap:40px;
}

.contact-form{
background:white;
padding:40px;
border-radius:15px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.contact-form h2{
text-align:center;
font-size:32px;
color:#2563eb;
margin-bottom:10px;
}

.contact-form p{
text-align:center;
color:#666;
margin-bottom:25px;
line-height:1.6;
}

.contact-form input,
.contact-form select,
.contact-form textarea{
width:100%;
padding:14px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:8px;
}

.contact-form textarea{
height:120px;
resize:none;
}

.contact-form button{
width:100%;
padding:14px;
background:#2563eb;
border:none;
color:white;
font-size:16px;
border-radius:8px;
cursor:pointer;
}

.contact-form button:hover{
background:#1d4ed8;
}

/* INFO BOX */

.info-box{
background:white;
padding:40px;
border-radius:15px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.info-box h2{
color:#2563eb;
margin-bottom:20px;
}

.info-item{
margin-bottom:25px;
}

.info-item h3{
margin-bottom:8px;
}

.info-item p{
color:#555;
line-height:1.6;
}

/* FOOTER */

footer{
background:#0f172a;
color:white;
text-align:center;
padding:20px;
margin-top:40px;
}

@media(max-width:768px){

.contact-section{
grid-template-columns:1fr;
}

.hero h1{
font-size:38px;
}

nav{
flex-direction:column;
}

nav ul{
margin-top:15px;
}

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

<h1>Contact Us</h1>

<p>Let's discuss your AI and digital transformation goals.</p>

</section>

<section class="contact-section">

<div class="contact-form">

<h2>Contact Us</h2>

<p>
Fill out the form below and our AI experts will contact you shortly.
</p>

<form method="POST">

<input type="text" name="fullname" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<input type="text" name="company" placeholder="Company Name">

<input type="text" name="country" placeholder="Country">

<select name="service" required>

<option value="">Select Service</option>

<option>AI Chatbot Development</option>

<option>Machine Learning Solutions</option>

<option>Cloud AI Integration</option>

<option>Business Automation</option>

<option>Cyber Security</option>

<option>Web & App Development</option>

</select>

<textarea name="message" placeholder="Write your message here..."></textarea>

<button type="submit" name="submit">

Contact Us

</button>

</form>

</div>

<div class="info-box">

<h2>Get In Touch</h2>

<div class="info-item">

<h3>📍 Office Address</h3>

<p>Kathmandu, Nepal</p>

</div>

<div class="info-item">

<h3>📧 Email</h3>

<p>info@aisolutions.com</p>

</div>

<div class="info-item">

<h3>📞 Phone</h3>

<p>+977 9800000000</p>

</div>

<div class="info-item">

<h3>🕒 Working Hours</h3>

<p>Monday - Friday<br>9:00 AM - 6:00 PM</p>

</div>

<div class="info-item">

<h3>🚀 Why Choose Us?</h3>

<p>
AI-Solutions delivers intelligent chatbot systems, cloud AI,
automation platforms, machine learning solutions and business analytics.
</p>

</div>

</div>

</section>

<!-- Feedback Section -->

<section class="feedback-cta">

    <div class="feedback-card">

        <div class="feedback-icon">
            ⭐
        </div>

        <h2>Share Your Experience</h2>

        <p>
            Have you worked with AI Solutions?
            We'd love to hear your experience. Your feedback helps us improve our AI services and assists future clients in choosing us with confidence.
        </p>

        <a href="feedback.php" class="feedback-btn">
            Leave Feedback
        </a>

    </div>

</section>

<!-- Footer -->

<footer>

    <p>© 2026 AI-Solutions | Artificial Intelligence & Digital Innovation</p>

</footer>

</body>
</html>