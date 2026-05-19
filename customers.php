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

<title>Nayab Chemical Clients</title>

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

/* FORM */

.form-section{

    background:white;
    padding:30px;
    border-radius:25px;
    box-shadow:0 8px 20px rgba(0,0,0,0.06);
    margin-bottom:30px;

}

.form-section h2{

    margin-bottom:25px;
    color:#0f172a;

}

form{

    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;

}

input{

    padding:16px;
    border:1px solid #ddd;
    border-radius:14px;
    outline:none;
    font-size:15px;

}

button{

    background:#38bdf8;
    color:white;
    border:none;
    padding:16px;
    border-radius:14px;
    cursor:pointer;
    transition:.3s;
    font-size:15px;

}

button:hover{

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

    form{

        grid-template-columns:1fr;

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
<a href="orders.php">

<i class="fa fa-cart-shopping"></i>
<span>Orders</span>

</a>
</li>

<li>
<a href="customers.php" class="active">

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

<h1>Clients Management</h1>

</div>

<!-- FORM -->

<div class="form-section">

<h2>Add New Client</h2>

<form action="addCustomer.php" method="POST">

<input type="text"
name="customerName"
placeholder="Client Name"
required>

<input type="text"
name="customerAddress"
placeholder="Client Address"
required>

<input type="text"
name="customerPhone"
placeholder="Phone Number"
required>

<button type="submit">

Add Client

</button>

</form>

</div>

<!-- TABLE -->

<div class="table-section">

<div class="table-header">

<h2>All Clients</h2>

</div>

<table>

<tr>

<th>ID</th>
<th>Client Name</th>
<th>Address</th>
<th>Phone</th>
<th>Actions</th>

</tr>

<?php

$query = "SELECT * FROM Customers";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td>

#<?php echo $row['CustomerID']; ?>

</td>

<td>

<?php echo $row['CustomerName']; ?>

</td>

<td>

<?php echo $row['CustomerAddress']; ?>

</td>

<td>

<?php echo $row['CustomerPhone']; ?>

</td>

<td>

<a href="editCustomer.php?id=<?php echo $row['CustomerID']; ?>"
class="edit-btn">

Edit

</a>

<a href="deleteCustomer.php?id=<?php echo $row['CustomerID']; ?>"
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