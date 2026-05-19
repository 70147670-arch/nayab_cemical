<?php

include 'db.php';

$id = $_GET['id'];

$query = "
SELECT * FROM Products
WHERE ProductID='$id'
";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Product</title>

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

<h1>Edit Product</h1>

<form action="updateProduct.php" method="POST">

<input type="hidden"
name="id"
value="<?php echo $row['ProductID']; ?>">

<input type="text"
name="name"
value="<?php echo $row['ProductName']; ?>">

<input type="number"
name="weight"
value="<?php echo $row['BagWeight']; ?>">

<button type="submit">
Update Product
</button>

</form>

</div>

</body>
</html>