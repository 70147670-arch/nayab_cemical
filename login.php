<?php

session_start();
include 'db.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "

    SELECT *
    FROM Users

    WHERE username='$username'
    AND password='$password'

    ";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['user'] = $username;

        header("Location:dashboard.php");

    }
    else{

        $error = "Invalid Username or Password";

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nayab Chemical Login</title>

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

    min-height:100vh;
    background:linear-gradient(135deg,#020617,#0f172a,#1e293b);
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
    position:relative;

}

/* BACKGROUND CIRCLES */

.circle{

    position:absolute;
    border-radius:50%;
    background:rgba(56,189,248,0.08);

}

.circle1{

    width:300px;
    height:300px;
    top:-100px;
    left:-100px;

}

.circle2{

    width:250px;
    height:250px;
    bottom:-80px;
    right:-80px;

}

/* LOGIN BOX */

.login-container{

    width:100%;
    max-width:430px;
    padding:20px;
    position:relative;
    z-index:10;

}

.login-box{

    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(14px);
    border:1px solid rgba(255,255,255,0.1);
    border-radius:30px;
    padding:45px;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);

}

.logo{

    text-align:center;
    margin-bottom:35px;

}

.logo h1{

    color:white;
    font-size:38px;
    margin-bottom:10px;

}

.logo span{

    color:#38bdf8;

}

.logo p{

    color:#cbd5e1;
    font-size:15px;

}

/* ERROR */

.error{

    background:rgba(239,68,68,0.15);
    color:#fecaca;
    padding:14px;
    border-radius:12px;
    margin-bottom:20px;
    text-align:center;
    font-size:14px;

}

/* INPUT BOX */

.input-group{

    margin-bottom:22px;
    position:relative;

}

.input-group i{

    position:absolute;
    top:18px;
    left:18px;
    color:#94a3b8;
    font-size:16px;

}

.input-group input{

    width:100%;
    padding:16px 16px 16px 50px;
    border:none;
    outline:none;
    border-radius:14px;
    background:rgba(255,255,255,0.08);
    color:white;
    font-size:15px;
    border:1px solid rgba(255,255,255,0.1);

}

.input-group input::placeholder{

    color:#cbd5e1;

}

.input-group input:focus{

    border-color:#38bdf8;

}

/* LOGIN BUTTON */

.login-btn{

    width:100%;
    padding:16px;
    border:none;
    border-radius:14px;
    background:#38bdf8;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
    font-weight:500;

}

.login-btn:hover{

    background:#0ea5e9;
    transform:translateY(-2px);

}

/* EXTRA */

.extra{

    margin-top:25px;
    text-align:center;

}

.extra a{

    color:#38bdf8;
    text-decoration:none;
    font-size:14px;

}

.extra a:hover{

    text-decoration:underline;

}

/* RESPONSIVE */

@media(max-width:500px){

    .login-box{

        padding:35px 25px;

    }

    .logo h1{

        font-size:30px;

    }

}

</style>

</head>
<body>

<div class="circle circle1"></div>
<div class="circle circle2"></div>

<div class="login-container">

<div class="login-box">

<div class="logo">

<h1>

Nayab <span>Chemical</span>

</h1>

<p>

Chemical Industry ERP Management System

</p>

</div>

<?php if(isset($error)){ ?>

<div class="error">

<?php echo $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="input-group">

<i class="fa fa-user"></i>

<input type="text"
name="username"
placeholder="Enter Username"
required>

</div>

<div class="input-group">

<i class="fa fa-lock"></i>

<input type="password"
name="password"
placeholder="Enter Password"
required>

</div>

<button type="submit"
name="login"
class="login-btn">

Login To Dashboard

</button>

</form>

<div class="extra">

<a href="index.php">

← Back to Homepage

</a>

</div>

</div>

</div>

</body>
</html>