<?php

include 'db.php';

$customerID = $_POST['customerID'];
$orderDate = $_POST['orderDate'];
$vehicleNo = $_POST['vehicleNo'];
$productID = $_POST['productID'];
$quantity = $_POST['quantity'];
$status = $_POST['status'];

$query = "

INSERT INTO Orders
(CustomerID, OrderDate, VehicleNo, Status)

VALUES

('$customerID', '$orderDate', '$vehicleNo', '$status')

";

mysqli_query($conn, $query);

$orderID = mysqli_insert_id($conn);

$query2 = "

INSERT INTO OrderDetails
(OrderID, ProductID, Quantity)

VALUES

('$orderID', '$productID', '$quantity')

";

mysqli_query($conn, $query2);

header("Location:index.php");

?>