<?php
session_start();
include("config/db.php");
if ($_SESSION['role'] != 'student') {
    header("Location: login.html");
    exit;
}
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Student';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $category = $_POST['category'];
    $level = $_POST['level'];
    $date = $_POST['date'];
    $sql = "INSERT INTO achievements (student_id,title,category,level,date)
            VALUES ('$student_id','$title','$category','$level','$date')";
    $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Achievement - SAMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dark">
    <!-- Navbar -->
    <nav class="navbar">
        <a href="dashboard_student.php" class="navbar-brand">
            <div class="logo-icon">🎓</div>
            SAMS
        </a>
        <div class="navbar-links">
            <span style="color: var(--text-secondary); font-size: 0.9rem;">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <span class="user-badge student">Student</span>
            <a href="logout.php" class="btn btn-secondary" style="padding: 8px 20px; font-size: 0.85rem;">Logout</a>
        </div>
    </nav>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-nav">
                <a href="dashboard_student.php" class="sidebar-link">
                    <span class="icon">📊</span>
                    <span>Dashboard</span>
                </a>
                <a href="add_achievement.php" class="sidebar-link active">
                    <span class="icon">➕</span>
                    <span>Add Achievement</span>
                </a>
                <a href="view_achievements.php" class="sidebar-link">
                    <span class="icon">🏆</span>
                    <span>My Achievements</span>
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon">👤</span>
                    <span>Profile</span>
                </a>
            </div>
            <div class="sidebar-bottom">
                <a href="#" class="sidebar-link">
                    <span class="icon">⚙</span>
                    <span>Settings</span>
                </a>
                <a href="logout.php" class="sidebar-link logout">
                    <span class="icon">🚪</span>
                    <span>Logout</span>
                </a>
            </div>
        </aside>
        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header animate-in">
                <h2>Add Achievement</h2>
                <p>Record a new extracurricular achievement</p>
            </div>
            <div class="card animate-in animate-in-delay-1" style="max-width: 600px;">
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Achievement Title</label>
                        <input type="text" name="title" placeholder="e.g. National Science Olympiad" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" placeholder="e.g. Sports, Technical, Cultural" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Level / Position</label>
                        <select name="level">
                            <option value="1st">1st Prize</option>
                            <option value="2nd">2nd Prize</option>
                            <option value="3rd">3rd Prize</option>
                            <option value="Participation">Participation</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date of Achievement</label>
                        <input type="date" name="date">
                    </div>
                    <button type="submit">🏆 Submit Achievement</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>