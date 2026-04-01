<?php
include "db.php";

$name = $_POST['passenger_name'];
$train = $_POST['train_name'];
$seat = $_POST['seat_number'];

mysqli_query($conn,"INSERT INTO reservations(passenger_name,train_name,seat_number)
VALUES('$name','$train','$seat')");

header("Location: display.php");
?>