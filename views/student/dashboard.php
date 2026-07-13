<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
requireStudent();

$database = new Database();
$conn = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Get Student ID
$stmt = $conn->prepare("SELECT id, mentor_id FROM students WHERE user_id = ?");
$stmt->execute([$user_id]);
$student = $stmt->fetch();
if (!$student) {
    die("Error: Student profile not found in database. Please ensure your profile is fully set up.");
}
$student_id = $student['id'];
$mentor_id = $student['mentor_id'];

// 1. Calculate Pending Tasks
$pending_query = "SELECT COUNT(*) FROM tasks t 
                  WHERE t.mentor_id = ? 
                  AND t.id NOT IN (SELECT task_id FROM assignments WHERE student_id = ?)";
$stmt = $conn->prepare($pending_query);
$stmt->execute([$mentor_id, $student_id]);
$pending_tasks = $stmt->fetchColumn();

// 2. Calculate Attendance Rate
$att_query = "SELECT 
                COUNT(*) as total_days,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days
              FROM attendance WHERE student_id = ?";
$stmt = $conn->prepare($att_query);
$stmt->execute([$student_id]);
$attendance_data = $stmt->fetch();
$attendance_rate = 0;
if ($attendance_data['total_days'] > 0) {
    $attendance_rate = round(($attendance_data['present_days'] / $attendance_data['total_days']) * 100);
}

// 3. Get Latest Grade
$grade_query = "SELECT grade FROM assignments WHERE student_id = ? AND status = 'graded' ORDER BY updated_at DESC LIMIT 1";
$stmt = $conn->prepare($grade_query);
$stmt->execute([$student_id]);
$latest_grade = $stmt->fetchColumn();
$display_grade = $latest_grade ? $latest_grade : 'N/A';

// 4. Upcoming Deadlines
$deadlines_query = "SELECT t.id, t.title, t.due_date 
                    FROM tasks t 
                    WHERE t.mentor_id = ? 
                    AND t.due_date >= CURDATE()
                    AND t.id NOT IN (SELECT task_id FROM assignments WHERE student_id = ?)
                    ORDER BY t.due_date ASC LIMIT 3";
$stmt = $conn->prepare($deadlines_query);
$stmt->execute([$mentor_id, $student_id]);
$upcoming_deadlines = $stmt->fetchAll();

// 5. Recent Activity
$activity_query = "
    (SELECT 'task' as type, t.title as detail, a.updated_at as date, a.status 
     FROM assignments a 
     JOIN tasks t ON a.task_id = t.id 
     WHERE a.student_id = ?)
    UNION
    (SELECT 'attendance' as type, status as detail, created_at as date, 'logged' as status 
     FROM attendance 
     WHERE student_id = ?)
    ORDER BY date DESC LIMIT 5
";
$stmt = $conn->prepare($activity_query);
$stmt->execute([$student_id, $student_id]);
$recent_activities = $stmt->fetchAll();

