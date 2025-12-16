<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🌍 Vacatinerary | Destinations</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="bbb.css">


<link
  rel="stylesheet"
  href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="proj.php">🌍 Vacatinerary</a>
    <div>
      <a href="proj.php" class="btn btn-outline-light me-1">Home</a>
      <a href="destinations.php" class="btn btn-outline-light me-1 active">Destinations</a>
      <a href="booking.php" class="btn btn-outline-light">Book</a>
    </div>
  </div>
</nav>

<div class="container mt-4 text-center">
  <h1>Explore Destinations</h1>
  <p>Local and international destinations with activities and tours</p>
</div>


<div class="container my-4">
  <div id="map" style="height:400px;" class="rounded border"></div>
</div>

<div class="container mt-5">

<h2 class="mb-4">🇵🇭 Local Destinations (Philippines)</h2>
<div class="row">

<?php
$local = [
["Boracay","boracay.jpg","White sand beaches.","Island hopping, parasailing",11.9674,121.9248],
["El Nido","elnido.jpg","Limestone cliffs and lagoons.","Lagoon tours, snorkeling",11.2027,119.4161],
["Cebu","cebu.jpg","Beaches and adventure.","Whale shark watching",10.3157,123.8854],
["Bohol","bohol.jpg","Natural attractions.","Chocolate Hills tour",9.85,124.1435],
["Baguio","baguio.jpg","Cool climate city.","City tours",16.4023,120.596],
["Siargao","siargao.jpg","Surfing island.","Surfing",9.854,126.0388],
["Vigan","vigan.jpg","Heritage city.","Walking tours",17.5747,120.3869],
["Tagaytay","tagaytay.jpg","Scenic views.","Sightseeing",14.1153,120.9621],
["Sagada","sagada.jpg","Mountain culture.","Cave exploration",17.0843,120.9027],
["La Union","launion.jpg","Surf destination.","Surf lessons",16.6159,120.3166]
];

foreach ($local as $d) {
echo "
<div class='col-md-4 mb-4 d-flex'>
  <div class='card destination-card w-100'>
    <img src='images/$d[1]' class='card-img-top'>
    <div class='card-body'>
      <h5>$d[0]</h5>
      <p>$d[2]</p>
      <p><strong>Activities:</strong> $d[3]</p>
      <button class='btn btn-outline-primary w-100 mb-2'
        onclick='focusMap($d[4], $d[5], \"$d[0]\")'>
        View on Map
      </button>
      <a href='booking.php?dest=$d[0]' class='btn btn-primary w-100'>Book Activity</a>
    </div>
  </div>
</div>";
}
?>

</div>

<hr class="my-5">

<h2 class="mb-4">🌍 International Destinations</h2>
<div class="row">

<?php
$intl = [
["Tokyo, Japan","tokyo.jpg","Modern city.","Disneyland, city tours",35.6762,139.6503],
["Osaka, Japan","osaka.jpg","Food capital.","Universal Studios",34.6937,135.5023],
["Seoul, Korea","seoul.jpg","Historic palaces.","Cultural tours",37.5665,126.978],
["Singapore","singapore.jpg","Clean modern city.","Universal Studios",1.3521,103.8198],
["Hong Kong","hongkong.jpg","Theme parks.","Disneyland",22.3193,114.1694],
["Paris, France","paris.jpg","Art and culture.","Museums",48.8566,2.3522],
["London, UK","london.jpg","Historic landmarks.","City tours",51.5074,-0.1278],
["Rome, Italy","rome.jpg","Ancient ruins.","Walking tours",41.9028,12.4964],
["Bangkok, Thailand","bangkok.jpg","Street life.","Temple tours",13.7563,100.5018],
["Dubai, UAE","dubai.jpg","Luxury city.","Desert safari",25.2048,55.2708]
];

foreach ($intl as $d) {
echo "
<div class='col-md-4 mb-4 d-flex'>
  <div class='card destination-card w-100'>
    <img src='images/$d[1]' class='card-img-top'>
    <div class='card-body'>
      <h5>$d[0]</h5>
      <p>$d[2]</p>
      <p><strong>Activities:</strong> $d[3]</p>
      <button class='btn btn-outline-primary w-100 mb-2'
        onclick='focusMap($d[4], $d[5], \"$d[0]\")'>
        View on Map
      </button>
      <a href='booking.php?dest=$d[0]' class='btn btn-primary w-100'>Book Activity</a>
    </div>
  </div>
</div>";
}
?>

</div>
</div>

<script>
let map = L.map('map').setView([12.8797,121.7740],5);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
  attribution:'© OpenStreetMap'
}).addTo(map);

let marker;

function focusMap(lat, lng, name) {
  map.setView([lat, lng], 12);
  if(marker) marker.setLatLng([lat, lng]);
  else marker = L.marker([lat, lng]).addTo(map);
  marker.bindPopup("<b>"+name+"</b>").openPopup();
}
</script>

</body>
</html>
