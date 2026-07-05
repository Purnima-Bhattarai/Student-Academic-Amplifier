<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Admin';
$teacher_id = $_SESSION['user_id'];
$success_msg = '';

// Add remark
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_remark'])) {
    $student_id = intval($_POST['student_id']);
    $remark = $conn->real_escape_string($_POST['remark']);
    $conn->query("INSERT INTO teacher_remarks (student_id, teacher_id, remark) VALUES ('$student_id', '$teacher_id', '$remark')");
    $success_msg = 'Remark added successfully!';
}

// Get selected student
$selected_student = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

// Get all students for dropdown
$students_result = $conn->query("SELECT id, name FROM users WHERE role='student' ORDER BY name");

// Get student report if selected
$student_info = null;
$student_achievements = null;
$student_marks = null;
$student_remarks = null;

if ($selected_student > 0) {
    $student_info = $conn->query("SELECT u.*, sp.phone, sp.address, sp.school_name, sp.grade, sp.gpa FROM users u LEFT JOIN student_profiles sp ON u.id = sp.user_id WHERE u.id='$selected_student'")->fetch_assoc();
    $student_achievements = $conn->query("SELECT * FROM achievements WHERE student_id='$selected_student' ORDER BY date DESC");
    $student_marks = $conn->query("SELECT * FROM student_marks WHERE user_id='$selected_student' ORDER BY term, subject");
    $student_remarks = $conn->query("SELECT r.*, u.name as teacher_name FROM teacher_remarks r JOIN users u ON r.teacher_id = u.id WHERE r.student_id='$selected_student' ORDER BY r.created_at DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - SAAMS</title>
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
                    <span>View Achievements</span>
                </a>
                <a href="students.php" class="sidebar-link">
                    <span class="icon">👥</span>
                    <span>Students</span>
                </a>
                <a href="reports.php" class="sidebar-link active">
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
                <h2>📋 Student Reports</h2>
                <p>View detailed reports and add remarks for students</p>
            </div>

            <?php if ($success_msg): ?>
            <div class="alert-success animate-in"><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <!-- Student Selector -->
            <div class="card animate-in animate-in-delay-1" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>🔍 Select Student</h3>
                </div>
                <form method="GET" class="filters-row">
                    <div class="form-group" style="flex: 1;">
                        <select name="student_id" onchange="this.form.submit()">
                            <option value="">-- Select a student --</option>
                            <?php while ($st = $students_result->fetch_assoc()): ?>
                            <option value="<?php echo $st['id']; ?>" <?php if($selected_student == $st['id']) echo 'selected'; ?>><?php echo htmlspecialchars($st['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </form>
            </div>

            <?php if ($student_info): ?>
            <!-- Student Profile Card -->
            <div class="card animate-in animate-in-delay-2" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>👤 <?php echo htmlspecialchars($student_info['name']); ?></h3>
                    <p><?php echo htmlspecialchars($student_info['email']); ?></p>
                </div>
                <div class="profile-summary-grid">
                    <div class="profile-item">
                        <span class="profile-label">🏫 School</span>
                        <span class="profile-value"><?php echo $student_info['school_name'] ? htmlspecialchars($student_info['school_name']) : 'N/A'; ?></span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">📚 Grade</span>
                        <span class="profile-value"><?php echo $student_info['grade'] ? htmlspecialchars($student_info['grade']) : 'N/A'; ?></span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">📈 GPA</span>
                        <span class="profile-value"><?php echo $student_info['gpa'] ? number_format($student_info['gpa'], 2) : 'N/A'; ?></span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">📍 Address</span>
                        <span class="profile-value"><?php echo $student_info['address'] ? htmlspecialchars($student_info['address']) : 'N/A'; ?></span>
                    </div>
                </div>
            </div>

            <!-- Achievements -->
            <div class="card animate-in animate-in-delay-2" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>🏆 Achievements</h3>
                </div>
                <?php if ($student_achievements && $student_achievements->num_rows > 0): ?>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr><th>Title</th><th>Category</th><th>Level</th><th>Date</th></tr></thead>
                        <tbody>
                        <?php while ($a = $student_achievements->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($a['title']); ?></td>
                            <td><span class="tag"><?php echo htmlspecialchars($a['category']); ?></span></td>
                            <td><span class="tag"><?php echo htmlspecialchars($a['level']); ?></span></td>
                            <td><?php echo htmlspecialchars($a['date']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p style="color: var(--text-muted); text-align: center; padding: 1rem;">No achievements.</p>
                <?php endif; ?>
            </div>

            <!-- Marks -->
            <?php if ($student_marks && $student_marks->num_rows > 0): ?>
            <div class="card animate-in animate-in-delay-3" style="margin-bottom: 1.5rem;">
                <div class="card-header"><h3>📊 Academic Marks</h3></div>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr><th>Term</th><th>Subject</th><th>Marks</th><th>Total</th><th>%</th></tr></thead>
                        <tbody>
                        <?php while ($m = $student_marks->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($m['term']); ?></td>
                            <td><?php echo htmlspecialchars($m['subject']); ?></td>
                            <td><?php echo $m['marks_obtained']; ?></td>
                            <td><?php echo $m['total_marks']; ?></td>
                            <td><?php echo round(($m['marks_obtained'] / $m['total_marks']) * 100, 1); ?>%</td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- Existing Remarks -->
            <div class="card animate-in animate-in-delay-3" style="margin-bottom: 1.5rem;">
                <div class="card-header"><h3>💬 Teacher Remarks</h3></div>
                <?php if ($student_remarks && $student_remarks->num_rows > 0): ?>
                    <?php while ($rem = $student_remarks->fetch_assoc()): ?>
                    <div class="remark-item">
                        <div class="remark-text">"<?php echo htmlspecialchars($rem['remark']); ?>"</div>
                        <div class="remark-author">— <?php echo htmlspecialchars($rem['teacher_name']); ?> <span class="remark-date"><?php echo date('M d, Y', strtotime($rem['created_at'])); ?></span></div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: var(--text-muted); text-align: center; padding: 1rem;">No remarks yet.</p>
                <?php endif; ?>
            </div>

            <!-- Add Remark -->
            <div class="card animate-in animate-in-delay-3" style="max-width: 600px;">
                <div class="card-header"><h3>✏️ Add Remark</h3><p>Write a remark for this student</p></div>
                <form method="POST">
                    <input type="hidden" name="add_remark" value="1">
                    <input type="hidden" name="student_id" value="<?php echo $selected_student; ?>">
                    <div class="form-group">
                        <label class="form-label">Remark</label>
                        <textarea name="remark" rows="3" placeholder="Write your feedback here..." required></textarea>
                    </div>
                    <button type="submit">💬 Submit Remark</button>
                </form>
            </div>
            <?php endif; ?>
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