include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="page-hero" style="margin-bottom: 2rem;">
    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
        <div style="display: flex; align-items: center; justify-content: center; height: 48px; width: 48px; border-radius: 12px; background-color: var(--neo-primary); color: white; box-shadow: var(--neo-shadow-sm);">
            <i class="fa-solid fa-chart-line" style="font-size: 1.5rem;"></i>
        </div>
        <div>
            <h1 style="font-size: 1.875rem; font-weight: 700; margin: 0; color: var(--neo-text-primary);">Dashboard</h1>
            <p style="margin: 0.25rem 0 0; color: var(--neo-text-secondary); font-size: 0.95rem;">Track your internship progress and performance</p>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div style="display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); margin-bottom: 2rem;">
    <!-- Pending Tasks Card -->
    <div class="neo-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="display: flex; align-items: center; justify-content: center; height: 56px; width: 56px; border-radius: 14px; background-color: var(--neo-primary); color: white; box-shadow: var(--neo-shadow-sm);">
            <i class="fa-solid fa-list-check" style="font-size: 1.5rem;"></i>
        </div>
        <div>
            <h4 style="font-size: 1.75rem; font-weight: 700; margin: 0; color: var(--neo-primary);"><?= $pending_tasks ?></h4>
            <div style="color: var(--neo-text-secondary); font-size: 0.9rem;">Pending Tasks</div>
        </div>
    </div>

    <!-- Attendance Rate Card -->
    <div class="neo-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="display: flex; align-items: center; justify-content: center; height: 56px; width: 56px; border-radius: 14px; background-color: var(--neo-success); color: white; box-shadow: var(--neo-shadow-sm);">
            <i class="fa-solid fa-calendar-check" style="font-size: 1.5rem;"></i>
        </div>
        <div>
            <h4 style="font-size: 1.75rem; font-weight: 700; margin: 0; color: var(--neo-success);"><?= $attendance_rate ?>%</h4>
            <div style="color: var(--neo-text-secondary); font-size: 0.9rem;">Attendance Rate</div>
        </div>
    </div>

    <!-- Latest Grade Card -->
    <div class="neo-card" style="display: flex; align-items: center; gap: 1rem;">
        <div style="display: flex; align-items: center; justify-content: center; height: 56px; width: 56px; border-radius: 14px; background-color: var(--neo-warning); color: white; box-shadow: var(--neo-shadow-sm);">
            <i class="fa-solid fa-star" style="font-size: 1.5rem;"></i>
        </div>
        <div>
            <h4 style="font-size: 1.75rem; font-weight: 700; margin: 0; color: var(--neo-warning);"><?= htmlspecialchars($display_grade) ?></h4>
            <div style="color: var(--neo-text-secondary); font-size: 0.9rem;">Latest Grade</div>
        </div>
    </div>
</div>

<!-- Main Grid -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; grid-auto-flow: dense;">
    <!-- Upcoming Deadlines -->
    <div class="neo-panel" style="grid-column: 1;">
        <div class="neo-panel-header">
            <h3 style="margin: 0; color: var(--neo-text-primary);">Upcoming Deadlines</h3>
        </div>
        <div class="neo-panel-body">
            <?php if (empty($upcoming_deadlines)): ?>
                <p style="color: var(--neo-text-secondary); font-style: italic; margin: 0;">No upcoming deadlines.</p>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php foreach($upcoming_deadlines as $dl): ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 1rem; background-color: var(--neo-bg); border-radius: 12px; box-shadow: var(--neo-inset);">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <i class="fa-regular fa-clock" style="font-size: 1.25rem; color: var(--neo-primary);"></i>
                            <div>
                                <h5 style="font-size: 0.95rem; font-weight: 600; margin: 0; color: var(--neo-text-primary);"><?= htmlspecialchars($dl['title']) ?></h5>
                                <p style="font-size: 0.85rem; color: var(--neo-text-secondary); margin: 0.25rem 0 0;">Due: <?= date('M d, Y', strtotime($dl['due_date'])) ?></p>
                            </div>
                        </div>
                        <a href="/internship-portal/views/student/tasks.php" class="neo-btn neo-btn-primary neo-btn-sm">View</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="neo-panel" style="grid-column: 2;">
        <div class="neo-panel-header">
            <h3 style="margin: 0; color: var(--neo-text-primary);">Recent Activity</h3>
        </div>
        <div class="neo-panel-body">
            <?php if (empty($recent_activities)): ?>
                <p style="color: var(--neo-text-secondary); font-style: italic; margin: 0;">No recent activity found.</p>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <?php foreach($recent_activities as $act): ?>
                        <div style="border-left: 2px solid var(--neo-primary); padding-left: 1rem;">
                            <?php if($act['type'] === 'task'): ?>
                                <p style="font-size: 0.95rem; font-weight: 600; margin: 0; color: var(--neo-text-primary);">Task "<?= htmlspecialchars($act['detail']) ?>" <span class="neo-badge neo-badge-primary"><?= htmlspecialchars($act['status']) ?></span></p>
                            <?php else: ?>
                                <p style="font-size: 0.95rem; font-weight: 600; margin: 0; color: var(--neo-text-primary);">Attendance Logged</p>
                                <p style="font-size: 0.85rem; color: var(--neo-text-secondary); margin: 0.25rem 0 0;">Marked as <?= htmlspecialchars($act['detail']) ?></p>
                            <?php endif; ?>
                            <p style="font-size: 0.8rem; color: var(--neo-text-secondary); margin: 0.5rem 0 0;"><?= date('M d, Y g:i A', strtotime($act['date'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
