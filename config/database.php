<?php
$conn = mysqli_connect("localhost", "root", "", "diy_ecommerce");
if (!$conn) {
    die("Database error: " . mysqli_connect_error());
}
