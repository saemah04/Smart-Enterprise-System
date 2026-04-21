<?php
$conn = mysqli_connect("localhost", "root", "", "smart_enterprise");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>