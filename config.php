<?php
ob_start();
session_start();// Start the session
$servername = "localhost";//hosting01.muverity.net //127.0.0.1
$username = "hotelsaco_salafiya_user";
$password = "W@8(]RXj4eY+";
$dbname = "hotelsaco_salafiya_campus";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error)
{
  die("Connection failed: " . $conn->connect_error);
}
else
{
	//echo "connected";
}
?>