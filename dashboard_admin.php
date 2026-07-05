<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Admin';

// Stats
$total_ach = 0;
$r = $conn->query("SELECT COUNT(*) as c FROM achievements");
if ($r) $total_ach = $r->fetch_assoc()['c'];

$total_students = 0;
$r = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='student'");
if ($r) $total_students = $r->fetch_assoc()['c'];

$national = 0;
$r = $conn->query("SELECT COUNT(*) as c FROM achievements WHERE level='1st'");
if ($r) $national = $r->fetch_assoc()['c'];

$state = 0;
$r = $conn->query("SELECT COUNT(*) as c FROM achievements WHERE level='2nd'");
if ($r) $state = $r->fetch_assoc()['c'];

// Recent achievements
$recent_sql = "SELECT a.*, u.name as student_name FROM achievements a JOIN users u ON a.student_id = u.id ORDER BY a.date DESC LIMIT 5";
$recent_result = $conn->query($recent_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SAAMS</title>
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
                <a href="dashboard_admin.php" class="sidebar-link active">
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
                <a href="students.php" class="sidebar-link">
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
                <a href="#" class="sidebar-link">
                    <span class="icon">⚙</span>
                    <span>Settings</span>
                </a>
                <a href="#" onclick="confirmLogout()" class="sidebar-link logout">
                    <span class="icon">🚪</span>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <main class="main-content">
            <div class="page-header animate-in">
                <h2>Admin Dashboard</h2>
                <p>Welcome back, <?php echo htmlspecialchars($user_name); ?>! Here's your achievement overview</p>
            </div>

            <div class="stats-grid animate-in animate-in-delay-1">
                <div class="stat-card">
                    <div class="stat-label">Total Achievements</div>
                    <div class="stat-value"><?php echo $total_ach; ?></div>
                    <div class="stat-icon">🏅</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Students</div>
                    <div class="stat-value"><?php echo $total_students; ?></div>
                    <div class="stat-icon">👥</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">1st Prize Winners</div>
                    <div class="stat-value"><?php echo $national; ?></div>
                    <div class="stat-icon">🥇</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">2nd Prize Winners</div>
                    <div class="stat-value"><?php echo $state; ?></div>
                    <div class="stat-icon">🥈</div>
                </div>
            </div>

            <!-- Recent Achievements -->
            <div class="card animate-in animate-in-delay-2" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>🏆 Recent Achievements</h3>
                    <p>Latest student accomplishments</p>
                </div>
                <?php if ($recent_result && $recent_result->num_rows > 0): ?>
                    <?php while ($ach = $recent_result->fetch_assoc()): ?>
                    <div class="achievement-list-item">
                        <h4><?php echo htmlspecialchars($ach['title']); ?></h4>
                        <div class="achievement-meta">
                            <span><span class="label">Student:</span> <?php echo htmlspecialchars($ach['student_name']); ?></span>
                            <span><span class="label">Category:</span> <?php echo htmlspecialchars($ach['category']); ?></span>
                            <span><span class="label">Level:</span> <?php echo htmlspecialchars($ach['level']); ?></span>
                            <span><span class="label">Date:</span> <?php echo htmlspecialchars($ach['date']); ?></span>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: var(--text-muted); text-align: center; padding: 2rem;">No achievements yet.</p>
                <?php endif; ?>
            </div>

            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="view_achievements.php" class="btn btn-primary">View All Achievements</a>
                <a href="students.php" class="btn btn-secondary">👥 Manage Students</a>
                <a href="reports.php" class="btn btn-secondary">📋 Reports</a>
                <a href="analytics.php" class="btn btn-secondary">📈 Analytics</a>
            </div>
        </main>
    </div>

    <!-- Logout Modal -->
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
    function confirmLogout() {
        document.getElementById('logoutModal').style.display = 'flex';
    }
    function closeLogoutModal() {
        document.getElementById('logoutModal').style.display = 'none';
    }
    </script>

</body>
</html>
