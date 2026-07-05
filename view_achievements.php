<?php
session_start();
include("config/db.php");

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User';
$role = $_SESSION['role'];
$is_admin = ($role == 'admin');

if ($is_admin) {
    $sql = "SELECT users.name, achievements.* 
            FROM achievements
            JOIN users ON achievements.student_id = users.id";
} else {
    $id = $_SESSION['user_id'];
    $sql = "SELECT * FROM achievements WHERE student_id='$id'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_admin ? 'All Achievements' : 'My Achievements'; ?> - SAAMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dark">

    <!-- Navbar -->
    <nav class="navbar">
        <a href="<?php echo $is_admin ? 'dashboard_admin.php' : 'dashboard_student.php'; ?>" class="navbar-brand">
            <div class="logo-icon">🎓</div>
            SAAMS
        </a>
        <div class="navbar-links">
            <span style="color: var(--text-secondary); font-size: 0.9rem;">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <span class="user-badge <?php echo $role; ?>"><?php echo ucfirst($role); ?></span>
            <a href="logout.php" class="btn btn-secondary" style="padding: 8px 20px; font-size: 0.85rem;">Logout</a>
        </div>
    </nav>

    <div class="dashboard-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-nav">
                <?php if ($is_admin): ?>
                    <a href="dashboard_admin.php" class="sidebar-link">
                        <span class="icon">📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="add_achievement.php" class="sidebar-link">
                        <span class="icon">➕</span>
                        <span>Add Achievement</span>
                    </a>
                    <a href="view_achievements.php" class="sidebar-link active">
                        <span class="icon">🏆</span>
                        <span>View Achievements</span>
                    </a>
                    <a href="#" class="sidebar-link">
                        <span class="icon">👥</span>
                        <span>Students</span>
                    </a>
                    <a href="#" class="sidebar-link">
                        <span class="icon">📋</span>
                        <span>Reports</span>
                    </a>
                    <a href="#" class="sidebar-link">
                        <span class="icon">📈</span>
                        <span>Analytics</span>
                    </a>
                <?php else: ?>
                    <a href="dashboard_student.php" class="sidebar-link">
                        <span class="icon">📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="view_achievements.php" class="sidebar-link active">
                        <span class="icon">🏆</span>
                        <span>My Achievements</span>
                    </a>
                    <a href="#" class="sidebar-link">
                        <span class="icon">👤</span>
                        <span>Profile</span>
                    </a>
                <?php endif; ?>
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
                <h2><?php echo $is_admin ? 'All Achievements' : 'My Achievements'; ?></h2>
                <p>Browse <?php echo $is_admin ? 'all recorded' : 'your recorded'; ?> achievements</p>
            </div>

            <!-- Filters -->
            <div class="filters-section animate-in animate-in-delay-1">
                <div class="filters-title">🔍 Filters</div>
                <div class="filters-row">
                    <div class="form-group">
                        <input type="search" placeholder="Search by activity name...">
                    </div>
                    <div class="form-group" style="flex: 0 0 160px;">
                        <label class="form-label">Category</label>
                        <select>
                            <option>All Categories</option>
                            <option>Sports</option>
                            <option>Technical</option>
                            <option>Cultural</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 0 0 160px;">
                        <label class="form-label">Level</label>
                        <select>
                            <option>All Levels</option>
                            <option>1st</option>
                            <option>2nd</option>
                            <option>3rd</option>
                            <option>Participation</option>
                        </select>
                    </div>
                    <div style="flex: 0 0 auto; padding-bottom: 2px;">
                        <button class="btn btn-secondary" style="padding: 10px 24px;" onclick="window.location.reload()">Reset Filters</button>
                    </div>
                </div>
            </div>

            <!-- Results -->
            <div class="results-bar animate-in animate-in-delay-2">
                <span>Showing <?php echo $result->num_rows; ?> achievements</span>
                <?php if (!$is_admin): ?>
                    <a href="add_achievement.php" class="btn btn-primary" style="padding: 8px 20px; font-size: 0.85rem;">➕ Export</a>
                <?php endif; ?>
            </div>

            <!-- Achievements Grid -->
            <div class="achievements-grid animate-in animate-in-delay-2">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="achievement-card">
                        <div class="achievement-thumb">🏆</div>
                        <div class="achievement-info" style="flex: 1;">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div>
                                    <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                                    <?php if ($is_admin && isset($row['name'])): ?>
                                        <div class="student-name"><?php echo htmlspecialchars($row['name']); ?></div>
                                    <?php endif; ?>
                                </div>
                                <span class="achievement-badge verified">Verified</span>
                            </div>
                            <div class="achievement-tags">
                                <span class="tag"><?php echo htmlspecialchars($row['category']); ?></span>
                                <span class="tag"><?php echo htmlspecialchars($row['level']); ?></span>
                                <span class="tag"><?php echo htmlspecialchars($row['date']); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </main>
    </div>

</body>
</html>