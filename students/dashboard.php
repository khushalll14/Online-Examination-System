<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}


// Get upcoming exams
$now = date("Y-m-d H:i:s");
$stmt = $conn->prepare("SELECT title, start_time FROM exams WHERE start_time > ? ORDER BY start_time ASC");
$stmt->bind_param("s", $now);
$stmt->execute();
$upcomingExams = $stmt->get_result();
$totalUpcoming = $upcomingExams->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{display:flex;min-height:100vh;background:linear-gradient(135deg,#eef2ff,#f0f9ff);color:#1e293b;}

/* Sidebar */
.sidebar {
    width:260px;background:linear-gradient(180deg,#1e3a8a,#2563eb);color:white;
    padding:30px 20px;display:flex;flex-direction:column;border-top-right-radius:30px;border-bottom-right-radius:30px;
    box-shadow:6px 0 18px rgba(0,0,0,0.2);
}
.sidebar h2{font-size:26px;margin-bottom:45px;text-align:center;color:#bfdbfe;font-weight:bold;}
.sidebar a{text-decoration:none;color:white;padding:14px 18px;margin:8px 0;border-radius:12px;font-size:16px;font-weight:500;display:flex;align-items:center;transition:0.3s;}
.sidebar a:hover{background: rgba(255,255,255,0.25);transform: translateX(8px) scale(1.03);}
.sidebar a.active{background: rgba(255,255,255,0.3);font-weight:bold;}

/* Main */
.main{flex:1;padding:40px;overflow-y:auto;}

/* Topbar */
.topbar{background: rgba(255,255,255,0.9);backdrop-filter: blur(12px);padding:18px 30px;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,0.08);display:flex;justify-content:space-between;align-items:center;animation:fadeUp 0.6s ease;}
.topbar h1{font-size:26px;color:#1d4ed8;font-weight:bold;}
.logout-btn{background: linear-gradient(90deg,#ef4444,#dc2626); color:white;text-decoration:none;padding:10px 18px;border-radius:10px;font-weight:bold;transition:0.3s;}
.logout-btn:hover{background: linear-gradient(90deg,#dc2626,#b91c1c);transform: scale(1.07);}

/* Cards */
.cards{margin-top:40px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;}
.card{background: linear-gradient(135deg,#ffffff,#e0f2fe);padding:30px;border-radius:16px;text-align:center;box-shadow:0 10px 25px rgba(0,0,0,0.15);transition:transform 0.3s;animation:fadeUp 0.6s ease;}
.card:hover{transform:scale(1.03);}
.card h3{font-size:20px;color:#1e3a8a;margin-bottom:12px;}
.card p{font-size:28px;font-weight:bold;color:#2563eb;}

/* Exam Table */
.table-container{margin-top:40px;animation:fadeUp 0.6s ease;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 10px 25px rgba(0,0,0,0.15);}
th, td{padding:14px 16px;text-align:left;border-bottom:1px solid #e2e8f0;}
th{background:#e0e7ff;color:#1e3a8a;font-weight:600;}
tr:hover{background:#f9fafb;}

/* Fade Up Animation */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Responsive */
@media (max-width:768px){
    .sidebar{display:none;}
    body{flex-direction:column;}
    .main{padding:20px;}
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Student Panel</h2>
    <a href="dashboard.php" class="active">🏠 Dashboard</a>
    <a href="available_exams.php">📝 Available Exams</a>
    <a href="my_results.php">📊 My Results</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<div class="main">
    <div class="topbar">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h1>
        <a class="logout-btn" href="../logout.php">Logout</a>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Upcoming Exams</h3>
            <p><?= $totalUpcoming ?></p>
        </div>
    </div>

    <div class="table-container">
        <h2>Upcoming Exam List</h2>
        <?php if($totalUpcoming > 0): ?>
        <table>
            <tr>
                <th>Exam Title</th>
                <th>Start Date & Time</th>
            </tr>
            <?php while($exam = $upcomingExams->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($exam['title']) ?></td>
                <td><?= date("d M Y, h:i A", strtotime($exam['start_time'])) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
            <p>No upcoming exams.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
