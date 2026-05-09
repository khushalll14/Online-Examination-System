<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

$teacher_id = $_SESSION['teacher_id']; 


$total_result = $conn->query("SELECT COUNT(*) AS total FROM exams WHERE teacher_id = $teacher_id");
$total_exams = $total_result->fetch_assoc()['total'];

$graded_result = $conn->query("
    SELECT COUNT(*) AS graded FROM results r
    JOIN exams e ON r.exam_id = e.exam_id
    WHERE e.teacher_id = $teacher_id
");
$graded_count = $graded_result->fetch_assoc()['graded'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Dashboard</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{display:flex;min-height:100vh;background: linear-gradient(135deg, #eef2ff, #f0f9ff);color:#1e293b;}

/* Sidebar */
.sidebar{width:260px;background:linear-gradient(180deg,#1e3a8a,#2563eb);color:white;padding:30px 20px;display:flex;flex-direction:column;border-top-right-radius:30px;border-bottom-right-radius:30px;box-shadow:6px 0 18px rgba(0,0,0,0.2);}
.sidebar h2{font-size:26px;margin-bottom:45px;text-align:center;color:#bfdbfe;}
.sidebar a{text-decoration:none;color:white;padding:14px 18px;margin:8px 0;border-radius:12px;font-size:16px;font-weight:500;display:flex;align-items:center;transition:0.3s;}
.sidebar a:hover{background: rgba(255,255,255,0.25); transform: translateX(8px) scale(1.03);}
.sidebar a.active{background: rgba(255,255,255,0.3); font-weight:bold;}

/* Main */
.main{flex:1;padding:40px;overflow-y:auto;}
.topbar{background: rgba(255,255,255,0.9); backdrop-filter: blur(12px); padding:18px 30px; border-radius:16px; box-shadow:0 8px 24px rgba(0,0,0,0.08); display:flex; justify-content:space-between; align-items:center;}
.topbar h1{font-size:26px; color:#1d4ed8; font-weight:bold;}
.logout-btn{background: linear-gradient(90deg, #ef4444,#dc2626); color:white; text-decoration:none; padding:10px 18px; border-radius:10px; font-weight:bold; box-shadow:0 6px 12px rgba(239,68,68,0.4); transition:0.3s;}
.logout-btn:hover{background: linear-gradient(90deg, #dc2626,#b91c1c); transform: scale(1.07);}

/* Cards Grid */
.cards{margin-top:50px; display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:28px;}
.card{padding:35px 25px; border-radius:20px; text-align:center; color:white; box-shadow:0 10px 25px rgba(0,0,0,0.15); transition: transform 0.3s ease, box-shadow 0.3s ease; opacity:0; transform: translateY(30px);}
.card:hover{transform: translateY(-10px) scale(1.02); box-shadow:0 14px 32px rgba(0,0,0,0.2);}
.card h3{font-size:18px; margin-bottom:16px; font-weight:600;}
.card p{font-size:36px; font-weight:bold;}
.exams{background: linear-gradient(135deg,#f59e0b,#b45309);}
.results{background: linear-gradient(135deg,#8b5cf6,#5b21b6);}

/* Fade-up Animation */
@keyframes fadeUp {
    from { opacity:0; transform: translateY(30px);}
    to { opacity:1; transform: translateY(0);}
}

.card.show { animation: fadeUp 0.6s forwards; }

@media (max-width:768px){.sidebar{display:none;}body{flex-direction:column;}.main{padding:20px;}}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Teacher Panel</h2>
    <a href="dashboard.php" class="active">🏠 Dashboard</a>
    <a href="create_exam.php">➕ Create Exam</a>
    <a href="my_exams.php">📋 My Exams</a>
    <a href="add_question.php">➕ Add Question</a>
    <a href="view_results.php">📊 View Results</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<div class="main">
    <div class="topbar">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h1>
        <a class="logout-btn" href="../logout.php">Logout</a>
    </div>

    <div class="cards">
        <div class="card exams">
            <h3>Total Exams</h3>
            <p><?= $total_exams ?></p>
        </div>
        <div class="card results">
            <h3>Graded Results</h3>
            <p><?= $graded_count ?></p>
        </div>
    </div>
</div>

<script>
// Staggered fade-in for cards
window.addEventListener('DOMContentLoaded', ()=>{
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index)=>{
        setTimeout(()=>{ card.classList.add('show'); }, index*200);
    });
});
</script>

</body>
</html>
