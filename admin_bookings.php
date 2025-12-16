<?php
require 'admin_auth.php';


$sql = "
SELECT 
    b.id,
    u.fullname,
    b.destination,
    b.activity,
    b.travel_date,
    b.amount,
    b.payment_status
FROM bookings b
JOIN users u ON b.user_id = u.id
ORDER BY b.created_at DESC
";

$result = sqlsrv_query($conn, $sql);

if ($result === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin | Booking Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">Booking Management</span>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</nav>

<div class="container mt-5">

<h2 class="mb-4">All Bookings</h2>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>User</th>
    <th>Destination</th>
    <th>Activity</th>
    <th>Date</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) { ?>
<tr>
    <td><?php echo $row['fullname']; ?></td>
    <td><?php echo $row['destination']; ?></td>
    <td><?php echo $row['activity']; ?></td>
    <td><?php echo $row['travel_date']->format('Y-m-d'); ?></td>
    <td>₱<?php echo number_format($row['amount'], 2); ?></td>
    <td><?php echo $row['payment_status']; ?></td>
    <td>
        <a href="delete_booking.php?id=<?php echo $row['id']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Are you sure you want to delete this booking?');">
           Delete
        </a>
    </td>
</tr>
<?php } ?>
</tbody>

</table>

<a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>

</div>

</body>
</html>
