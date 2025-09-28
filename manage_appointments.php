<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

// Fetch all appointments
$appointments = $conn->query("
    SELECT a.id, p.name AS patient, d.name AS doctor, a.appointment_date, a.appointment_time, a.status 
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN doctors d ON a.doctor_id = d.id
    ORDER BY a.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Appointments</title>
<style>
body { font-family: Arial; background:#f4f8fc; margin:0; padding:0; }
header { background: linear-gradient(135deg,#6a11cb,#2575fc); color:white; padding:20px; text-align:center; }
.container { width:90%; margin:20px auto; }
table { width:100%; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
th, td { padding:12px; text-align:center; }
th { background:#2575fc; color:white; }
tr:nth-child(even) { background:#f9f9f9; }
tr:hover { background:#eef4ff; }
a.approve { background:#28a745; padding:6px 10px; border-radius:6px; text-decoration:none; color:white; }
a.cancel { background:#ff4d4d; padding:6px 10px; border-radius:6px; text-decoration:none; color:white; }
</style>
</head>
<body>

<header>
    <h1>Manage Appointments</h1>
</header>

<div class="container">
    <table>
        <tr>
            <th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th>
        </tr>
        <?php while($row = $appointments->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['patient'] ?></td>
            <td><?= $row['doctor'] ?></td>
            <td><?= $row['appointment_date'] ?></td>
            <td><?= $row['appointment_time'] ?></td>
            <td><?= ucfirst($row['status']) ?></td>
            <td>
                <a href="update_appointment.php?id=<?= $row['id'] ?>&status=approved" class="approve">Approve</a>
                <a href="update_appointment.php?id=<?= $row['id'] ?>&status=cancelled" class="cancel">Cancel</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
