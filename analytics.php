<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Admin';

// Stats
$total_students = 0;
$r = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='student'");
if ($r) $total_students = $r->fetch_assoc()['c'];

$total_achievements = 0;
$r = $conn->query("SELECT COUNT(*) as c FROM achievements");
if ($r) $total_achievements = $r->fetch_assoc()['c'];

$active_students = 0;
$r = $conn->query("SELECT COUNT(DISTINCT student_id) as c FROM achievements");
if ($r) $active_students = $r->fetch_assoc()['c'];

$avg_gpa = 0;
$r = $conn->query("SELECT AVG(gpa) as avg_gpa FROM student_profiles WHERE gpa > 0");
if ($r) { $row = $r->fetch_assoc(); $avg_gpa = $row['avg_gpa'] ? $row['avg_gpa'] : 0; }

// Category distribution
$cat_data = [];
$r = $conn->query("SELECT category, COUNT(*) as cnt FROM achievements GROUP BY category ORDER BY cnt DESC");
if ($r) { while ($row = $r->fetch_assoc()) $cat_data[] = $row; }

// Level distribution
$level_data = [];
$r = $conn->query("SELECT level, COUNT(*) as cnt FROM achievements GROUP BY level ORDER BY cnt DESC");
if ($r) { while ($row = $r->fetch_assoc()) $level_data[] = $row; }

// Monthly achievements (last 6 months)
$monthly_data = [];
$r = $conn->query("SELECT DATE_FORMAT(date, '%Y-%m') as month, COUNT(*) as cnt FROM achievements WHERE date >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY month ORDER BY month");
if ($r) { while ($row = $r->fetch_assoc()) $monthly_data[] = $row; }

// Top students
$top_students = [];
$r = $conn->query("SELECT u.name, COUNT(a.id) as ach_count, sp.gpa FROM users u JOIN achievements a ON u.id = a.student_id LEFT JOIN student_profiles sp ON u.id = sp.user_id GROUP BY u.id ORDER BY ach_count DESC LIMIT 5");
if ($r) { while ($row = $r->fetch_assoc()) $top_students[] = $row; }

