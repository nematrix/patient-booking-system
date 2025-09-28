<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

// Fetch all patients
$patients = $conn->query("SELECT * FROM patients");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Patients</title>
<style>
body { font-family: Arial; background:#f4f8fc; margin:0; padding:0; }
header { background: linear-gradient(135deg,#6a11cb,#2575fc); color:white; padding:20px; text-align:center; }
.container { width:90%; margin:20px auto; }
table { width:100%; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
th, td { padding:12px; text-align:center; }
th { background:#2575fc; color:white; }
tr:nth-child(even) { background:#f9f9f9; }
tr:hover { background:#eef4ff; }
a.delete { background:#ff4d4d; padding:6px 10px; border-radius:6px; text-decoration:none; color:white; }
</style>
</head>
<body>

<header>
    <h1>Manage Patients</h1>
</header>

<div class="container">
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th>
        </tr>
        <?php while($row = $patients->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td>
                <a href="delete_patient.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this patient?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
