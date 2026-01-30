<?php

session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$recordId = $_GET['id'];

$host = "localhost";
$username = "root";
$password = "";
$database = "ss_form";

$conn = new mysqli($host, $username, $password, $database);

if($conn->connect_error) {
  die("Connection Failed: " . $conn->connect_error);
}

$query = "DELETE FROM personal_infos WHERE id = " . $recordId;
$stmt = $conn->prepare($query);

$stmt->execute();
$_SESSION['successMessage'] = "Record successfully deleted!";
$stmt->close();
header('Location: ../index.php');
 
