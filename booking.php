<?php
require 'connector.php';


if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Activity</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<link rel="stylesheet" href="bbb.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand">🌍 Vacatinerary</span>
    <div>
        <a href="destinations.php" class="btn btn-outline-light me-2">Destinations</a>
        <a href="view_bookings.php" class="btn btn-outline-light me-2">My Bookings</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</nav>

<div class="container mt-5">
<h3>Book an Activity</h3>

<form method="POST" action="fake_payment.php">


<select id="destination" name="destination" class="form-control mb-3" required onchange="loadActivities()">
<option value="">-- Select Destination --</option>
<option>Boracay</option><option>El Nido</option><option>Cebu</option><option>Bohol</option>
<option>Baguio</option><option>Siargao</option><option>Vigan</option><option>Tagaytay</option>
<option>Sagada</option><option>La Union</option>
<option>Tokyo</option><option>Osaka</option><option>Seoul</option><option>Singapore</option>
<option>Hong Kong</option><option>Paris</option><option>London</option><option>Rome</option>
<option>Bangkok</option><option>Dubai</option>
</select>


<div id="map" class="mb-4 rounded border" style="height:300px;"></div>


<select id="activity" name="activity" class="form-control mb-3" required></select>


<input type="number" name="guests" class="form-control mb-3"
placeholder="Number of Guests" min="1" max="10" required>


<select name="payment_method" class="form-control mb-3" required>
<option value="">-- Select Payment Method --</option>
<option value="GCash">GCash</option>
<option value="PayMaya">PayMaya</option>
<option value="Card">Credit / Debit Card</option>
</select>


<input type="hidden" name="amount" id="amount">


<input type="date" name="travel_date" class="form-control mb-4" required>


<button type="submit" class="btn btn-primary w-100">
Proceed to Payment
</button>

</form>
</div>

<script>

const activities = {
Boracay:[["Island Hopping",1500],["Parasailing",2000]],
"El Nido":[["Lagoon Tour",1800],["Snorkeling",1200]],
Cebu:[["Whale Shark Watching",2500],["Canyoneering",3000]],
Bohol:[["Chocolate Hills",1200],["River Cruise",1000]],
Baguio:[["City Tour",800],["Food Trip",700]],
Siargao:[["Surf Lessons",2000],["Island Hopping",1500]],
Vigan:[["Heritage Walk",900],["Calesa Ride",600]],
Tagaytay:[["Sightseeing",700],["Food Crawl",800]],
Sagada:[["Cave Tour",1500],["Hiking",1200]],
"La Union":[["Surf Lessons",1800],["Beach Tour",1000]],
Tokyo:[["Disneyland",3500],["City Tour",2500]],
Osaka:[["Universal Studios",4000],["Food Tour",2200]],
Seoul:[["Palace Tour",2000],["Shopping",1800]],
Singapore:[["Universal Studios",4200],["City Tour",3000]],
"Hong Kong":[["Disneyland",4500],["City Tour",2800]],
Paris:[["Museum Tour",3200],["City Walk",2500]],
London:[["Historical Tour",3000],["Museum Pass",2800]],
Rome:[["Walking Tour",2600],["Colosseum",3500]],
Bangkok:[["Temple Tour",2000],["Food Crawl",1800]],
Dubai:[["Desert Safari",5000],["City Tour",3500]]
};


const destinationCoords = {
Boracay:[11.9674,121.9248],
"El Nido":[11.2027,119.4161],
Cebu:[10.3157,123.8854],
Bohol:[9.85,124.1435],
Baguio:[16.4023,120.596],
Siargao:[9.854,126.0388],
Vigan:[17.5747,120.3869],
Tagaytay:[14.1153,120.9621],
Sagada:[17.0843,120.9027],
"La Union":[16.6159,120.3166],
Tokyo:[35.6762,139.6503],
Osaka:[34.6937,135.5023],
Seoul:[37.5665,126.978],
Singapore:[1.3521,103.8198],
"Hong Kong":[22.3193,114.1694],
Paris:[48.8566,2.3522],
London:[51.5074,-0.1278],
Rome:[41.9028,12.4964],
Bangkok:[13.7563,100.5018],
Dubai:[25.2048,55.2708]
};


let map = L.map('map').setView([12.8797,121.7740],5);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
attribution:'© OpenStreetMap'
}).addTo(map);

let marker;


function loadActivities() {
    const d = document.getElementById("destination").value;
    const a = document.getElementById("activity");
    const amountInput = document.getElementById("amount");

    a.innerHTML = "";

    if (!activities[d]) {
        return;
    }

    activities[d].forEach(function(x, index) {
        let o = document.createElement("option");
        o.value = x[0] + "|" + x[1];
        o.text = x[0] + " – ₱" + x[1];
        a.appendChild(o);

        if (index === 0) {
            amountInput.value = x[1];
        }
    });

    a.onchange = function() {
        amountInput.value = a.value.split("|")[1];
    };

    if (destinationCoords[d]) {
        const coord = destinationCoords[d];
        map.setView(coord, 12);

        if (marker) {
            marker.setLatLng(coord);
        } else {
            marker = L.marker(coord).addTo(map);
        }

        marker.bindPopup("<b>" + d + "</b>").openPopup();
    }
}
</script>

</body>
</html>
