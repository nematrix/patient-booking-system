<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$doctor = $conn->query("SELECT * FROM doctors WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $specialty = $_POST['specialty'];

    $sql = "UPDATE doctors SET name='$name', email='$email', specialty='$specialty' WHERE id=$id";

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
<title>Edit Doctor</title>
<style>
body { font-family: Arial; background:#f4f8fc; }
form { width:400px; margin:50px auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
input { width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc; }
button { width:100%; padding:12px; background:#28a745; color:white; border:none; border-radius:6px; }
button:hover { background:#1e7e34; }
</style>
</head>
<body>
<form method="POST">
    <h2>Edit Doctor</h2>
    <input type="text" name="name" value="<?= $doctor['name'] ?>" required>
    <input type="email" name="email" value="<?= $doctor['email'] ?>" required>
    <input type="text" name="specialty" value="<?= $doctor['specialty'] ?>" required>
    <button type="submit">Update</button>
</form>
</body>
</html>
