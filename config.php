
<?php
$servername = "localhost";
$username = "pizza_industriuser";
$password = "BTd@Cf+Tg_TF";
$dbname = "pizza_industri";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
