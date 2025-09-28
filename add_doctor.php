<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $specialty = $_POST['specialty'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO doctors (name, email, specialty, password) 
            VALUES ('$name', '$email', '$specialty', '$password')";

    if ($conn->query($sql)) {
        header("Location: manage_doctors.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Doctor</title>
<style>
body { font-family: Arial; background:#f4f8fc; }
form { width:400px; margin:50px auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
input, select { width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc; }
button { width:100%; padding:12px; background:#2575fc; color:white; border:none; border-radius:6px; }
button:hover { background:#1b5dd8; }
</style>
</head>
<body>
<form method="POST">
    <h2>Add Doctor</h2>
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="specialty" placeholder="Specialty" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Add Doctor</button>
</form>
</body>
</html>
