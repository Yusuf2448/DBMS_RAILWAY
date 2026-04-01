<!DOCTYPE html>
<html>
<head>
<title>Add Reservation</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">
    <h2>Add Reservation</h2>

    <form action="insert.php" method="POST">

        Passenger Name:<br>
        <input type="text" name="passenger_name" required><br>

        Train Name:<br>
        <input type="text" name="train_name" required><br>

        Seat Number:<br>
        <input type="text" name="seat_number" required><br><br>

        <input type="submit" value="Add Reservation">

    </form>

    <br>
    <a href="display.php">View Reservations</a>

</div>

</body>
</html>