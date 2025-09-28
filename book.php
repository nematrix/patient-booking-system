<?php
session_start();
include("db.php");
if (!isset($_SESSION['id']) || $_SESSION['role'] != "patient") {
    header("Location: login.php");
    exit();
}
$doctors = $conn->query("SELECT * FROM doctors");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg,#6a11cb,#2575fc);
        margin: 0;
        padding: 0;
        color: #333;
    }

    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        padding: 20px;
        color: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    header h2 {
        font-size: 22px;
        margin: 0;
    }
    header .btn {
        margin-left: 10px;
        background: #fff;
        color: #2575fc;
        padding: 8px 15px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
    }
    header .btn:hover {
        background: #2575fc;
        color: #fff;
    }

    .form-container {
        max-width: 500px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        animation: fadeIn 1s ease-in-out;
    }

    .form-container h2 {
        text-align: center;
        color: #2575fc;
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin: 10px 0 5px;
        font-weight: bold;
    }
    select, input[type="date"], input[type="time"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        transition: 0.3s;
    }
    select:focus, input:focus {
        border-color: #2575fc;
        outline: none;
        box-shadow: 0 0 6px rgba(37,117,252,0.5);
    }

    button {
        width: 100%;
        padding: 12px;
        background: #2575fc;
        border: none;
        color: #fff;
        font-size: 18px;
        font-weight: bold;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: #6a11cb;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>

<header>
    <h2>📅 Book Appointment</h2>
    <div>
        <a href="patient_dashboard.php" class="btn">🏠 Dashboard</a>
        <a href="logout.php" class="btn">🚪 Logout</a>
    </div>
</header>

<div class="form-container">
    <h2>Fill Appointment Details</h2>
    <form method="POST" action="save_booking.php">
        <label for="doctor">Doctor:</label>
        <select name="doctor_id" id="doctor" required>
            <?php while($d = $doctors->fetch_assoc()) { ?>
                <option value="<?= $d['id'] ?>"><?= $d['name'] ?> (<?= $d['specialty'] ?>)</option>
            <?php } ?>
        </select>

        <label for="date">Date:</label>
        <input type="date" name="appointment_date" id="date" required>

        <label for="time">Time:</label>
        <input type="time" name="appointment_time" id="time" required>

        <button type="submit">✅ Confirm Booking</button>
    </form>
</div>

</body>
</html>
