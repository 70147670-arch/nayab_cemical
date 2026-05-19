<?php

include 'db.php';

$id = $_GET['id'];

$query = "
SELECT * FROM Vehicles
WHERE VehicleNo='$id'
";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Vehicle</title>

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

input{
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

<h1>Edit Vehicle</h1>

<form action="updateVehicle.php" method="POST">

<input type="hidden"
name="oldVehicle"
value="<?php echo $row['VehicleNo']; ?>">

<input type="text"
name="vehicleNo"
value="<?php echo $row['VehicleNo']; ?>">

<input type="text"
name="driver"
value="<?php echo $row['Driver']; ?>">

<button type="submit">
Update Vehicle
</button>

</form>

</div>

</body>
</html>