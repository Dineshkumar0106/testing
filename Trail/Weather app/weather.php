<?php
session_start();

if (!isset($_SESSION['uname'])) {
    header("Location: ../index.php");
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather app</title>
    <link rel="stylesheet" href="weather.css">
    <!-- <link rel="icon" type="image/x-icon" href="weather.jpg"> -->
    <link rel="shortcut icon" href="image/weather.jpg" type="image/x-icon">
</head>
<body>
    
    <h2 class="head">Weather app</h2>
    <div class="logout"><a href="/TRAIL/logout.php" class="log">Logout</a></div>
    <div class="card">
    <div class="search">
        <input type="text" name="" class="city-name" placeholder="Enter your city name">
        <button type="submit" class="search-icon"><img src="image/search icon.png" alt="" class="search-img"></button>
    </div>
    <div class="error"><p>Invalid city name</p></div>
    <div class="weather">
        <p class="pd">Date</p><br><p class="pdate"></p>
        <p class="pt">Time</p><br><p class="ptime"></p>
        <img src="image/clear.png" class="weather-icon">
        <div class="temp">0 c</div>
        <div class="city">abc</div>
        <div class="details">
            <div class="col">
                <img src="image/humidity.png" alt="">
                <div>
                    <p class="humidity">0%</p>
                    <p>Humidity</p>
                </div>
                <img src="image/wind.png" alt="" class="">
                <div class="">
                    <p class="wind">50km/hr</p>
                    <p>Wind</p>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script src="weather.js"></script>
</body>
</html>