<?php
session_start();
include("db.php");
if (!isset($_SESSION['id']) || $_SESSION['role'] != "patient") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Dashboard</title>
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

    h3 {
        margin-top: 30px;
        text-align: center;
        color: #fff;
        font-size: 24px;
    }

    .table-container {
        margin: 20px auto;
        width: 90%;
        max-width: 1000px;
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        animation: fadeIn 1s ease-in-out;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 12px;
        text-align: center;
    }
    th {
        background: #2575fc;
        color: #fff;
        font-size: 16px;
    }
    tr:nth-child(even) td {
        background: #f9f9f9;
    }
    tr:hover td {
        background: linear-gradient(90deg,#6a11cb,#2575fc);
        color: #fff;
        transform: scale(1.02);
        transition: 0.3s;
    }
    .btn-action {
        background: #ff4d4d;
        color: #fff;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.3s;
    }
    .btn-action:hover {
        background: #cc0000;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        table, thead, tbody, th, td, tr { display: block; }
        th { display: none; }
        td {
            position: relative;
            padding-left: 50%;
            text-align: left;
        }
        td::before {
            content: attr(data-label);
            position: absolute;
            left: 15px;
            font-weight: bold;
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>

<header>
    <h2>👋 Welcome, <?php echo $_SESSION['name']; ?></h2>
    <div>
        <a href="book.php" class="btn">➕ Book Appointment</a>
        <a href="logout.php" class="btn">🚪 Logout</a>
    </div>
</header>

<h3>Your Appointments</h3>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Doctor</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $pid = $_SESSION['id'];
        $sql = "SELECT a.id, d.name AS doctor, a.appointment_date, a.appointment_time, a.status
                FROM appointments a
                JOIN doctors d ON a.doctor_id = d.id
                WHERE a.patient_id = $pid
                ORDER BY a.appointment_date ASC, a.appointment_time ASC";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td data-label='Doctor'>{$row['doctor']}</td>
                        <td data-label='Date'>{$row['appointment_date']}</td>
                        <td data-label='Time'>{$row['appointment_time']}</td>
                        <td data-label='Status'>{$row['status']}</td>
                        <td data-label='Action'><a href='cancel.php?id={$row['id']}' class='btn-action'>Cancel</a></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>✨ No appointments yet! ✨</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

</body>
</html>
