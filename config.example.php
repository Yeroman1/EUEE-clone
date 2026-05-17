<?php
// Example Configuration File
// Rename this file to `connect.php` and place it in the `includes/` directory.
// Replace the placeholders below with your actual database credentials.

$host="your_database_host"; // e.g., "localhost"
$user="your_database_username"; // e.g., "root"
$pass="your_database_password"; // e.g., ""
$db="your_database_name"; // e.g., "stud"

$conn=new mysqli($host,$user,$pass,$db);

if($conn->connect_error){
    echo "Failed to connect DB: " . $conn->connect_error;
}
?>
