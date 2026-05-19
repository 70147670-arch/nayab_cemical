<?php

include 'db.php';

$name = $_POST['customerName'];
$address = $_POST['address'];
$ntn = $_POST['ntn'];

$query = "
INSERT INTO Customers(CustomerName, Address, NTN)
VALUES('$name', '$address', '$ntn')
";

mysqli_query($conn, $query);

header("Location:customers.php");

?>