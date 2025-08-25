<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'beauty_emporium';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>
