<?php
include_once './config/database.php';

$database = new Database();
$db = $database->getConnection();

if ($db) {
    echo "Successfully connected to the database!";
} else {
    echo "Failed to connect.";
}
?>
