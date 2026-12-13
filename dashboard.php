
<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}
$name = htmlspecialchars($_SESSION['user_name'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard | TAGORE CS</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f3f6fb;font-family:Arial,sans-serif}
header{background:#102c54;color:white;padding:22px}
.container{padding:20px;max-width:1000px;margin:auto}
.welcome,.card{background:white;padding:20px;border-radius:12px}
.welcome{margin-bottom:20px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:15px}
.card{text-align:center;box-shadow:0 3px 12px #0001}
.card a{text-decoration:none;display:block;color:inherit}
.card h3{color:#102c54}
.card p{color:#64748b;font-size:13px}
footer{text-align:center;padding:25px;color:#64748b}
</style>
</head>
<body>
<header>
<h2>TAGORE COLLEGE OF ARTS & SCIENCE</h2>
<p>Computer Science – Admin Panel</p>
</header>
<div class="container">
<div class="welcome">
<h2>Welcome, <?= $name ?>!</h2>
<p>Admin Dashboard</p>
</div>
<div class="grid">
<div class="card"><a href="students.php"><h3>Students</h3><p>Manage Students</p></a></div>
<div class="card"><a href="staff.php"><h3>Staff / HOD</h3><p>Manage Staff Accounts</p></a></div>
<div class="card"><a href="announcements.php"><h3>Announcements</h3><p>Manage Notices</p></a></div>
<div class="card"><a href="batches.php"><h3>Batches</h3><p>Manage Admission Batches</p></a></div>
<div class="card"><a href="attendance.php"><h3>Attendance</h3><p>Manage Attendance</p></a></div>
<div class="card"><a href="marks.php"><h3>Internal Marks</h3><p>Manage Student Marks</p></a></div>
<div class="card"><a href="materials.php"><h3>Study Materials</h3><p>Upload PDF & Notes Links</p></a></div>
<div class="card"><a href="assignments.php"><h3>Assignments</h3><p>Manage Student Assignments</p></a></div>
</div>
</div>
<footer>TAGORE COLLEGE – Department of Computer Science</footer>
</body>
</html>
