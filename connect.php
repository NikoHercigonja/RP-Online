<?php
$dbc = mysqli_connect("localhost", "root", "", "rp_online", 3307);

if (!$dbc) {
    die("Greška pri spajanju na bazu: " . mysqli_connect_error());
}

mysqli_set_charset($dbc, "utf8mb4");
?>