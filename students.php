<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Admin';

// Get all students with their profile and achievement count
$sql = "SELECT u.id, u.name, u.email, 
        sp.phone, sp.address, sp.school_name, sp.grade, sp.gpa,
        (SELECT COUNT(*) FROM achievements WHERE student_id = u.id) as ach_count
        FROM users u 
        LEFT JOIN student_profiles sp ON u.id = sp.user_id
        WHERE u.role = 'student'
        ORDER BY u.name";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - SAAMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dark">

    <nav class="navbar">
        <a href="dashboard_admin.php" class="navbar-brand">
            <div class="logo-icon">🎓</div>
            SAAMS
        </a>
        <div class="navbar-links">
            <span style="color: var(--text-secondary); font-size: 0.9rem;">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <span class="user-badge admin">Admin</span>
            <a href="#" onclick="confirmLogout()" class="btn btn-secondary" style="padding: 8px 20px; font-size: 0.85rem;">Logout</a>
        </div>
    </nav>

    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="sidebar-nav">
                <a href="dashboard_admin.php" class="sidebar-link">
                    <span class="icon">📊</span>
                    <span>Dashboard</span>
                </a>
                <a href="add_achievement.php" class="sidebar-link">
                    <span class="icon">➕</span>
                    <span>Add Achievement</span>
                </a>
                <a href="view_achievements.php" class="sidebar-link">
                    <span class="icon">🏆</span>
                    <span>View Achievements</span>
                </a>
                <a href="students.php" class="sidebar-link active">
                    <span class="icon">👥</span>
                    <span>Students</span>
                </a>
                <a href="reports.php" class="sidebar-link">
                    <span class="icon">📋</span>
                    <span>Reports</span>
                </a>
                <a href="analytics.php" class="sidebar-link">
                    <span class="icon">📈</span>
                    <span>Analytics</span>
                </a>
            </div>
            <div class="sidebar-bottom">
                <a href="#" onclick="confirmLogout()" class="sidebar-link logout">
                    <span class="icon">🚪</span>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <main class="main-content">
            <div class="page-header animate-in">
                <h2>👥 Students List</h2>
                <p>All registered students with their details</p>
            </div>

            <div class="results-bar animate-in animate-in-delay-1">
                <span><?php echo $result ? $result->num_rows : 0; ?> student(s) registered</span>
            </div>

            <div class="students-grid animate-in animate-in-delay-1">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($s = $result->fetch_assoc()): ?>
                    <div class="student-card">
                        <div class="student-avatar"><?php echo strtoupper(substr($s['name'], 0, 1)); ?></div>
                        <h4><?php echo htmlspecialchars($s['name']); ?></h4>
                        <div class="student-email"><?php echo htmlspecialchars($s['email']); ?></div>
                        <div class="student-id"><?php echo $s['grade'] ? htmlspecialchars($s['grade']) : 'Grade N/A'; ?> • <?php echo $s['school_name'] ? htmlspecialchars($s['school_name']) : 'School N/A'; ?></div>
                        <?php if ($s['address']): ?>
                        <div class="student-id" style="margin-top: 4px;">📍 <?php echo htmlspecialchars($s['address']); ?></div>
                        <?php endif; ?>
                        <div class="student-stats">
                            <div class="student-stat-box">
                                <div class="stat-label">Achievements</div>
                                <div class="stat-value"><?php echo $s['ach_count']; ?></div>
                            </div>
                            <div class="student-stat-box">
                                <div class="stat-label">GPA</div>
                                <div class="stat-value"><?php echo $s['gpa'] ? number_format($s['gpa'], 2) : 'N/A'; ?></div>
                            </div>
                        </div>
                        <a href="reports.php?student_id=<?php echo $s['id']; ?>" class="btn btn-secondary btn-full" style="margin-top: 0.5rem; padding: 8px; font-size: 0.82rem;">📋 View Report</a>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: var(--text-muted); grid-column: 1/-1; text-align: center; padding: 3rem;">No students registered yet.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <div id="logoutModal" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <div class="modal-icon">🚪</div>
            <h3>Confirm Logout</h3>
            <p>Are you sure you want to logout?</p>
            <div class="modal-actions">
                <button class="btn btn-danger" onclick="window.location.href='logout.php'">Yes, Logout</button>
                <button class="btn btn-secondary" onclick="closeLogoutModal()">Cancel</button>
            </div>
        </div>
    </div>
    <script>
    function confirmLogout() { document.getElementById('logoutModal').style.display = 'flex'; }
    function closeLogoutModal() { document.getElementById('logoutModal').style.display = 'none'; }
    </script>

</body>
</html>
