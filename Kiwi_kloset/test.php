<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "kiwi_kloset";
$port = 3307;

$con = mysqli_connect($server, $username, $password, $database, $port);

if (!$con) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

echo "✅ Connection successful!";
?>