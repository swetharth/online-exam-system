


<?php
// Sample database configuration for GitHub.
// Enter your own credentials to run this project.

$connection = new mysqli(
    'YOUR_DATABASE_HOST',
    'YOUR_DATABASE_USER',
    'YOUR_DATABASE_PASSWORD',
    'YOUR_DATABASE_NAME'
);

if ($connection->connect_error) {
    die("Database connection failed.");
}
?>