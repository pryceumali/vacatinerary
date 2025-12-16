<?php
require 'admin_auth.php';


$sqlCount = "SELECT COUNT(*) AS total FROM bookings";
$resultCount = sqlsrv_query($conn, $sqlCount);

if ($resultCount === false) {
    die(print_r(sqlsrv_errors(), true));
}

$data = sqlsrv_fetch_array($resultCount, SQLSRV_FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand">Admin Dashboard</span>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</nav>

<div class="container mt-5">

<div class="card p-4 mb-4 shadow">
    <h5>Total Bookings</h5>
    <h2><?php echo $data['total']; ?></h2>
</div>

<a href="admin_bookings.php" class="btn btn-primary">Manage Bookings</a>

</div>

</body>
</html>
