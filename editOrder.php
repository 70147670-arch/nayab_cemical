<?php

include 'db.php';

$id = $_GET['id'];

$query = "

SELECT *
FROM Orders

JOIN OrderDetails
ON Orders.OrderID = OrderDetails.OrderID

WHERE Orders.OrderID='$id'

";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Order</title>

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

input,
select{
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

<h1>Edit Order</h1>

<form action="updateOrder.php" method="POST">

<input type="hidden"
name="orderID"
value="<?php echo $row['OrderID']; ?>">

<input type="number"
name="customerID"
value="<?php echo $row['CustomerID']; ?>">

<input type="date"
name="orderDate"
value="<?php echo $row['OrderDate']; ?>">

<input type="text"
name="vehicleNo"
value="<?php echo $row['VehicleNo']; ?>">

<input type="number"
name="productID"
value="<?php echo $row['ProductID']; ?>">

<input type="number"
name="quantity"
value="<?php echo $row['Quantity']; ?>">

<select name="status">

<option value="Pending"
<?php if($row['Status']=="Pending") echo "selected"; ?>>
Pending
</option>

<option value="Delivered"
<?php if($row['Status']=="Delivered") echo "selected"; ?>>
Delivered
</option>

<option value="Cancelled"
<?php if($row['Status']=="Cancelled") echo "selected"; ?>>
Cancelled
</option>

</select>

<button type="submit">
Update Order
</button>

</form>

</div>

</body>
</html>