<?php

include 'db.php';

$id = $_GET['id'];

$query = "
DELETE FROM Customers
WHERE CustomerID='$id'
";

mysqli_query($conn, $query);

header("Location:customers.php");

?>