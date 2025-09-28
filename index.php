<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Appointment System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', sans-serif; }
body { background: #f0faff; color: #334155; scroll-behavior:smooth; overflow-x:hidden; }
a { text-decoration:none; }

/* Navbar */
.navbar { display:flex; justify-content:space-between; align-items:center; padding:20px 50px; background: linear-gradient(135deg,#38bdf8,#0ea5e9); color:white; position:sticky; top:0; z-index:1000; transition:0.3s; }
.navbar h1 { font-size:24px; font-weight:bold; }
.navbar ul { display:flex; gap:25px; list-style:none; }
.navbar ul li a { color:white; font-weight:500; transition:0.3s; }
.navbar ul li a:hover { color:#bae6fd; }
.navbar .cta a { background:white; color:#0ea5e9; padding:10px 20px; border-radius:8px; font-weight:bold; transition:0.3s; }
.navbar .cta a:hover { background:#0ea5e9; color:white; }

/* Hero Banner */
.hero { display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; min-height:90vh; background: linear-gradient(135deg,#38bdf8,#0ea5e9); color:white; overflow:hidden; position:relative; }
.hero h2 { font-size:3em; margin-bottom:20px; text-shadow:2px 2px 10px rgba(0,0,0,0.2); opacity:0; transform:translateY(50px); transition:1s ease; }
.hero p { font-size:1.3em; margin-bottom:30px; opacity:0; transform:translateY(50px); transition:1s ease; }
.hero .hero-btn { display:flex; gap:20px; flex-wrap:wrap; opacity:0; transform:translateY(50px); transition:1s ease; }
.hero .hero-btn a { background:white; color:#0ea5e9; padding:15px 40px; border-radius:12px; font-weight:bold; transition:0.3s; }
.hero .hero-btn a:hover { background:#0ea5e9; color:white; transform:translateY(-5px); }

/* Sections */
section { padding:80px 50px; }
section h2 { text-align:center; margin-bottom:50px; font-size:2.5em; color:#0ea5e9; opacity:0; transform:translateY(50px); transition:0.6s ease; }

/* Services */
.services { background:#e0f5ff; }
.service-cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:30px; }
.service-card { background:white; padding:30px; border-radius:20px; box-shadow:0 8px 20px rgba(0,0,0,0.1); text-align:center; opacity:0; transform:translateY(50px); transition:0.6s ease; }
.service-card i { font-size:40px; color:#38bdf8; margin-bottom:20px; }
.service-card h3 { margin-bottom:15px; color:#0ea5e9; }
.service-card p { color:#334155; }

/* Team */
.team-cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:30px; }
.team-card { background:white; padding:20px; border-radius:20px; box-shadow:0 8px 20px rgba(0,0,0,0.1); text-align:center; opacity:0; transform:translateY(50px); transition:0.6s ease; }
.team-card img { width:100%; border-radius:15px; margin-bottom:15px; }
.team-card h3 { margin-bottom:5px; color:#0ea5e9; }
.team-card p { color:#334155; font-size:0.95em; }

/* Terms */
.terms p { max-width:800px; margin:0 auto; line-height:1.8; color:#334155; opacity:0; transform:translateY(50px); transition:0.6s ease; }

/* Footer */
footer { background:#0ea5e9; color:white; padding:50px 20px; text-align:center; }
footer h3 { margin-bottom:20px; }
footer p { margin-bottom:20px; }
footer .social a { color:white; font-size:1.5em; margin:0 10px; transition:0.3s; }
footer .social a:hover { color:#bae6fd; }

/* Show class */
.show { opacity:1 !important; transform:translateY(0) !important; }

/* Responsive */
@media(max-width:768px){
.navbar { flex-direction:column; gap:15px; }
.navbar ul { flex-direction:column; gap:10px; }
.hero h2 { font-size:2.2em; }
.hero p { font-size:1.1em; }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
<h1>PAS</h1>
<ul>
<li><a href="#hero">Home</a></li>
<li><a href="#services">Services</a></li>
<li><a href="#team">Our Team</a></li>
<li><a href="#terms">Terms</a></li>
</ul>
<div class="cta"><a href="login.php">Login/Register</a></div>
</nav>

<!-- Hero -->
<section class="hero" id="hero">
<h2>Welcome to Patient Appointment System</h2>
<p>Book appointments with doctors easily. Manage your health from anywhere.</p>
<div class="hero-btn">
<a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
<a href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a>
</div>
</section>

<!-- Services -->
<section class="services" id="services">
<h2>Our Services</h2>
<div class="service-cards">
<div class="service-card"><i class="fa-solid fa-calendar-check"></i><h3>Book Appointments</h3><p>Schedule your appointments with certified doctors in minutes.</p></div>
<div class="service-card"><i class="fa-solid fa-user-doctor"></i><h3>Find Doctors</h3><p>Search and connect with specialists across multiple categories.</p></div>
<div class="service-card"><i class="fa-solid fa-comments"></i><h3>Chat with Doctors</h3><p>Communicate directly with doctors through private or group chat.</p></div>
<div class="service-card"><i class="fa-solid fa-video"></i><h3>Video Consultations</h3><p>Consult doctors via secure video calls anytime, anywhere.</p></div>
</div>
</section>

<!-- Team -->
<section class="team" id="team">
<h2>Our Team</h2>
<div class="team-cards">
<div class="team-card"><img src="https://www.google.com/imgres?q=doctor%20image&imgurl=https%3A%2F%2Fwww.shutterstock.com%2Fimage-photo%2Fportrait-handsome-male-doctor-stethoscope-600nw-2480850611.jpg&imgrefurl=https%3A%2F%2Fwww.shutterstock.com%2Fsearch%2Fdoctor&docid=Kd9NEu3I-R5xGM&tbnid=8rGnZxlQ7vSjcM&vet=12ahUKEwir1aHK8bePAxWcnWoFHYANOWsQM3oECBsQAA..i&w=600&h=400&hcb=2&ved=2ahUKEwir1aHK8bePAxWcnWoFHYANOWsQM3oECBsQAA" alt="Doctor"><h3>Dr. John Doe</h3><p>Cardiologist</p></div>
<div class="team-card"><img src="https://via.placeholder.com/220x220" alt="Doctor"><h3>Dr. Jane Smith</h3><p>Dermatologist</p></div>
<div class="team-card"><img src="https://via.placeholder.com/220x220" alt="Doctor"><h3>Dr. Alice Brown</h3><p>Pediatrician</p></div>
</div>
</section>

<!-- Terms -->
<section class="terms" id="terms">
<h2>Terms & Conditions</h2>
<p>By using this platform, you agree to our terms of service and privacy policy. We ensure all patient data is kept secure and only shared with authorized doctors. Misuse of the system may result in account suspension or legal action.</p>
</section>

<!-- Footer -->
<footer>
<h3>Patient Appointment System</h3>
<p>Connecting patients and doctors seamlessly.</p>
<div class="social">
<a href="#"><i class="fa-brands fa-facebook-f"></i></a>
<a href="#"><i class="fa-brands fa-twitter"></i></a>
<a href="#"><i class="fa-brands fa-instagram"></i></a>
</div>
<p>&copy; 2025 Patient Appointment System. All rights reserved.</p>
</footer>

<script>
// Scroll animations
const observer = new IntersectionObserver(entries => {
entries.forEach(entry => {
    if(entry.isIntersecting){
        entry.target.classList.add('show');
    }
});
},{ threshold:0.2 });
document.querySelectorAll('section h2, .service-card, .team-card, .terms p, .hero h2, .hero p, .hero-btn').forEach(el => observer.observe(el));

// Parallax effect
window.addEventListener('scroll', ()=>{
    const hero = document.querySelector('.hero');
    const scrolled = window.pageYOffset;
    hero.style.backgroundPositionY = -(scrolled * 0.3) + 'px';

    document.querySelectorAll('.service-card').forEach((card,i)=>{
        card.style.transform = `translateY(${50 - scrolled*0.05 - i*5}px)`;
    });
    document.querySelectorAll('.team-card').forEach((card,i)=>{
        card.style.transform = `translateY(${50 - scrolled*0.03 - i*5}px)`;
    });
});
</script>

</body>
</html>
