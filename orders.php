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

<title>Nayab Chemical Orders</title>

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

/* SEARCH */

.search-box{

    background:white;
    padding:25px;
    border-radius:25px;
    box-shadow:0 8px 20px rgba(0,0,0,0.06);
    margin-bottom:30px;

}

.search-box form{

    display:flex;
    gap:15px;

}

.search-box input{

    flex:1;
    padding:16px;
    border:1px solid #ddd;
    border-radius:14px;
    outline:none;
    font-size:15px;

}

.search-box button{

    background:#38bdf8;
    border:none;
    color:white;
    padding:16px 30px;
    border-radius:14px;
    cursor:pointer;
    transition:.3s;

}

.search-box button:hover{

    background:#0ea5e9;

}

/* TABLE */

.table-section{

    background:white;
    padding:30px;
    border-radius:25px;
    box-shadow:0 8px 20px rgba(0,0,0,0.06);

}

.table-header{

    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;

}

.table-header h2{

    color:#0f172a;

}

.add-btn{

    background:#38bdf8;
    color:white;
    text-decoration:none;
    padding:14px 22px;
    border-radius:12px;
    transition:.3s;

}

.add-btn:hover{

    background:#0ea5e9;

}

table{

    width:100%;
    border-collapse:collapse;

}

table th{

    background:#0f172a;
    color:white;
    padding:16px;
    text-align:left;

}

table td{

    padding:16px;
    border-bottom:1px solid #e2e8f0;

}

table tr:hover{

    background:#f8fafc;

}

/* STATUS */

.status{

    padding:8px 14px;
    border-radius:20px;
    color:white;
    font-size:13px;
    font-weight:500;

}

.processing{

    background:#f59e0b;

}

.dispatched{

    background:#3b82f6;

}

.delivered{

    background:#22c55e;

}

.cancelled{

    background:#ef4444;

}

/* BUTTONS */

.edit-btn{

    background:#3b82f6;
    color:white;
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;
    margin-right:6px;

}

.delete-btn{

    background:#ef4444;
    color:white;
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;

}

/* FOOTER */

footer{

    margin-top:40px;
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

    .search-box form{

        flex-direction:column;

    }

    table{

        display:block;
        overflow-x:auto;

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
<a href="dashboard.php">

<i class="fa fa-chart-line"></i>
<span>Dashboard</span>

</a>
</li>

<li>
<a href="orders.php" class="active">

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

<div class="topbar">

<h1>Orders Management</h1>

</div>

<!-- SEARCH -->

<div class="search-box">

<form method="GET">

<input type="number"
name="search"
placeholder="Search by Order ID">

<button type="submit">

Search

</button>

</form>

</div>

<!-- TABLE -->

<div class="table-section">

<div class="table-header">

<h2>All Chemical Orders</h2>

<a href="dashboard.php" class="add-btn">

+ Add Order

</a>

</div>

<table>

<tr>

<th>Order ID</th>
<th>Client</th>
<th>Date</th>
<th>Vehicle</th>
<th>Product</th>
<th>Quantity</th>
<th>Status</th>
<th>Actions</th>

</tr>

<?php

if(isset($_GET['search'])){

    $search = $_GET['search'];

    $query = "

    SELECT
    Orders.OrderID,
    Orders.Status,
    Customers.CustomerName,
    Orders.OrderDate,
    Orders.VehicleNo,
    Products.ProductName,
    OrderDetails.Quantity

    FROM Orders

    JOIN Customers
    ON Orders.CustomerID = Customers.CustomerID

    JOIN OrderDetails
    ON Orders.OrderID = OrderDetails.OrderID

    JOIN Products
    ON OrderDetails.ProductID = Products.ProductID

    WHERE Orders.OrderID='$search'

    ";

}
else{

    $query = "

    SELECT
    Orders.OrderID,
    Orders.Status,
    Customers.CustomerName,
    Orders.OrderDate,
    Orders.VehicleNo,
    Products.ProductName,
    OrderDetails.Quantity

    FROM Orders

    JOIN Customers
    ON Orders.CustomerID = Customers.CustomerID

    JOIN OrderDetails
    ON Orders.OrderID = OrderDetails.OrderID

    JOIN Products
    ON OrderDetails.ProductID = Products.ProductID

    ";

}

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td>

#<?php echo $row['OrderID']; ?>

</td>

<td>

<?php echo $row['CustomerName']; ?>

</td>

<td>

<?php echo $row['OrderDate']; ?>

</td>

<td>

<?php echo $row['VehicleNo']; ?>

</td>

<td>

<?php echo $row['ProductName']; ?>

</td>

<td>

<?php echo $row['Quantity']; ?>

</td>

<td>

<?php
$status = strtolower($row['Status']);
?>

<span class="status <?php echo $status; ?>">

<?php echo $row['Status']; ?>

</span>

</td>

<td>

<a href="editOrder.php?id=<?php echo $row['OrderID']; ?>"
class="edit-btn">

Edit

</a>

<a href="deleteOrder.php?id=<?php echo $row['OrderID']; ?>"
class="delete-btn">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<footer>

© 2025 Nayab Chemical (Pvt.) Ltd

</footer>

</div>

</body>
</html>