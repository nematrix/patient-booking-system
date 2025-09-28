<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

// Fetch all doctors
$doctors = $conn->query("SELECT * FROM doctors");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Doctors</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { font-family: Arial, sans-serif; background: #f4f8fc; margin:0; padding:0; }
header { background: linear-gradient(135deg,#6a11cb,#2575fc); color:white; padding:20px; text-align:center; }
.container { width:90%; margin:20px auto; }
table { width:100%; border-collapse: collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
th, td { padding:12px; text-align:center; }
th { background:#2575fc; color:white; }
tr:nth-child(even) { background:#f9f9f9; }
tr:hover { background:#eef4ff; }
a.btn { padding:8px 12px; border-radius:6px; text-decoration:none; color:white; }
.edit { background:#28a745; }
.delete { background:#ff4d4d; }
.add { display:inline-block; margin-bottom:15px; background:#2575fc; padding:10px; }
</style>
</head>
<body>

<header>
    <h1>Manage Doctors</h1>
</header>

<div class="container">
    <a href="add_doctor.php" class="btn add"><i class="fa fa-plus"></i> Add Doctor</a>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Specialty</th><th>Actions</th>
        </tr>
        <?php while($row = $doctors->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['specialty'] ?></td>
            <td>
                <a href="edit_doctor.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
                <a href="delete_doctor.php?id=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
