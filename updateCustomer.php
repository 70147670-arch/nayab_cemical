<?php

include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$address = $_POST['address'];
$ntn = $_POST['ntn'];

$query = "

UPDATE Customers

SET

CustomerName='$name',
Address='$address',
NTN='$ntn'

WHERE CustomerID='$id'

";

mysqli_query($conn, $query);

header("Location:customers.php");

?>