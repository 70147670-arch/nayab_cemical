<?php

include 'db.php';

$name = $_POST['productName'];
$weight = $_POST['bagWeight'];

$query = "
INSERT INTO Products(ProductName, BagWeight)
VALUES('$name', '$weight')
";

mysqli_query($conn, $query);

header("Location:products.php");

?>