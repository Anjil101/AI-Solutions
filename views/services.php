<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AI Services</title>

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

/* HERO */

.hero{
    text-align:center;
    padding:70px 20px;
    background:linear-gradient(135deg,#2563eb,#1e3a8a);
    color:white;
}

.hero h1{
    font-size:50px;
    margin-bottom:20px;
}

.hero p{
    font-size:18px;
    width:70%;
    margin:auto;
    line-height:1.7;
}

/* SERVICES */

.services-container{
    width:90%;
    margin:60px auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:30px;
}

.service-card{
    background:white;
    padding:35px;
    border-radius:18px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.service-card:hover{
    transform:translateY(-10px);
}

.service-icon{
    font-size:45px;
    margin-bottom:20px;
}

.service-card h3{
    font-size:26px;
    margin-bottom:15px;
    color:#0f172a;
}

.service-card p{
    color:gray;
    line-height:1.7;
    margin-bottom:20px;
}

.service-card ul{
    margin-bottom:20px;
    padding-left:20px;
}

.service-card ul li{
    margin-bottom:10px;
    color:#334155;
}

.service-btn{
    display:inline-block;
    padding:12px 20px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:8px;
    transition:0.3s;
}

.service-btn:hover{
    background:#1d4ed8;
}

/* PLATFORM SECTION */

.platform-section{
    background:white;
    padding:70px 20px;
    text-align:center;
}

.platform-section h2{
    font-size:40px;
    margin-bottom:20px;
    color:#2563eb;
}

.platform-section p{
    color:gray;
    margin-bottom:50px;
    font-size:18px;
}

.platform-container{
    width:90%;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.platform-card{
    background:#f8fafc;
    padding:30px;
    border-radius:15px;
    transition:0.3s;
}

.platform-card:hover{
    background:#2563eb;
    color:white;
}

.platform-card h3{
    margin-bottom:15px;
    font-size:24px;
}

/* WHY CHOOSE US */

.why-section{
    width:90%;
    margin:70px auto;
}

.why-section h2{
    text-align:center;
    font-size:40px;
    color:#2563eb;
    margin-bottom:50px;
}

.why-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.why-card{
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    text-align:center;
}

.why-card h3{
    margin:20px 0;
    color:#0f172a;
}

/* FOOTER */

footer{
    background:#0f172a;
    color:white;
    text-align:center;
    padding:20px;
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

<!-- HERO -->

<section class="hero">

<h1>AI-Powered Digital Services</h1>

<p>

Transform your business using advanced artificial intelligence, cloud computing,
automation systems and smart digital platforms.

</p>

</section>

<!-- SERVICES -->

<section class="services-container">

<div class="service-card">

<div class="service-icon">🤖</div>

<h3>AI Chatbot Solutions</h3>

<p>

Smart AI assistants for customer support, automation and live communication.

</p>

<ul>

<li>24/7 AI customer support</li>

<li>Smart auto responses</li>

<li>Business automation</li>

<li>Live AI assistant</li>

</ul>

<a href="contact.php" class="service-btn">Get Service</a>

</div>

<div class="service-card">

<div class="service-icon">☁️</div>

<h3>Cloud AI Integration</h3>

<p>

Secure cloud-based AI systems for scalable business operations.

</p>

<ul>

<li>Cloud deployment</li>

<li>Data storage systems</li>

<li>AI infrastructure</li>

<li>Real-time monitoring</li>

</ul>

<a href="contact.php" class="service-btn">Get Service</a>

</div>

<div class="service-card">

<div class="service-icon">📊</div>

<h3>Business Analytics</h3>

<p>

AI-powered analytics and reporting systems for smarter decision making.

</p>

<ul>

<li>AI reporting dashboard</li>

<li>Predictive analysis</li>

<li>Customer insights</li>

<li>Data visualization</li>

</ul>

<a href="contact.php" class="service-btn">Get Service</a>

</div>

<div class="service-card">

<div class="service-icon">⚙️</div>

<h3>Automation Systems</h3>

<p>

Automate repetitive business tasks using intelligent AI workflows.

</p>

<ul>

<li>Workflow automation</li>

<li>Task management</li>

<li>AI scheduling</li>

<li>Process optimization</li>

</ul>

<a href="contact.php" class="service-btn">Get Service</a>

</div>

<div class="service-card">

<div class="service-icon">🔐</div>

<h3>Cyber Security AI</h3>

<p>

Advanced AI-powered security systems protecting digital infrastructure.

</p>

<ul>

<li>Threat detection</li>

<li>AI monitoring</li>

<li>Security analytics</li>

<li>Risk management</li>

</ul>

<a href="contact.php" class="service-btn">Get Service</a>

</div>

<div class="service-card">

<div class="service-icon">🌐</div>

<h3>Web & App Development</h3>

<p>

Modern responsive websites and AI-integrated applications for businesses.

</p>

<ul>

<li>Responsive design</li>

<li>AI integration</li>

<li>Admin dashboard</li>

<li>API systems</li>

</ul>

<a href="contact.php" class="service-btn">Get Service</a>

</div>

</section>

<!-- PLATFORM SECTION -->

<section class="platform-section">

<h2>Integrated AI Platforms</h2>

<p>

We provide AI integrations with modern business technologies and digital platforms.

</p>

<div class="platform-container">

<div class="platform-card">

<h3>OpenAI</h3>

<p>Smart AI assistant and chatbot integration platform.</p>

</div>

<div class="platform-card">

<h3>Google Cloud AI</h3>

<p>Scalable AI cloud infrastructure and analytics systems.</p>

</div>

<div class="platform-card">

<h3>Microsoft Azure AI</h3>

<p>Enterprise-level AI solutions and cloud integration.</p>

</div>

<div class="platform-card">

<h3>AWS AI</h3>

<p>Machine learning and automation cloud technologies.</p>

</div>

</div>

</section>

<!-- WHY CHOOSE US -->

<section class="why-section">

<h2>Why Choose AI-Solutions?</h2>

<div class="why-container">

<div class="why-card">

<h3>🚀 Innovation</h3>

<p>Modern AI technologies designed for future digital transformation.</p>

</div>

<div class="why-card">

<h3>⚡ Fast Performance</h3>

<p>High-speed AI systems optimized for business productivity.</p>

</div>

<div class="why-card">

<h3>🔒 Secure Systems</h3>

<p>Advanced security and data protection using AI monitoring.</p>

</div>

<div class="why-card">

<h3>🌍 Global Support</h3>

<p>Worldwide AI business support and customer assistance services.</p>

</div>

</div>

</section>

<!-- FOOTER -->

<footer>

<p>© 2026 AI-Solutions | Intelligent Artificial Intelligence Service Platform</p>

</footer>

</body>

</html>