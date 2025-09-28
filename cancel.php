<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "patient") {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$sql = "UPDATE appointments SET status='cancelled' WHERE id=$id AND patient_id={$_SESSION['id']}";

if ($conn->query($sql)) {
    header("Location: patient_dashboard.php");
} else {
    echo "Error cancelling appointment.";
}
?>