$inactive = $total_students - $active_students;
$active_pct = $total_students > 0 ? round(($active_students / $total_students) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - SAAMS</title>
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
                <a href="view_achievements.php" class="sidebar-link">
                    <span class="icon">🏆</span>
                    <span>Achievements</span>
                </a>
                <a href="students.php" class="sidebar-link">
                    <span class="icon">👥</span>
                    <span>Students</span>
                </a>
                <a href="reports.php" class="sidebar-link">
                    <span class="icon">📋</span>
                    <span>Reports</span>
                </a>
                <a href="analytics.php" class="sidebar-link active">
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
                <h2>📈 Analytics Dashboard</h2>
                <p>Insights into student activity and progress</p>
            </div>

            <!-- Overview Stats -->
            <div class="stats-grid animate-in animate-in-delay-1">
                <div class="stat-card">
                    <div class="stat-label">Total Students</div>
                    <div class="stat-value"><?php echo $total_students; ?></div>
                    <div class="stat-icon">👥</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Active Students</div>
                    <div class="stat-value"><?php echo $active_students; ?></div>
                    <div class="stat-change"><?php echo $active_pct; ?>% engagement</div>
                    <div class="stat-icon">✅</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Achievements</div>
                    <div class="stat-value"><?php echo $total_achievements; ?></div>
                    <div class="stat-icon">🏅</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Average GPA</div>
                    <div class="stat-value"><?php echo number_format($avg_gpa, 2); ?></div>
                    <div class="stat-icon">📊</div>
                </div>
            </div>

            <!-- Student Activity Chart -->
            <div class="card animate-in animate-in-delay-2" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>👥 Student Engagement</h3>
                    <p>Active vs Inactive students</p>
                </div>
                <div class="chart-container">
                    <div class="donut-chart-wrapper">
                        <div class="donut-chart">
                            <svg viewBox="0 0 120 120">
                                <circle cx="60" cy="60" r="50" fill="none" stroke="var(--border-color)" stroke-width="12"/>
                                <circle cx="60" cy="60" r="50" fill="none" stroke="var(--accent-green)" stroke-width="12"
                                    stroke-dasharray="<?php echo ($active_pct / 100) * 314; ?> 314"
                                    stroke-dashoffset="0" transform="rotate(-90 60 60)" stroke-linecap="round"/>
                            </svg>
                            <div class="donut-center"><?php echo $active_pct; ?>%</div>
                        </div>
                        <div class="chart-legend">
                            <div class="legend-item"><span class="legend-dot" style="background: var(--accent-green);"></span> Active: <?php echo $active_students; ?></div>
                            <div class="legend-item"><span class="legend-dot" style="background: var(--border-color);"></span> Inactive: <?php echo $inactive; ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <!-- Category Distribution -->
                <div class="card animate-in animate-in-delay-2">
                    <div class="card-header">
                        <h3>📊 By Category</h3>
                    </div>
                    <div class="category-bars">
                        <?php foreach ($cat_data as $cat): ?>
                        <div class="category-bar-item">
                            <div class="category-bar-label">
                                <span><?php echo htmlspecialchars($cat['category']); ?></span>
                                <span class="category-bar-count"><?php echo $cat['cnt']; ?></span>
                            </div>
                            <div class="category-bar-track">
                                <div class="category-bar-fill" style="width: <?php echo min(($cat['cnt'] / max($total_achievements, 1)) * 100, 100); ?>%"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($cat_data)): ?>
                        <p style="color: var(--text-muted); text-align: center;">No data</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Level Distribution -->
                <div class="card animate-in animate-in-delay-2">
                    <div class="card-header">
                        <h3>🏅 By Level</h3>
                    </div>
                    <div class="category-bars">
                        <?php foreach ($level_data as $lv): ?>
                        <div class="category-bar-item">
                            <div class="category-bar-label">
                                <span><?php echo htmlspecialchars($lv['level']); ?></span>
                                <span class="category-bar-count"><?php echo $lv['cnt']; ?></span>
                            </div>
                            <div class="category-bar-track">
                                <div class="category-bar-fill" style="width: <?php echo min(($lv['cnt'] / max($total_achievements, 1)) * 100, 100); ?>%; background: var(--gradient-accent);"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($level_data)): ?>
                        <p style="color: var(--text-muted); text-align: center;">No data</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Monthly Trend -->
            <div class="card animate-in animate-in-delay-3" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>📅 Monthly Achievement Trend</h3>
                    <p>Achievements added per month (last 6 months)</p>
                </div>
                <?php if (!empty($monthly_data)): ?>
                <div class="bar-chart">
                    <?php 
                    $max_val = max(array_column($monthly_data, 'cnt'));
                    foreach ($monthly_data as $md): 
                        $height = ($md['cnt'] / max($max_val, 1)) * 100;
                    ?>
                    <div class="bar-column">
                        <div class="bar-value"><?php echo $md['cnt']; ?></div>
                        <div class="bar" style="height: <?php echo max($height, 5); ?>%;"></div>
                        <div class="bar-label"><?php echo date('M', strtotime($md['month'] . '-01')); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p style="color: var(--text-muted); text-align: center; padding: 2rem;">No monthly data available yet.</p>
                <?php endif; ?>
            </div>

            <!-- Top Students -->
            <div class="card animate-in animate-in-delay-3">
                <div class="card-header">
                    <h3>🌟 Top Performing Students</h3>
                    <p>Students with most achievements</p>
                </div>
                <?php if (!empty($top_students)): ?>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr><th>#</th><th>Student</th><th>Achievements</th><th>GPA</th></tr></thead>
                        <tbody>
                        <?php $rank = 1; foreach ($top_students as $ts): ?>
                        <tr>
                            <td><span class="rank-badge"><?php echo $rank++; ?></span></td>
                            <td><?php echo htmlspecialchars($ts['name']); ?></td>
                            <td><?php echo $ts['ach_count']; ?></td>
                            <td><?php echo $ts['gpa'] ? number_format($ts['gpa'], 2) : 'N/A'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p style="color: var(--text-muted); text-align: center; padding: 2rem;">No data yet.</p>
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
