<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Medicare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #f0f4f8, #dfefff);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
            width: 90%;
        }

        h2 {
            margin-bottom: 20px;
            color: #0a4b78;
        }

        a.button {
            display: block;
            margin: 10px 0;
            padding: 12px;
            background-color: #0a4b78;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }

        a.button:hover {
            background-color: #0561a5;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
        <a href="appointment.php" class="button">Book Appointment</a>
        <a href="my_appointments.php" class="button">My Appointments</a>
        <a href="logout.php" class="button">Logout</a>
    </div>

</body>
</html>
