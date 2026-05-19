<?php

include 'db.php';

$query = "

SELECT
Orders.OrderID,
Customers.CustomerName,
Orders.OrderDate,
Orders.VehicleNo,
Products.ProductName,
OrderDetails.Quantity

FROM Orders

JOIN Customers
ON Orders.CustomerID = Customers.CustomerID

JOIN OrderDetails
ON Orders.OrderID = OrderDetails.OrderID

JOIN Products
ON OrderDetails.ProductID = Products.ProductID

";

$result = mysqli_query($conn, $query);

echo "

<table>

<tr>
<th>Order ID</th>
<th>Customer</th>
<th>Date</th>
<th>Vehicle</th>
<th>Product</th>
<th>Quantity</th>
<th>Actions</th>
</tr>

";

while($row = mysqli_fetch_assoc($result)){

    echo "

    <tr>

    <td>".$row['OrderID']."</td>

    <td>".$row['CustomerName']."</td>

    <td>".$row['OrderDate']."</td>

    <td>".$row['VehicleNo']."</td>

    <td>".$row['ProductName']."</td>

    <td>".$row['Quantity']."</td>

    <td>

    <a href='deleteOrder.php?id=".$row['OrderID']."'
    class='delete-btn'>
    <td>

<a href='editOrder.php?id=".$row['OrderID']."'
class='edit-btn'>
Edit
</a>

<a href='deleteOrder.php?id=".$row['OrderID']."'
class='delete-btn'>
Delete
</a>

</td>
    </a>

    </td>

    </tr>

    ";
}

echo "</table>";

?>