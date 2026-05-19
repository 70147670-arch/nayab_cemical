<?php

include 'db.php';

$id = $_GET['id'];

$query = "
DELETE FROM Vehicles
WHERE VehicleNo='$id'
";

mysqli_query($conn, $query);

header("Location:vehicles.php");

?>