<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "patient") {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['id'];
$doctor_id = $_POST['doctor_id'];
$date = $_POST['appointment_date'];
$time = $_POST['appointment_time'];

// Check if doctor already booked at same date/time
$check = "SELECT * FROM appointments WHERE doctor_id=$doctor_id AND appointment_date='$date' AND appointment_time='$time' AND status='booked'";
$result = $conn->query($check);

if ($result->num_rows > 0) {
    echo "Sorry, doctor is already booked at this time. <a href='book.php'>Try another slot</a>";
} else {
    $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time) 
            VALUES ($patient_id, $doctor_id, '$date', '$time')";
    if ($conn->query($sql)) {
        header("Location: patient_dashboard.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
