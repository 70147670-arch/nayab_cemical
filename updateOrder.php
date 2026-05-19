<?php

include 'db.php';

$orderID = $_POST['orderID'];
$customerID = $_POST['customerID'];
$orderDate = $_POST['orderDate'];
$vehicleNo = $_POST['vehicleNo'];
$productID = $_POST['productID'];
$quantity = $_POST['quantity'];
$status = $_POST['status'];

$query1 = "

UPDATE Orders

SET

CustomerID='$customerID',
OrderDate='$orderDate',
VehicleNo='$vehicleNo',
Status='$status'

WHERE OrderID='$orderID'

";

mysqli_query($conn, $query1);

$query2 = "

UPDATE OrderDetails

SET

ProductID='$productID',
Quantity='$quantity'

WHERE OrderID='$orderID'

";

mysqli_query($conn, $query2);

header("Location:orders.php");

?>