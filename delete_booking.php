<?php
require 'admin_auth.php';


if (empty($_GET['id'])) {
    header("Location: admin_bookings.php");
    exit;
}

$bookingId = (int) $_GET['id'];


$sqlDelete = "DELETE FROM bookings WHERE id = ?";
$resultDelete = sqlsrv_query($conn, $sqlDelete, array($bookingId));

if ($resultDelete === false) {
    die(print_r(sqlsrv_errors(), true));
}


header("Location: admin_bookings.php");
exit;
