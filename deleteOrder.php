<?php

include 'db.php';

$id = $_GET['id'];

$query1 = "
DELETE FROM OrderDetails
WHERE OrderID='$id'
";

mysqli_query($conn, $query1);

$query2 = "
DELETE FROM Orders
WHERE OrderID='$id'
";

mysqli_query($conn, $query2);

header("Location:index.php");

?>