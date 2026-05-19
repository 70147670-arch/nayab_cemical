<?php

include 'db.php';

$id = $_GET['id'];

$query = "
DELETE FROM Products
WHERE ProductID='$id'
";

mysqli_query($conn, $query);

header("Location:products.php");

?>