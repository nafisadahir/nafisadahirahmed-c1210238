<?php
$conn = mysqli_connect("localhost", "root", "", "php_crud");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Ensure `phone` column exists (safe to run repeatedly on MySQL 8+)
@mysqli_query($conn, "ALTER TABLE users ADD COLUMN IF NOT EXISTS phone VARCHAR(30) NULL");
?>
