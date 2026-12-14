<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// $servername = "193.203.184.157";
// $username = "u963976170_cms_user";
// $password = "6Gz@MjmbPq0Ua";
// $database ="storeto_ae";

$servername = "localhost";
$username = "root";
$password = "";
$database ="storeto_ae";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
