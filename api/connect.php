<?php
// Database connection - keep this file silent (no echo) so header() works in other scripts
$connect = mysqli_connect("localhost", "root", "", "voting");
if (!$connect) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
