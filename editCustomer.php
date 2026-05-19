<?php

include 'db.php';

$id = $_GET['id'];

$query = "
SELECT * FROM Customers
WHERE CustomerID='$id'
";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Customer</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
    padding:30px;
}

.container{
    background:white;
    padding:30px;
    border-radius:10px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
}

button{
    background:#6c63ff;
    color:white;
    border:none;
    padding:12px;
}

</style>

</head>
<body>

<div class="container">

<h1>Edit Customer</h1>

<form action="updateCustomer.php" method="POST">

<input type="hidden"
name="id"
value="<?php echo $row['CustomerID']; ?>">

<input type="text"
name="name"
value="<?php echo $row['CustomerName']; ?>">

<input type="text"
name="address"
value="<?php echo $row['Address']; ?>">

<input type="text"
name="ntn"
value="<?php echo $row['NTN']; ?>">

<button type="submit">
Update Customer
</button>

</form>

</div>

</body>
</html>