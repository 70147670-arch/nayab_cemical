<?php

session_start();

if(!isset($_SESSION['user'])){

    header("Location:login.php");

}

include 'db.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nayab Chemical Dashboard</title>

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
    background:#f1f5f9;
    display:flex;
}

/* SIDEBAR */

.sidebar{

    width:260px;
    height:100vh;
    background:linear-gradient(180deg,#020617,#0f172a);
    position:fixed;
    left:0;
    top:0;
    padding:30px 20px;
    color:white;
    overflow:auto;

}

.logo{

    text-align:center;
    margin-bottom:50px;

}

.logo h2{

    font-size:30px;
    font-weight:700;

}

.logo span{

    color:#38bdf8;

}

.sidebar ul{

    list-style:none;

}

.sidebar ul li{

    margin-bottom:18px;

}

.sidebar ul li a{

    color:#cbd5e1;
    text-decoration:none;
    display:flex;
    align-items:center;
    gap:15px;
    padding:16px 18px;
    border-radius:14px;
    transition:.3s;
    font-size:16px;

}

.sidebar ul li a:hover,
.sidebar ul li a.active{

    background:#1e293b;
    color:white;

}

.sidebar ul li a i{

    font-size:18px;

}

/* MAIN */

.main{

    margin-left:260px;
    width:100%;
    padding:35px;

}

/* TOPBAR */

.topbar{

    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:35px;

}

.topbar h1{

    font-size:38px;
    color:#0f172a;

}

.admin{

    background:white;
    padding:12px 20px;
    border-radius:14px;
    box-shadow:0 5px 15px rgba(0,0,0,0.06);
    display:flex;
    align-items:center;
    gap:12px;

}

.admin i{

    width:40px;
    height:40px;
    background:#38bdf8;
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;

}

/* HERO */

.hero{

    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
    border-radius:30px;
    padding:50px;
    margin-bottom:35px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:30px;

}

.hero-text h2{

    font-size:42px;
    margin-bottom:15px;

}

.hero-text p{

    color:#cbd5e1;
    line-height:1.9;
    max-width:650px;

}

.hero-btn{

    background:#38bdf8;
    color:white;
    text-decoration:none;
    padding:16px 30px;
    border-radius:14px;
    transition:.3s;
    font-weight:500;

}

.hero-btn:hover{

    background:#0ea5e9;

}

/* CARDS */

.cards{

    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;

}

.card{

    background:white;
    padding:35px;
    border-radius:25px;
    box-shadow:0 8px 20px rgba(0,0,0,0.06);
    transition:.3s;
    position:relative;
    overflow:hidden;

}

.card:hover{

    transform:translateY(-8px);

}

.card::before{

    content:'';
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:6px;
    background:#38bdf8;

}

.card i{

    width:70px;
    height:70px;
    background:#e0f2fe;
    color:#0284c7;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
    margin-bottom:25px;

}

.card h2{

    font-size:42px;
    margin-bottom:10px;
    color:#0f172a;

}

.card p{

    color:#64748b;
    font-size:16px;

}

/* FOOTER */

footer{

    margin-top:50px;
    text-align:center;
    color:#64748b;

}

/* RESPONSIVE */

@media(max-width:992px){

    .sidebar{

        width:90px;

    }

    .logo h2{

        font-size:16px;

    }

    .sidebar ul li a span{

        display:none;

    }

    .main{

        margin-left:90px;

    }

}

@media(max-width:768px){

    .hero{

        padding:35px;

    }

    .hero-text h2{

        font-size:30px;

    }

    .topbar{

        flex-direction:column;
        align-items:flex-start;
        gap:20px;

    }

}

</style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">

<h2>

Nayab <span>Chemical</span>

</h2>

</div>

<ul>

<li>
<a href="dashboard.php" class="active">

<i class="fa fa-chart-line"></i>
<span>Dashboard</span>

</a>
</li>

<li>
<a href="orders.php">

<i class="fa fa-cart-shopping"></i>
<span>Orders</span>

</a>
</li>

<li>
<a href="customers.php">

<i class="fa fa-users"></i>
<span>Clients</span>

</a>
</li>

<li>
<a href="products.php">

<i class="fa fa-flask"></i>
<span>Products</span>

</a>
</li>

<li>
<a href="vehicles.php">

<i class="fa fa-truck"></i>
<span>Vehicles</span>

</a>
</li>

<li>
<a href="logout.php">

<i class="fa fa-right-from-bracket"></i>
<span>Logout</span>

</a>
</li>

</ul>

</div>

<!-- MAIN -->

<div class="main">

<!-- TOPBAR -->

<div class="topbar">

<h1>Dashboard</h1>

<div class="admin">

<i class="fa fa-user"></i>

<span>

<?php echo $_SESSION['user']; ?>

</span>

</div>

</div>

<!-- HERO -->

<div class="hero">

<div class="hero-text">

<h2>

Welcome to Nayab Chemical ERP

</h2>

<p>

Manage chemical inventory, clients,
orders, products and delivery operations
through a modern enterprise dashboard.

</p>

</div>

<a href="orders.php" class="hero-btn">

Manage Orders

</a>

</div>

<!-- CARDS -->

<div class="cards">

<div class="card">

<i class="fa fa-cart-shopping"></i>

<?php
$orders = mysqli_query($conn,
"SELECT * FROM Orders");
?>

<h2>

<?php echo mysqli_num_rows($orders); ?>

</h2>

<p>Total Orders</p>

</div>

<div class="card">

<i class="fa fa-users"></i>

<?php
$customers = mysqli_query($conn,
"SELECT * FROM Customers");
?>

<h2>

<?php echo mysqli_num_rows($customers); ?>

</h2>

<p>Total Clients</p>

</div>

<div class="card">

<i class="fa fa-flask"></i>

<?php
$products = mysqli_query($conn,
"SELECT * FROM Products");
?>

<h2>

<?php echo mysqli_num_rows($products); ?>

</h2>

<p>Chemical Products</p>

</div>

<div class="card">

<i class="fa fa-truck"></i>

<?php
$vehicles = mysqli_query($conn,
"SELECT * FROM Vehicles");
?>

<h2>

<?php echo mysqli_num_rows($vehicles); ?>

</h2>

<p>Delivery Vehicles</p>

</div>

</div>

<footer>

© 2025 Nayab Chemical (Pvt.) Ltd — All Rights Reserved

</footer>

</div>

</body>
</html>