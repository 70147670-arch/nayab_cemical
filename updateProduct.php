<?php

include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$weight = $_POST['weight'];

$query = "

UPDATE Products

SET

ProductName='$name',
BagWeight='$weight'

WHERE ProductID='$id'

";

mysqli_query($conn, $query);

header("Location:products.php");

?>