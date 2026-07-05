<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Student';
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';

// Get profile info
$profile = null;
$profile_sql = "SELECT * FROM student_profiles WHERE user_id='$user_id'";
$profile_result = $conn->query($profile_sql);
if ($profile_result && $profile_result->num_rows > 0) {
    $profile = $profile_result->fetch_assoc();
}

// Get achievement count
$ach_count = 0;
$ach_sql = "SELECT COUNT(*) as total FROM achievements WHERE student_id='$user_id'";
$ach_result = $conn->query($ach_sql);
if ($ach_result) {
    $ach_count = $ach_result->fetch_assoc()['total'];
}

// Get recent achievements
$recent_sql = "SELECT * FROM achievements WHERE student_id='$user_id' ORDER BY date DESC LIMIT 5";
$recent_result = $conn->query($recent_sql);

// Get category breakdown
$cat_sql = "SELECT category, COUNT(*) as cnt FROM achievements WHERE student_id='$user_id' GROUP BY category";
$cat_result = $conn->query($cat_sql);
$categories = [];
if ($cat_result) {
    while ($row = $cat_result->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Get teacher remarks
$remarks_sql = "SELECT r.*, u.name as teacher_name FROM teacher_remarks r JOIN users u ON r.teacher_id = u.id WHERE r.student_id='$user_id' ORDER BY r.created_at DESC LIMIT 5";
$remarks_result = $conn->query($remarks_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - SAAMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dark">

    <nav class="navbar">
        <a href="dashboard_student.php" class="navbar-brand">
            <div class="logo-icon">🎓</div>
            SAAMS
        </a>
        <div class="navbar-links">
            <span style="color: var(--text-secondary); font-size: 0.9rem;">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <span class="user-badge student">Student</span>
            <a href="#" onclick="confirmLogout()" class="btn btn-secondary" style="padding: 8px 20px; font-size: 0.85rem;">Logout</a>
        </div>
    </nav>

    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="sidebar-nav">
                <a href="dashboard_student.php" class="sidebar-link active">
                    <span class="icon">📊</span>
                    <span>Dashboard</span>
                </a>
                <a href="add_achievement.php" class="sidebar-link">
                    <span class="icon">➕</span>
                    <span>Add Achievement</span>
                </a>
                <a href="view_achievements.php" class="sidebar-link">
                    <span class="icon">🏆</span>
                    <span>My Achievements</span>
                </a>
                <a href="profile.php" class="sidebar-link">
                    <span class="icon">👤</span>
                    <span>Profile</span>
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
            <!-- Welcome Banner -->
            <div class="welcome-banner animate-in">
                <h2>Welcome back, <?php echo htmlspecialchars($user_name); ?>! 👋</h2>
                <p>Track and celebrate your achievements. Keep pushing for excellence!</p>
            </div>

            <!-- Profile Summary Card -->
            <div class="stats-grid animate-in animate-in-delay-1">
                <div class="stat-card">
                    <div class="stat-label">Total Achievements</div>
                    <div class="stat-value"><?php echo $ach_count; ?></div>
                    <div class="stat-icon">🏅</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">School</div>
                    <div class="stat-value" style="font-size:1rem;"><?php echo $profile ? htmlspecialchars($profile['school_name']) : 'Not set'; ?></div>
                    <div class="stat-icon">🏫</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Grade / Class</div>
                    <div class="stat-value"><?php echo $profile ? htmlspecialchars($profile['grade']) : 'N/A'; ?></div>
                    <div class="stat-icon">📚</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">GPA</div>
                    <div class="stat-value"><?php echo $profile ? number_format($profile['gpa'], 2) : '0.00'; ?></div>
                    <div class="stat-icon">📈</div>
                </div>
            </div>

            <!-- Student Info Card -->
            <div class="card animate-in animate-in-delay-2" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>📋 My Profile Summary</h3>
                    <p>Your personal information at a glance</p>
                </div>
                <div class="profile-summary-grid">
                    <div class="profile-item">
                        <span class="profile-label">👤 Name</span>
                        <span class="profile-value"><?php echo htmlspecialchars($user_name); ?></span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">✉ Email</span>
                        <span class="profile-value"><?php echo htmlspecialchars($user_email); ?></span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">📞 Phone</span>
                        <span class="profile-value"><?php echo $profile ? htmlspecialchars($profile['phone']) : 'Not set'; ?></span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">📍 Address</span>
                        <span class="profile-value"><?php echo $profile ? htmlspecialchars($profile['address']) : 'Not set'; ?></span>
                    </div>
                </div>
                <div style="margin-top: 1rem;">
                    <a href="profile.php" class="btn btn-primary" style="padding: 8px 20px; font-size: 0.85rem;">✏️ Edit Profile</a>
                </div>
            </div>

            <!-- Category Breakdown -->
            <div class="card animate-in animate-in-delay-2" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>📊 Category Breakdown</h3>
                    <p>Your achievements by type</p>
                </div>
                <?php if (count($categories) > 0): ?>
                <div class="category-bars">
                    <?php foreach ($categories as $cat): ?>
                    <div class="category-bar-item">
                        <div class="category-bar-label">
                            <span><?php echo htmlspecialchars($cat['category']); ?></span>
                            <span class="category-bar-count"><?php echo $cat['cnt']; ?></span>
                        </div>
                        <div class="category-bar-track">
                            <div class="category-bar-fill" style="width: <?php echo min(($cat['cnt'] / max($ach_count, 1)) * 100, 100); ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p style="color: var(--text-muted); text-align: center; padding: 2rem;">No achievements yet. Start adding!</p>
                <?php endif; ?>
            </div>

            <!-- Recent Achievements -->
            <div class="card animate-in animate-in-delay-3" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>🏆 Recent Achievements</h3>
                    <p>Your latest accomplishments</p>
                </div>
                <?php if ($recent_result && $recent_result->num_rows > 0): ?>
                    <?php while ($ach = $recent_result->fetch_assoc()): ?>
                    <div class="achievement-list-item">
                        <h4><?php echo htmlspecialchars($ach['title']); ?></h4>
                        <div class="achievement-meta">
                            <span><span class="label">Category:</span> <?php echo htmlspecialchars($ach['category']); ?></span>
                            <span><span class="label">Level:</span> <?php echo htmlspecialchars($ach['level']); ?></span>
                            <span><span class="label">Date:</span> <?php echo htmlspecialchars($ach['date']); ?></span>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: var(--text-muted); text-align: center; padding: 2rem;">No achievements recorded yet.</p>
                <?php endif; ?>
            </div>

            <!-- Teacher Remarks -->
            <div class="card animate-in animate-in-delay-3" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>💬 Teacher Remarks</h3>
                    <p>Feedback from your teachers</p>
                </div>
                <?php if ($remarks_result && $remarks_result->num_rows > 0): ?>
                    <?php while ($rem = $remarks_result->fetch_assoc()): ?>
                    <div class="remark-item">
                        <div class="remark-text">"<?php echo htmlspecialchars($rem['remark']); ?>"</div>
                        <div class="remark-author">— <?php echo htmlspecialchars($rem['teacher_name']); ?> <span class="remark-date"><?php echo date('M d, Y', strtotime($rem['created_at'])); ?></span></div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: var(--text-muted); text-align: center; padding: 2rem;">No remarks yet.</p>
                <?php endif; ?>
            </div>

            <!-- Quick Actions -->
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="add_achievement.php" class="btn btn-primary">➕ Add Achievement</a>
                <a href="view_achievements.php" class="btn btn-secondary">🏆 My Achievements</a>
                <a href="profile.php" class="btn btn-secondary">👤 Edit Profile</a>
            </div>
        </main>
    </div>

    <!-- Logout Confirmation Modal -->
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
