<?php
include "db.php";
$result = mysqli_query($conn,"SELECT * FROM reservations");
?>

<!DOCTYPE html>
<html>
<head>
<title>Reservations</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Registered Reservations</h2>

<table>
<tr>
<th>ID</th>
<th>Passenger</th>
<th>Train</th>
<th>Seat</th>
<th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['passenger_name']; ?></td>
<td><?php echo $row['train_name']; ?></td>
<td><?php echo $row['seat_number']; ?></td>
<td>
<a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
<a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php
}
?>

</table>

<br>
<a href="add.php">Add New Reservation</a>

</body>
</html>