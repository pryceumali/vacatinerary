<?php
require 'connector.php';


if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Missing booking data.");
}


$user_id = $_SESSION['user_id'];

$destination = '';
$activity = '';
$guests = 0;
$travel_date = '';
$amount = 0;
$payment_method = '';

if (!empty($_POST['destination'])) {
    $destination = $_POST['destination'];
}

if (!empty($_POST['activity'])) {
    $activity = $_POST['activity'];
}

if (!empty($_POST['guests'])) {
    $guests = (int) $_POST['guests'];
}

if (!empty($_POST['travel_date'])) {
    $travel_date = $_POST['travel_date'];
}

if (!empty($_POST['amount'])) {
    $amount = (float) $_POST['amount'];
}

if (!empty($_POST['payment_method'])) {
    $payment_method = $_POST['payment_method'];
}


if ($destination === '' || $activity === '' || $guests <= 0 || $travel_date === '' || $amount <= 0 || $payment_method === '') {
    die("Missing booking data.");
}


$sqlInsert = "
INSERT INTO bookings
(user_id, destination, activity, guests, amount, travel_date, payment_method, payment_status)
VALUES (
    $user_id,
    '$destination',
    '$activity',
    $guests,
    $amount,
    '$travel_date',
    '$payment_method',
    'Paid'
)
";

$resultInsert = sqlsrv_query($conn, $sqlInsert);

if ($resultInsert === false) {
    die(print_r(sqlsrv_errors(), true));
}


header("Location: view_bookings.php");
exit;
