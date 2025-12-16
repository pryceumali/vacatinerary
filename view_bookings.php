<?php
require 'connector.php';


if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];


$sqlSelect = "
SELECT destination, activity, travel_date, amount
FROM bookings
WHERE user_id = ?
ORDER BY created_at DESC
";

$resultBookings = sqlsrv_query($conn, $sqlSelect, array($user_id));

if ($resultBookings === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Bookings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="bbb.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="proj.php">🌍 Vacatinerary</a>
    <div>
      <a href="proj.php" class="btn btn-outline-light me-2">Home</a>
      <a href="booking.php" class="btn btn-outline-light me-2">Book</a>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
<h2>My Bookings</h2>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>Destination</th>
    <th>Activity</th>
    <th>Date</th>
    <th>Amount</th>
</tr>
</thead>
<tbody>

<?php
$hasRows = false;

while ($row = sqlsrv_fetch_array($resultBookings, SQLSRV_FETCH_ASSOC)) {

    $hasRows = true;

    echo '<tr>';
    echo '<td>' . $row['destination'] . '</td>';
    echo '<td>' . $row['activity'] . '</td>';
    echo '<td>' . $row['travel_date']->format('Y-m-d') . '</td>';
    echo '<td>₱' . number_format($row['amount'], 2) . '</td>';
    echo '</tr>';
}

if ($hasRows === false) {
    echo '<tr>';
    echo '<td colspan="4" class="text-center">No bookings yet.</td>';
    echo '</tr>';
}
?>

</tbody>
</table>
</div>

</body>
</html>
