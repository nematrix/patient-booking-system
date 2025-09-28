<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check admin
    $admin = $conn->query("SELECT * FROM admins WHERE email='$email' AND password='$password'");
    if ($admin->num_rows == 1) {
        $row = $admin->fetch_assoc();
        $_SESSION['id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = "admin";
        header("Location: admin_dashboard.php");
        exit();
    }

    // Check doctor
    $doctor = $conn->query("SELECT * FROM doctors WHERE email='$email' AND password='$password'");
    if ($doctor->num_rows == 1) {
        $row = $doctor->fetch_assoc();
        $_SESSION['id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = "doctor";
        header("Location: doctor_dashboard.php");
        exit();
    }

    // Check patient
    $patient = $conn->query("SELECT * FROM patients WHERE email='$email' AND password='$password'");
    if ($patient->num_rows == 1) {
        $row = $patient->fetch_assoc();
        $_SESSION['id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = "patient";
        header("Location: patient_dashboard.php");
        exit();
    }

    // If no match
    $error = "Invalid login details!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f8fc; display: flex; justify-content: center; align-items: center; height: 100vh; }
form { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 300px; }
h2 { text-align: center; color: #2575fc; }
label { display: block; margin-top: 10px; font-weight: bold; }
input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 8px; }
button { margin-top: 20px; width: 100%; padding: 12px; background: #2575fc; border: none; color: white; border-radius: 8px; font-size: 16px; cursor: pointer; }
button:hover { background: #6a11cb; }
.error { background: #ffdddd; padding: 10px; margin-top: 15px; border-left: 4px solid red; color: red; border-radius: 5px; animation: fadeOut 3s forwards; }
@keyframes fadeOut { 0% {opacity: 1;} 80% {opacity: 1;} 100% {opacity: 0; display: none;} }
</style>
</head>
<body>
    <form method="POST">
        <h2>Login</h2>
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
    </form>
</body>
</html>
