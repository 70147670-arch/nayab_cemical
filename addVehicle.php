<?php

include 'db.php';

$vehicleNo = $_POST['vehicleNo'];
$driver = $_POST['driver'];

$query = "
INSERT INTO Vehicles(VehicleNo, Driver)
VALUES('$vehicleNo', '$driver')
";

mysqli_query($conn, $query);

header("Location:vehicles.php");

?>