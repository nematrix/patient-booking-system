<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; 
    $phone = isset($_POST['phone']) ? $_POST['phone'] : null;
    $specialty = isset($_POST['specialty']) ? $_POST['specialty'] : null;

    if ($role == "patient") {
        $check = "SELECT * FROM patients WHERE email='$email'";
        $res = $conn->query($check);
        if ($res->num_rows > 0) {
            $error = "⚠️ Email already registered! Please login.";
        } else {
            $sql = "INSERT INTO patients (name, email, password, phone) 
                    VALUES ('$name', '$email', '$password', '$phone')";
            if ($conn->query($sql)) {
                $success = "✅ Registration successful! <a href='login.php'>Login here</a>";
            } else {
                $error = "❌ Error: " . $conn->error;
            }
        }
    } else {
        $check = "SELECT * FROM doctors WHERE email='$email'";
        $res = $conn->query($check);
        if ($res->num_rows > 0) {
            $error = "⚠️ Email already registered! Please login.";
        } else {
            $sql = "INSERT INTO doctors (name, specialty, email, password) 
                    VALUES ('$name', '$specialty', '$email', '$password')";
            if ($conn->query($sql)) {
                $success = "✅ Registration successful! <a href='login.php'>Login here</a>";
            } else {
                $error = "❌ Error: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .register-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        button {
            background: #2575fc;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s;
        }
        button:hover {
            background: #6a11cb;
        }
        .message {
            margin: 10px 0;
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
            text-align: center;
            animation: fadeIn 0.5s;
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    </style>
    <script>
        function toggleFields() {
            let role = document.getElementById("role").value;
            document.getElementById("patientFields").style.display = (role === "patient") ? "block" : "none";
            document.getElementById("doctorFields").style.display = (role === "doctor") ? "block" : "none";
        }

        function validateForm() {
            let name = document.forms["regForm"]["name"].value.trim();
            let email = document.forms["regForm"]["email"].value.trim();
            let password = document.forms["regForm"]["password"].value;
            let role = document.forms["regForm"]["role"].value;
            let phone = document.forms["regForm"]["phone"] ? document.forms["regForm"]["phone"].value.trim() : "";
            let specialty = document.forms["regForm"]["specialty"] ? document.forms["regForm"]["specialty"].value.trim() : "";

            if (name.length < 3) { alert("Name must be at least 3 characters."); return false; }
            let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if (!email.match(emailPattern)) { alert("Please enter a valid email address."); return false; }
            if (password.length < 6) { alert("Password must be at least 6 characters."); return false; }
            if (role === "patient" && phone !== "") {
                let phonePattern = /^[0-9]{9,15}$/;
                if (!phone.match(phonePattern)) { alert("Phone must contain only digits (9–15 numbers)."); return false; }
            }
            if (role === "doctor" && specialty.length < 3) { alert("Please enter a valid specialty."); return false; }
            return true;
        }

        // Auto hide messages after 5 seconds
        window.onload = function() {
            let msg = document.getElementById("msg");
            if (msg) {
                setTimeout(() => {
                    msg.style.animation = "fadeOut 1s forwards";
                }, 4000); // start fading after 4s
                setTimeout(() => {
                    msg.style.display = "none";
                }, 5000); // completely gone after 5s
            }
        }
    </script>
</head>
<body>
    <div class="register-box">
        <h2>Create Account</h2>

        <?php if(isset($success)) echo "<div id='msg' class='message success'>$success</div>"; ?>
        <?php if(isset($error)) echo "<div id='msg' class='message error'>$error</div>"; ?>

        <form name="regForm" method="POST" onsubmit="return validateForm()">
            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="role" id="role" onchange="toggleFields()" required>
                <option value="patient">Patient</option>
                <option value="doctor">Doctor</option>
            </select>

            <!-- Patient fields -->
            <div id="patientFields">
                <label>Phone:</label>
                <input type="text" name="phone">
            </div>

            <!-- Doctor fields -->
            <div id="doctorFields" style="display:none;">
                <label>Specialty:</label>
                <input type="text" name="specialty">
            </div>

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
