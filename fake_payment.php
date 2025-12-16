<?php
require 'connector.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Missing payment data.");
}


$destination = '';
$activityRaw = '';
$guests = 0;
$travel_date = '';
$payment_method = '';

if (!empty($_POST['destination'])) {
    $destination = $_POST['destination'];
}

if (!empty($_POST['activity'])) {
    $activityRaw = $_POST['activity'];
}

if (!empty($_POST['guests'])) {
    $guests = (int) $_POST['guests'];
}

if (!empty($_POST['travel_date'])) {
    $travel_date = $_POST['travel_date'];
}

if (!empty($_POST['payment_method'])) {
    $payment_method = $_POST['payment_method'];
}


if ($destination === '' || $activityRaw === '' || $guests <= 0 || $travel_date === '') {
    die("Missing payment data.");
}


$activityParts = explode('|', $activityRaw);
$activity = $activityParts[0];
$price = (float) $activityParts[1];


$total = $price * $guests;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Confirmation</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="bbb.css">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 shadow">

<h3 class="text-center mb-4">Payment Confirmation</h3>

<p><strong>Destination:</strong> <?php echo $destination; ?></p>
<p><strong>Activity:</strong> <?php echo $activity; ?></p>
<p><strong>Guests:</strong> <?php echo $guests; ?></p>
<p><strong>Date:</strong> <?php echo $travel_date; ?></p>

<p class="fw-bold text-success">
Total Amount: ₱<?php echo number_format($total, 2); ?>
</p>

<hr>

<form method="POST" action="save_booking.php">


<input type="hidden" name="destination" value="<?php echo $destination; ?>">
<input type="hidden" name="activity" value="<?php echo $activity; ?>">
<input type="hidden" name="guests" value="<?php echo $guests; ?>">
<input type="hidden" name="travel_date" value="<?php echo $travel_date; ?>">
<input type="hidden" name="amount" value="<?php echo $total; ?>">
<input type="hidden" name="payment_method" value="<?php echo $payment_method; ?>">

<button class="btn btn-success w-100">
Pay & Confirm Booking
</button>
</form>

<p class="text-muted text-center mt-3">
* Simulated payment for academic purposes
</p>

</div>
</div>

</body>
</html>
