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
$success_msg = '';

// Handle profile save
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_profile'])) {
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $school_name = $conn->real_escape_string($_POST['school_name']);
    $grade = $conn->real_escape_string($_POST['grade']);
    $gpa = floatval($_POST['gpa']);

    $check = $conn->query("SELECT id FROM student_profiles WHERE user_id='$user_id'");
    if ($check && $check->num_rows > 0) {
        $conn->query("UPDATE student_profiles SET phone='$phone', address='$address', school_name='$school_name', grade='$grade', gpa='$gpa' WHERE user_id='$user_id'");
    } else {
        $conn->query("INSERT INTO student_profiles (user_id, phone, address, school_name, grade, gpa) VALUES ('$user_id', '$phone', '$address', '$school_name', '$grade', '$gpa')");
    }
    $success_msg = 'Profile saved successfully!';
}

// Handle marks save
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_marks'])) {
    $term = $conn->real_escape_string($_POST['term']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $marks_obtained = intval($_POST['marks_obtained']);
    $total_marks = intval($_POST['total_marks']);

    $conn->query("INSERT INTO student_marks (user_id, term, subject, marks_obtained, total_marks) VALUES ('$user_id', '$term', '$subject', '$marks_obtained', '$total_marks')");
    $success_msg = 'Marks added successfully!';
}

// Get profile
$profile = null;
$pr = $conn->query("SELECT * FROM student_profiles WHERE user_id='$user_id'");
if ($pr && $pr->num_rows > 0) $profile = $pr->fetch_assoc();

// Get marks
$marks_result = $conn->query("SELECT * FROM student_marks WHERE user_id='$user_id' ORDER BY term, subject");

// Get remarks
$remarks_result = $conn->query("SELECT r.*, u.name as teacher_name FROM teacher_remarks r JOIN users u ON r.teacher_id = u.id WHERE r.student_id='$user_id' ORDER BY r.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - SAAMS</title>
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
                <a href="dashboard_student.php" class="sidebar-link">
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
                <a href="profile.php" class="sidebar-link active">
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
            <div class="page-header animate-in">
                <h2>👤 My Profile</h2>
                <p>Manage your personal information and academic records</p>
            </div>

            <?php if ($success_msg): ?>
            <div class="alert-success animate-in"><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <!-- Profile Form -->
            <div class="card animate-in animate-in-delay-1" style="max-width: 700px; margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>📋 Personal Information</h3>
                    <p>Update your profile details</p>
                </div>
                <form method="POST">
                    <input type="hidden" name="save_profile" value="1">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" value="<?php echo htmlspecialchars($user_name); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($user_email); ?>" disabled>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" placeholder="e.g. +91 9876543210" value="<?php echo $profile ? htmlspecialchars($profile['phone']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Grade / Class</label>
                            <input type="text" name="grade" placeholder="e.g. 10th, 12th, B.Tech 2nd Year" value="<?php echo $profile ? htmlspecialchars($profile['grade']) : ''; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">School / College Name</label>
                        <input type="text" name="school_name" placeholder="e.g. Delhi Public School" value="<?php echo $profile ? htmlspecialchars($profile['school_name']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Address</label>
                        <textarea name="address" rows="2" placeholder="Your full address"><?php echo $profile ? htmlspecialchars($profile['address']) : ''; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">GPA (out of 10)</label>
                        <input type="number" name="gpa" step="0.01" min="0" max="10" placeholder="e.g. 8.50" value="<?php echo $profile ? $profile['gpa'] : ''; ?>">
                    </div>
                    <button type="submit">💾 Save Profile</button>
                </form>
            </div>

            <!-- Add Marks -->
            <div class="card animate-in animate-in-delay-2" style="max-width: 700px; margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>📝 Add Term Marks</h3>
                    <p>Record your academic performance</p>
                </div>
                <form method="POST">
                    <input type="hidden" name="save_marks" value="1">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Term</label>
                            <select name="term">
                                <option value="Term 1">Term 1</option>
                                <option value="Term 2">Term 2</option>
                                <option value="Midterm">Midterm</option>
                                <option value="Final">Final</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" placeholder="e.g. Mathematics" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Marks Obtained</label>
                            <input type="number" name="marks_obtained" min="0" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Total Marks</label>
                            <input type="number" name="total_marks" min="1" value="100">
                        </div>
                    </div>
                    <button type="submit">➕ Add Marks</button>
                </form>
            </div>

            <!-- Marks Table -->
            <?php if ($marks_result && $marks_result->num_rows > 0): ?>
            <div class="card animate-in animate-in-delay-3" style="max-width: 700px; margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h3>📊 My Marks</h3>
                    <p>Academic performance across terms</p>
                </div>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr><th>Term</th><th>Subject</th><th>Marks</th><th>Total</th><th>%</th></tr>
                        </thead>
                        <tbody>
                            <?php while ($m = $marks_result->fetch_assoc()): ?>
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

            <!-- Teacher Remarks -->
            <div class="card animate-in animate-in-delay-3" style="max-width: 700px; margin-bottom: 1.5rem;">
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
