<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$serverName = "26.225.109.220";
$database = "coffee_inventory";
$username = "";          
$password = ""; 

try {
    $conn = new PDO("sqlsrv:Server=$serverName;Database=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to SQL Server successfully!";
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
