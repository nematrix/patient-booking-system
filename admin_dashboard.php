<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

$current_id = $_SESSION['id'];

// Counts
$doctors = $conn->query("SELECT COUNT(*) AS total FROM doctors")->fetch_assoc()['total'];
$patients = $conn->query("SELECT COUNT(*) AS total FROM patients")->fetch_assoc()['total'];
$appointments = $conn->query("SELECT COUNT(*) AS total FROM appointments")->fetch_assoc()['total'];

// Latest 5 bookings
$latest = $conn->query("
    SELECT a.id, p.name AS patient, d.name AS doctor, a.appointment_date, a.appointment_time, a.status 
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN doctors d ON a.doctor_id = d.id
    ORDER BY a.id DESC LIMIT 5
");

// Doctors list for chat
$doctor_list = $conn->query("SELECT id, name, is_online FROM doctors");

// Appointments last 7 days
$trendData = [];
$trend = $conn->query("SELECT appointment_date, COUNT(*) as total FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY appointment_date");
while($row = $trend->fetch_assoc()) $trendData[$row['appointment_date']] = $row['total'];

// Fill missing dates
$dates = [];
$counts = [];
for ($i=6; $i>=0; $i--) {
    $d = date("Y-m-d", strtotime("-$i days"));
    $dates[] = $d;
    $counts[] = isset($trendData[$d]) ? $trendData[$d] : 0;
}

// Appointment status
$statusData = [];
$status = $conn->query("SELECT status, COUNT(*) as total FROM appointments GROUP BY status");
while($row = $status->fetch_assoc()) $statusData[$row['status']] = $row['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-database-compat.js"></script>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', sans-serif; }
body { display:flex; flex-wrap:wrap; background:#f0faff; color:#334155; }

/* Sidebar */
.sidebar { width:220px; height:100vh; background: linear-gradient(180deg, #38bdf8, #0ea5e9); color:white; position:fixed; top:0; left:0; padding:20px 10px; transition: width 0.3s ease; overflow:auto; }
.sidebar.collapsed { width:70px; }
.sidebar h2 { text-align:center; margin-bottom:30px; font-size:22px; transition: opacity 0.3s; }
.sidebar.collapsed h2 { opacity:0; }
.sidebar ul { list-style:none; padding:0; }
.sidebar ul li { margin:15px 0; }
.sidebar ul li a { display:block; padding:12px 15px; border-radius:8px; color:white; text-decoration:none; transition:0.3s; }
.sidebar ul li a:hover, .sidebar ul li a.active { background:#bae6fd; color:#0ea5e9; }
.sidebar ul li a i { margin-right:10px; }
.sidebar.collapsed ul li a span { display:none; }

/* Sidebar toggle button */
.sidebar-toggle { position:absolute; top:20px; right:-15px; background:#fff; color:#0ea5e9; border-radius:50%; width:30px; height:30px; text-align:center; line-height:30px; cursor:pointer; box-shadow:0 2px 8px rgba(0,0,0,0.2); }

/* Main content */
.main { margin-left:240px; padding:20px; transition: margin-left 0.3s; flex:1; }
.main.expanded { margin-left:70px; }

/* Header */
header { background: linear-gradient(135deg,#38bdf8,#0ea5e9); color:white; padding:15px 20px; border-radius:12px; margin-bottom:25px; }
header h1 { margin:0; font-size:26px; }

/* Stats cards */
.stats { display:flex; gap:20px; flex-wrap:wrap; margin-bottom:30px; }
.card { background: linear-gradient(135deg,#38bdf8,#0ea5e9); color:white; padding:25px; border-radius:20px; flex:1; min-width:200px; text-align:center; box-shadow:0 8px 20px rgba(0,0,0,0.2); transition: transform 0.4s ease, box-shadow 0.4s ease; }
.card:hover { transform: translateY(-10px) scale(1.05); box-shadow:0 12px 25px rgba(0,0,0,0.3); }
.card i { font-size:36px; color:white; margin-bottom:10px; }
.card h2 { font-size:32px; margin:0; color:white; }
.card p { font-size:16px; margin-top:6px; color:white; }

/* Charts */
.charts { display:grid; grid-template-columns:repeat(auto-fit, minmax(300px,1fr)); gap:20px; margin-bottom:30px; }
.chart-box { background:white; padding:20px; border-radius:15px; box-shadow:0 4px 12px rgba(56,189,248,0.2); }

/* Table */
table { width:100%; border-collapse:collapse; background:white; border-radius:12px; overflow:hidden; box-shadow:0 8px 20px rgba(0,0,0,0.1); margin-top:20px; transition: transform 0.3s; }
th, td { padding:12px; text-align:center; }
th { background:#38bdf8; color:white; }
tr:nth-child(even){ background:#f0f9ff; }
tr:hover { transform: scale(1.01); background: linear-gradient(90deg,#38bdf8,#bae6fd); color:white; }

/* Chat */
.chat-section { display:flex; flex-wrap:wrap; gap:20px; margin-top:20px; }
.chat-sidebar { width:220px; background:#38bdf8; padding:15px; border-radius:10px; max-height:500px; overflow-y:auto; }
.chat-sidebar h3 { color:white; margin-bottom:10px; text-align:center; }
.chat-sidebar ul { list-style:none; padding:0; }
.chat-sidebar li { padding:10px; margin-bottom:10px; border-radius:8px; cursor:pointer; background:#25d366; color:white; display:flex; justify-content:space-between; align-items:center; }
.chat-sidebar li.active { background:#128c7e; }
.chat-messages-container { flex:1; display:flex; flex-direction:column; background:white; border-radius:10px; max-height:500px; overflow:hidden; }
.chat-messages { flex:1; padding:10px; overflow-y:auto; display:flex; flex-direction:column; }
.chat-input { display:flex; padding:10px; border-top:1px solid #ccc; }
.chat-input input { flex:1; padding:10px 15px; border-radius:25px; border:none; outline:none; }
.chat-input button { background:#25d366; border:none; color:white; padding:10px 15px; margin-left:5px; border-radius:25px; cursor:pointer; }
.chat-input button:hover { background:#128c7e; }

/* Video call modal */
#video-call-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:1000; justify-content:center; align-items:center; flex-direction:column; }
#video-call-modal video { width:300px; border:2px solid #fff; border-radius:10px; margin:10px; }
#end-call-btn { padding:10px 20px; border:none; border-radius:10px; background:red; color:white; cursor:pointer; margin-top:10px; }

/* Responsive */
@media(max-width:768px){
.sidebar { width:70px; height:auto; position:relative; }
.sidebar h2 { display:none; }
.sidebar ul li a span { display:none; }
.main { margin-left:70px; }
.chat-section{flex-direction:column;}
.chat-sidebar{width:100%; max-height:200px;}
.chat-messages-container{max-height:300px;}
.stats{flex-direction:column;}
.charts{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<div class="sidebar">
<h2>Admin</h2>
<ul>
<li><a href="admin_dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> <span>Dashboard</span></a></li>
<li><a href="manage_doctors.php"><i class="fa-solid fa-user-doctor"></i> <span>Doctors</span></a></li>
<li><a href="manage_patients.php"><i class="fa-solid fa-users"></i> <span>Patients</span></a></li>
<li><a href="manage_appointments.php"><i class="fa-solid fa-calendar-check"></i> <span>Appointments</span></a></li>
<li><a href="messages.php"><i class="fa-solid fa-comments"></i> <span>Messages</span></a></li>
<li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span></a></li>
</ul>
<div class="sidebar-toggle"><i class="fa-solid fa-bars"></i></div>
</div>

<div class="main">
<header>
<h1>Welcome, <?php echo $_SESSION['name']; ?> 👋</h1>
</header>

<div class="stats">
<div class="card"><i class="fa-solid fa-user-doctor"></i><h2><?php echo $doctors; ?></h2><p>Doctors</p></div>
<div class="card"><i class="fa-solid fa-users"></i><h2><?php echo $patients; ?></h2><p>Patients</p></div>
<div class="card"><i class="fa-solid fa-calendar-check"></i><h2><?php echo $appointments; ?></h2><p>Appointments</p></div>
</div>

<div class="charts">
<div class="chart-box">
<h3>Doctors vs Patients</h3>
<canvas id="barChart"></canvas>
</div>
<div class="chart-box">
<h3>Appointments (Last 7 Days)</h3>
<canvas id="lineChart"></canvas>
</div>
<div class="chart-box">
<h3>Appointment Status</h3>
<canvas id="pieChart"></canvas>
</div>
</div>

<h2>📅 Latest Appointments</h2>
<table>
<tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr>
<?php while($row = $latest->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['patient']; ?></td>
<td><?php echo $row['doctor']; ?></td>
<td><?php echo $row['appointment_date']; ?></td>
<td><?php echo $row['appointment_time']; ?></td>
<td><?php echo ucfirst($row['status']); ?></td>
</tr>
<?php } ?>
</table>

<!-- Chat Section -->
<h2>💬 Admin Chat</h2>
<div class="chat-section">
<div class="chat-sidebar">
<h3>Doctors Online</h3>
<ul id="doctorList">
<?php while($d = $doctor_list->fetch_assoc()){ ?>
<li data-id="<?php echo $d['id']; ?>"><?php echo $d['name']; ?> <?php echo $d['is_online']?'🟢':'⚪'; ?></li>
<?php } ?>
</ul>
</div>
<div class="chat-messages-container">
<div class="chat-messages" id="chatMessages"></div>
<div class="chat-input">
<input type="text" id="chatInput" placeholder="Type a message...">
<button id="sendBtn"><i class="fa-solid fa-paper-plane"></i></button>
</div>
</div>
</div>

<!-- Video Call Modal -->
<div id="video-call-modal" class="flex">
<video id="localVideo" autoplay muted></video>
<video id="remoteVideo" autoplay></video>
<button id="end-call-btn">End Call</button>
</div>

</div>

<script>
// Sidebar toggle
const sidebar = document.querySelector('.sidebar');
const main = document.querySelector('.main');
document.querySelector('.sidebar-toggle').addEventListener('click', ()=>{
    sidebar.classList.toggle('collapsed');
    main.classList.toggle('expanded');
});

// Charts
new Chart(document.getElementById('barChart'), {
type:'bar',
data:{labels:['Doctors','Patients'],datasets:[{label:'Count',data:[<?php echo $doctors;?>,<?php echo $patients;?>],backgroundColor:['#38bdf8','#bae6fd'],borderRadius:8,borderSkipped:false}]},
options:{responsive:true,plugins:{legend:{display:false}},animation:{duration:1200,easing:'easeOutBounce'}}
});

new Chart(document.getElementById('lineChart'),{
type:'line',
data:{labels:<?php echo json_encode($dates); ?>,datasets:[{label:'Appointments',data:<?php echo json_encode($counts); ?>,borderColor:'#0ea5e9',backgroundColor:'rgba(56,189,248,0.3)',fill:true,tension:0.4,pointRadius:5,pointHoverRadius:7}]},
options:{responsive:true}
});

new Chart(document.getElementById('pieChart'),{
type:'pie',
data:{labels:<?php echo json_encode(array_keys($statusData)); ?>,datasets:[{data:<?php echo json_encode(array_values($statusData)); ?>,backgroundColor:['#38bdf8','#0ea5e9','#bae6fd'],borderColor:'#fff',borderWidth:2}]},
options:{responsive:true,plugins:{legend:{position:'bottom',labels:{color:'#334155',font:{size:14}}}}}
});

// Chat functionality (simplified for demonstration)
let activeDoctorId = null;
document.querySelectorAll('#doctorList li').forEach(li=>{
    li.addEventListener('click', ()=>{
        document.querySelectorAll('#doctorList li').forEach(x=>x.classList.remove('active'));
        li.classList.add('active');
        activeDoctorId = li.dataset.id;
        document.getElementById('chatMessages').innerHTML = '';
    });
});
document.getElementById('sendBtn').addEventListener('click', ()=>{
    let msg = document.getElementById('chatInput').value.trim();
    if(!msg || !activeDoctorId) return;
    let messageBox = document.getElementById('chatMessages');
    let div = document.createElement('div'); div.textContent = "You: "+msg; div.style.margin='5px'; div.style.padding='5px'; div.style.background='#38bdf8'; div.style.color='white'; div.style.borderRadius='10px'; div.style.alignSelf='flex-end';
    messageBox.appendChild(div); document.getElementById('chatInput').value='';
    messageBox.scrollTop = messageBox.scrollHeight;
    // TODO: AJAX send to server and push to doctor
});
</script>
</body>
</html>
