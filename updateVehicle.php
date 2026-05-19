<?php

include 'db.php';

$oldVehicle = $_POST['oldVehicle'];
$vehicleNo = $_POST['vehicleNo'];
$driver = $_POST['driver'];

$query = "

UPDATE Vehicles

SET

VehicleNo='$vehicleNo',
Driver='$driver'

WHERE VehicleNo='$oldVehicle'

";

mysqli_query($conn, $query);

header("Location:vehicles.php");

?>