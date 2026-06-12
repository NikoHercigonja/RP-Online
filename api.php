<?php
$url = "https://api.open-meteo.com/v1/forecast?latitude=45.815&longitude=15.9819&current_weather=true";

$response = @file_get_contents($url);
$data = $response ? json_decode($response, true) : null;

$temperature = $data["current_weather"]["temperature"] ?? "N/A";
$windspeed = $data["current_weather"]["windspeed"] ?? "N/A";
?>

<div class="container">
    <section class="weather-box">
        <h2>Vrijeme u Zagrebu</h2>
        <p>Temperatura: <?php echo htmlspecialchars($temperature); ?> °C</p>
        <p>Vjetar: <?php echo htmlspecialchars($windspeed); ?> km/h</p>
    </section>
</div>