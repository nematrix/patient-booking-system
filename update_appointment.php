<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$status = $_GET['status'];

$conn->query("UPDATE appointments SET status='$status' WHERE id=$id");

header("Location: manage_appointments.php");
exit();
