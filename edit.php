<?php
include "db.php";

$id = $_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM reservations WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$name = $_POST['passenger_name'];
$train = $_POST['train_name'];
$seat = $_POST['seat_number'];

mysqli_query($conn,"UPDATE reservations SET 
passenger_name='$name',
train_name='$train',
seat_number='$seat'
WHERE id=$id");

header("Location: display.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Reservation</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">
<h2>Edit Reservation</h2>

<form method="POST">

Passenger Name:<br>
<input type="text" name="passenger_name" value="<?php echo $row['passenger_name']; ?>"><br>

Train Name:<br>
<input type="text" name="train_name" value="<?php echo $row['train_name']; ?>"><br>

Seat Number:<br>
<input type="text" name="seat_number" value="<?php echo $row['seat_number']; ?>"><br><br>

<input type="submit" name="update" value="Update">

</form>

</div>

</body>
</html>