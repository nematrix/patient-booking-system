<?php
session_start();
include("db.php");
if (!isset($_SESSION['id']) || $_SESSION['role'] != "doctor") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Doctor Dashboard</title>
<style>
body { font-family: Arial, sans-serif; background: #f0f8ff; padding: 20px; }

/* Header */
header { display: flex; justify-content: space-between; align-items: center; background: linear-gradient(135deg,#2575fc,#6a11cb); color: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
header h2 { font-size: 24px; }
header a { color: #fff; text-decoration: none; font-weight: bold; transition: 0.3s; }
header a:hover { text-decoration: underline; }

/* Table */
table { width: 100%; border-collapse: collapse; margin-top: 20px; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
th, td { padding: 12px; text-align: center; background: #fff; transition: 0.3s; }
th { background: #2575fc; color: #fff; }
tr:nth-child(even) td { background: #f1f1f1; }

/* Hover effect */
tr:hover td { background: linear-gradient(90deg,#6a11cb,#2575fc); color: #fff; transform: scale(1.02); transition: 0.3s; }

/* Status badges */
.status {
    padding: 5px 12px;
    border-radius: 12px;
    color: #fff;
    font-weight: bold;
}
.booked { background: #2575fc; }
.cancelled { background: #ff4d4d; }

/* Responsive table cards */
@media (max-width: 768px) {
    table, thead, tbody, th, td, tr { display: block; }
    th { display: none; }
    td { position: relative; padding-left: 50%; text-align: left; margin-bottom: 15px; }
    td::before { content: attr(data-label); position: absolute; left: 15px; font-weight: bold; }
}
</style>
</head>
<body>

<header>
    <h2>Welcome Dr. <?php echo $_SESSION['name']; ?></h2>
    <a href="logout.php">Logout</a>
</header>

<h3 style="margin-top: 30px; text-align:center; color:#333;">Your Appointments</h3>
<table>
    <thead>
        <tr>
            <th>Patient</th><th>Date</th><th>Time</th><th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $did = $_SESSION['id'];
    $sql = "SELECT a.appointment_date, a.appointment_time, a.status, p.name AS patient
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            WHERE a.doctor_id = $did
            ORDER BY a.appointment_date ASC, a.appointment_time ASC";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $status_class = $row['status'] == 'booked' ? 'booked' : 'cancelled';
            echo "<tr>
                    <td data-label='Patient'>{$row['patient']}</td>
                    <td data-label='Date'>{$row['appointment_date']}</td>
                    <td data-label='Time'>{$row['appointment_time']}</td>
                    <td data-label='Status'><span class='status $status_class'>{$row['status']}</span></td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4' style='text-align:center;'>No appointments yet!</td></tr>";
    }
    ?>
    </tbody>
</table>

<script>
// Fade-in animation for table rows
document.querySelectorAll('tbody tr').forEach((row, index) => {
    row.style.opacity = 0;
    setTimeout(() => { row.style.transition = "0.5s"; row.style.opacity = 1; }, index * 100);
});
</script>

</body>
</html>
