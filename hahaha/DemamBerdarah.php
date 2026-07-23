<?php
$conn = mysqli_connect("localhost", "root", "", "nyeni_backend");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>