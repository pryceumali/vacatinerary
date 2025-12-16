<?php
require 'connector.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🌍 Vacatinerary | Home</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="bbb.css">
</head>

<body>


<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="proj.php">🌍 Vacatinerary</a>
        <div>
            <a href="proj.php" class="btn btn-outline-light me-1">Home</a>
            <a href="destinations.php" class="btn btn-outline-light me-1">Destinations</a>

<?php
if (empty($_SESSION['user_id'])) {
    echo '<a href="login.php" class="btn btn-outline-light me-1">Login</a>';
    echo '<a href="register.php" class="btn btn-outline-light">Register</a>';
} else {
    echo '<a href="booking.php" class="btn btn-outline-light me-1">Book</a>';
    echo '<a href="view_bookings.php" class="btn btn-outline-light me-1">My Bookings</a>';
    echo '<a href="logout.php" class="btn btn-danger">Logout</a>';
}
?>

        </div>
    </div>
</nav>


<div class="hero-section">
    <div class="hero-overlay">
        <h1>Plan Your Perfect Vacation Itinerary</h1>
        <p>Discover activities, attractions, and unforgettable tours worldwide</p>
        <a href="destinations.php" class="btn btn-warning mt-3">
            Explore Destinations
        </a>
    </div>
</div>


<div class="features-section">
    <div class="container py-5">
        <div class="row text-center">

            <div class="col-md-6 mb-4">
                <div class="feature-card">
                    🎟 Activities & Attractions
                    <p class="mt-2">
                        Theme parks, museums, adventure spots
                    </p>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="feature-card">
                    🗺 Tours & Experiences
                    <p class="mt-2">
                        Guided tours and local experiences
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>


<div class="container py-5">
    <h3 class="mb-3">🌦 Travel Info</h3>

    <input type="text" id="city" class="form-control mb-2"
           placeholder="Enter city (e.g. Tokyo, Paris, Cebu)">

    <button class="btn btn-primary" onclick="searchDestination()">
        Check Travel Info
    </button>

    <p id="weather"></p>
    <p id="country"></p>
    <p id="currency"></p>

    <div class="mt-3">
        <label class="form-label fw-semibold">USD to Local Currency</label>

        <div class="input-group mb-2">
            <input type="number" id="usdAmount" class="form-control"
                   placeholder="Enter USD amount" value="1" min="1">
            <button class="btn btn-success" onclick="convertCurrency()">
                Convert
            </button>
        </div>

        <p id="conversionResult" class="fw-semibold"></p>
    </div>
</div>


<footer>
    🌍 Vacatinerary © 2025
</footer>

<script src="aaa.js"></script>
</body>
</html>
