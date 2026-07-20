<?php
session_start();

if (isset($_SESSION['role'])) {

    if ($_SESSION['role'] == "Admin") {
        header("Location: admin/dashboard.php");
        exit();
    }

    if ($_SESSION['role'] == "User") {
        header("Location: user/dashboard.php");
        exit();
    }
}

include("config/database.php");

// Statistics
$languages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM language"))['total'] ?? 0;
$vocabulary = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM vocabulary"))['total'] ?? 0;
$heritage = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cultural_heritage"))['total'] ?? 0;
$submissions = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM submission"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>WarisanPusaka | Indigenous Language & Cultural Heritage Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{

    font-family:'Segoe UI',sans-serif;

    background:#f5f7fb;

    color:#333;

}

/* NAVBAR */

.navbar{

    background:#fff;

    box-shadow:0 3px 15px rgba(0,0,0,.08);

}

.navbar-brand{

    font-weight:700;

    color:#0d6efd;

    font-size:28px;

}

.nav-link{

    font-weight:500;

}

/* HERO */

.hero{

    min-height:100vh;

    display:flex;

    align-items:center;

    background:
    linear-gradient(135deg,#0d6efd,#063970);

    color:white;

}

.hero h1{

    font-size:60px;

    font-weight:800;

}

.hero p{

    font-size:20px;

    margin-top:20px;

    line-height:1.8;

}

.hero-btn{

    margin-top:35px;

}

.hero-btn .btn{

    padding:14px 40px;

    font-size:18px;

    margin-right:15px;

    border-radius:50px;

    transition:.3s;

}

.hero-btn .btn:hover{

    transform:translateY(-4px);

}

.hero img{

    width:100%;

    max-width:480px;

}

/* SECTION */

.section{

    padding:90px 0;

}

.section-title{

    font-size:40px;

    font-weight:700;

    margin-bottom:15px;

    color:#063970;

}

.section-subtitle{

    color:#777;

    margin-bottom:60px;

}

/* FEATURE CARD */

.feature-card{

    background:#fff;

    padding:40px;

    border-radius:20px;

    transition:.3s;

    box-shadow:0 10px 30px rgba(0,0,0,.08);

    height:100%;

}

.feature-card:hover{

    transform:translateY(-10px);

}

.feature-card i{

    font-size:55px;

    color:#0d6efd;

}

.feature-card h4{

    margin-top:20px;

    font-weight:700;

}

.feature-card p{

    margin-top:15px;

    color:#666;

}

/* STATS */

.stats{

    background:#0d6efd;

    color:white;

}

.stat-box{

    text-align:center;

    padding:35px;

}

.stat-box h2{

    font-size:50px;

    font-weight:bold;

}

.stat-box p{

    font-size:18px;

}

/* WHY */

.why-item{

    margin-bottom:25px;

    font-size:18px;

}

.why-item i{

    color:#0d6efd;

    margin-right:10px;

    font-size:22px;

}

/* CTA */

.cta{

    background:linear-gradient(135deg,#063970,#0d6efd);

    color:white;

    border-radius:20px;

    padding:70px;

}

/* FOOTER */

footer{

    background:#062c5f;

    color:white;

    padding:30px 0;

    margin-top:70px;

}

footer p{

    margin:5px 0;

}

/* MOBILE */

@media(max-width:991px){

.hero{

text-align:center;

padding:120px 0 70px;

}

.hero h1{

font-size:42px;

}

.hero img{

margin-top:60px;

}

}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top">

<div class="container">

<a class="navbar-brand" href="#">WarisanPusaka</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto align-items-lg-center">

<li class="nav-item">
<a class="nav-link" href="#features">Features</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#about">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#stats">Statistics</a>
</li>

<li class="nav-item ms-lg-3">

<a href="login.php" class="btn btn-outline-primary rounded-pill px-4">

Login

</a>

</li>

<li class="nav-item ms-lg-2">

<a href="register.php" class="btn btn-primary rounded-pill px-4">

Register

</a>

</li>

</ul>

</div>

</div>

</nav>

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<h1>

Preserving Malaysia's Indigenous Heritage Through Digital Innovation

</h1>

<p>

WarisanPusaka is a centralized Indigenous Language and Cultural Heritage Management System developed to preserve, manage, and promote Malaysia's indigenous languages, traditional vocabulary, and cultural heritage through a secure digital repository for future generations.

</p>

<div class="hero-btn">

<a href="login.php" class="btn btn-light">

<i class="bi bi-box-arrow-in-right"></i>

Login

</a>

<a href="register.php" class="btn btn-outline-light">

<i class="bi bi-person-plus-fill"></i>

Register

</a>

</div>

</div>

<div class="col-lg-6 text-center">

<img src="https://cdn-icons-png.flaticon.com/512/2436/2436874.png" class="img-fluid">

</div>

</div>

</div>

</section>

<section class="section" id="features">

<div class="container">

<div class="text-center">

<h2 class="section-title">

System Features

</h2>

<p class="section-subtitle">

Everything needed to preserve indigenous knowledge digitally.

</p>

</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="feature-card text-center">

<i class="bi bi-translate"></i>

<h4>Languages</h4>

<p>

Browse and preserve indigenous languages from communities throughout Malaysia.

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="feature-card text-center">

<i class="bi bi-journal-bookmark-fill"></i>

<h4>Vocabulary</h4>

<p>

Store traditional words together with meanings, pronunciation and usage.

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

    <div class="feature-card text-center">

        <i class="bi bi-bank"></i>

        <h4>Cultural Heritage</h4>

        <p>

            Preserve traditions, customs, festivals, historical sites, and cultural practices in a centralized repository.

        </p>

    </div>

</div>

<div class="col-lg-3 col-md-6">

    <div class="feature-card text-center">

        <i class="bi bi-people-fill"></i>

        <h4>Community Contribution</h4>

        <p>

            Registered users can contribute new languages, vocabulary, and cultural heritage information for administrator review.

        </p>

    </div>

</div>

</div>

</div>

</section>

<section class="stats section" id="stats">

<div class="container">

<div class="row">

<div class="col-md-3">

<div class="stat-box">

<h2><?php echo $languages; ?>+</h2>

<p>Languages</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-box">

<h2><?php echo $vocabulary; ?>+</h2>

<p>Vocabulary</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-box">

<h2><?php echo $heritage; ?>+</h2>

<p>Heritage Records</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-box">

<h2><?php echo $submissions; ?>+</h2>

<p>Community Submissions</p>

</div>

</div>

</div>

</div>

</section>

<section class="section bg-light" id="about">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<h2 class="section-title">

Why Choose WarisanPusaka?

</h2>

<p class="mb-4">

WarisanPusaka provides a secure and structured platform for preserving Malaysia's indigenous knowledge through digital archiving. The system promotes long-term cultural sustainability while enabling collaboration between administrators and community contributors.

</p>

<div class="why-item">

<i class="bi bi-check-circle-fill"></i>

Secure User Authentication

</div>

<div class="why-item">

<i class="bi bi-check-circle-fill"></i>

Role-Based Access Control

</div>

<div class="why-item">

<i class="bi bi-check-circle-fill"></i>

Centralized Digital Repository

</div>

<div class="why-item">

<i class="bi bi-check-circle-fill"></i>

Submission Review Workflow

</div>

<div class="why-item">

<i class="bi bi-check-circle-fill"></i>

Administrative Reporting

</div>

<div class="why-item">

<i class="bi bi-check-circle-fill"></i>

Responsive User Interface

</div>

</div>

<div class="col-lg-6">

<div class="cta text-center shadow">

<h2 class="mb-4">

Join the Preservation Movement

</h2>

<p>

Help document Malaysia's indigenous languages and cultural heritage for future generations.

</p>

<a href="register.php" class="btn btn-light btn-lg rounded-pill mt-4 px-5">

Get Started

</a>

</div>

</div>

</div>

</div>

</section>

<footer>

<div class="container text-center">

<h4 class="mb-3">

WarisanPusaka

</h4>

<p>

Indigenous Language & Cultural Heritage Management System

</p>

<p>

Developed for IMS560

Advanced Database Management System

</p>

<p>

Faculty of Information Management

Universiti Teknologi MARA (UiTM)

</p>

<hr class="border-light">

<p>

© <?php echo date("Y"); ?>

WarisanPusaka. All Rights Reserved.

</p>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

const observer = new IntersectionObserver((entries)=>{

entries.forEach(entry=>{

if(entry.isIntersecting){

entry.target.animate(

[

{

opacity:0,

transform:'translateY(40px)'

},

{

opacity:1,

transform:'translateY(0)'

}

],

{

duration:800,

fill:'forwards'

}

);

}

});

},

{

threshold:0.2

});

document.querySelectorAll('.feature-card,.stat-box,.cta,.why-item').forEach(el=>{

observer.observe(el);

});

</script>

</body>

</html>