<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nayab Chemical (Pvt.) Ltd</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f8fafc;
    overflow-x:hidden;
}

/* HERO SECTION */

.hero{

    min-height:100vh;
    background:linear-gradient(135deg,#020617,#0f172a,#1e293b);
    color:white;
    padding:80px 8%;
    position:relative;

}

.navbar{

    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:80px;

}

.logo{

    font-size:32px;
    font-weight:700;

}

.logo span{

    color:#38bdf8;

}

.nav-btn{

    background:#38bdf8;
    color:white;
    padding:14px 28px;
    text-decoration:none;
    border-radius:12px;
    transition:.3s;
    font-weight:500;

}

.nav-btn:hover{

    background:#0ea5e9;
    transform:translateY(-2px);

}

.hero-content{

    display:grid;
    grid-template-columns:1fr 1fr;
    align-items:center;
    gap:60px;

}

.left h1{

    font-size:70px;
    line-height:1.1;
    margin-bottom:25px;

}

.left h1 span{

    color:#38bdf8;

}

.left p{

    font-size:18px;
    line-height:1.9;
    color:#cbd5e1;
    margin-bottom:40px;

}

.hero-buttons{

    display:flex;
    gap:20px;

}

.primary-btn{

    background:#38bdf8;
    color:white;
    padding:16px 35px;
    border-radius:14px;
    text-decoration:none;
    font-size:17px;
    transition:.3s;

}

.primary-btn:hover{

    background:#0ea5e9;
    transform:translateY(-3px);

}

.secondary-btn{

    border:2px solid #38bdf8;
    color:#38bdf8;
    padding:16px 35px;
    border-radius:14px;
    text-decoration:none;
    font-size:17px;
    transition:.3s;

}

.secondary-btn:hover{

    background:#38bdf8;
    color:white;

}

/* RIGHT BOX */

.right{

    display:flex;
    justify-content:center;

}

.dashboard-preview{

    width:100%;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
    padding:35px;
    border-radius:30px;
    border:1px solid rgba(255,255,255,0.1);

}

.preview-top{

    display:flex;
    gap:12px;
    margin-bottom:25px;

}

.circle{

    width:15px;
    height:15px;
    border-radius:50%;

}

.red{
    background:#ef4444;
}

.yellow{
    background:#facc15;
}

.green{
    background:#22c55e;
}

.preview-cards{

    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;

}

.preview-card{

    background:white;
    color:#0f172a;
    padding:30px;
    border-radius:20px;
    text-align:center;

}

.preview-card i{

    font-size:35px;
    margin-bottom:15px;
    color:#38bdf8;

}

.preview-card h2{

    font-size:35px;
    margin-bottom:10px;

}

/* FEATURES */

.features{

    padding:100px 8%;
    background:white;

}

.section-title{

    text-align:center;
    margin-bottom:70px;

}

.section-title h1{

    font-size:50px;
    color:#0f172a;
    margin-bottom:20px;

}

.section-title p{

    color:gray;
    font-size:18px;

}

.feature-grid{

    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:30px;

}

.feature-card{

    background:#f8fafc;
    padding:40px;
    border-radius:25px;
    transition:.3s;
    border:1px solid #e2e8f0;

}

.feature-card:hover{

    transform:translateY(-8px);
    box-shadow:0 10px 25px rgba(0,0,0,0.08);

}

.feature-card i{

    width:70px;
    height:70px;
    background:#e0f2fe;
    color:#0284c7;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    margin-bottom:25px;

}

.feature-card h2{

    margin-bottom:15px;
    color:#0f172a;

}

.feature-card p{

    color:#64748b;
    line-height:1.8;

}

/* ABOUT */

.about{

    padding:100px 8%;
    background:#0f172a;
    color:white;
    text-align:center;

}

.about h1{

    font-size:50px;
    margin-bottom:30px;

}

.about p{

    max-width:900px;
    margin:auto;
    color:#cbd5e1;
    line-height:2;
    font-size:18px;

}

/* FOOTER */

footer{

    background:#020617;
    color:#94a3b8;
    text-align:center;
    padding:25px;

}

/* RESPONSIVE */

@media(max-width:992px){

    .hero-content{

        grid-template-columns:1fr;

    }

    .left h1{

        font-size:50px;

    }

}

@media(max-width:768px){

    .navbar{

        flex-direction:column;
        gap:20px;

    }

    .left h1{

        font-size:40px;

    }

    .hero-buttons{

        flex-direction:column;

    }

    .section-title h1,
    .about h1{

        font-size:35px;

    }

}

</style>

</head>
<body>

<section class="hero">

<div class="navbar">

<div class="logo">

Nayab <span>Chemical</span>

</div>

<a href="login.php" class="nav-btn">

Login

</a>

</div>

<div class="hero-content">

<div class="left">

<h1>

Modern Chemical Industry <span>Management System</span>

</h1>

<p>

Nayab Chemical (Pvt.) Ltd provides a complete
digital solution for managing chemical inventory,
orders, deliveries, clients and operational workflows
through a professional ERP dashboard.

</p>

<div class="hero-buttons">

<a href="login.php" class="primary-btn">

Get Started

</a>

<a href="#features" class="secondary-btn">

Explore Features

</a>

</div>

</div>

<div class="right">

<div class="dashboard-preview">

<div class="preview-top">

<div class="circle red"></div>
<div class="circle yellow"></div>
<div class="circle green"></div>

</div>

<div class="preview-cards">

<div class="preview-card">

<i class="fa fa-cart-shopping"></i>

<h2>120+</h2>

<p>Orders</p>

</div>

<div class="preview-card">

<i class="fa fa-users"></i>

<h2>80+</h2>

<p>Clients</p>

</div>

<div class="preview-card">

<i class="fa fa-flask"></i>

<h2>250+</h2>

<p>Products</p>

</div>

<div class="preview-card">

<i class="fa fa-truck"></i>

<h2>35+</h2>

<p>Vehicles</p>

</div>

</div>

</div>

</div>

</div>

</section>

<section class="features" id="features">

<div class="section-title">

<h1>Core Features</h1>

<p>

Everything needed for a modern chemical industry ERP.

</p>

</div>

<div class="feature-grid">

<div class="feature-card">

<i class="fa fa-cart-shopping"></i>

<h2>Order Management</h2>

<p>

Track chemical orders with live updates,
delivery tracking and order processing.

</p>

</div>

<div class="feature-card">

<i class="fa fa-users"></i>

<h2>Client Records</h2>

<p>

Store and manage all customer and
business client information securely.

</p>

</div>

<div class="feature-card">

<i class="fa fa-flask"></i>

<h2>Inventory System</h2>

<p>

Manage chemical products, stock
levels and inventory efficiently.

</p>

</div>

<div class="feature-card">

<i class="fa fa-truck"></i>

<h2>Delivery Vehicles</h2>

<p>

Track delivery vehicles, routes
and drivers professionally.

</p>

</div>

</div>

</section>

<section class="about">

<h1>About Nayab Chemical</h1>

<p>

Nayab Chemical (Pvt.) Ltd specializes in
chemical manufacturing, industrial supply,
inventory management and logistics solutions.
This ERP system streamlines operational workflows
through a modern and efficient management dashboard.

</p>

</section>

<footer>

© 2025 Nayab Chemical (Pvt.) Ltd — All Rights Reserved

</footer>

</body>
</html>