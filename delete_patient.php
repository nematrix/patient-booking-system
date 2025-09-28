<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$conn->query("DELETE FROM patients WHERE id=$id");

header("Location: manage_patients.php");
exit();
