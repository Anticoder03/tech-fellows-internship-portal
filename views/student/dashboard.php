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

<div class="page-hero mb-6 overflow-hidden rounded-[2rem] border border-white/70 p-6 shadow-[0_20px_60px_rgba(15,23,42,0.08)] sm:p-8">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
        <div class="max-w-2xl">
            <p class="section-label">Student overview</p>
        <h1 class="mt-3 text-2xl sm:text-3xl lg:text-4xl font-semibold tracking-tight text-slate-900">Your internship, organized in one place</h1>
        <p class="mt-3 max-w-xl text-sm leading-6 text-slate-600 sm:text-base">See your progress, upcoming work, attendance, and recent activity at a glance with a cleaner, faster dashboard.</p>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:min-w-[300px]">
            <div class="rounded-2xl border border-white/70 bg-white/70 px-4 py-3 shadow-sm backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Tasks</p>
                <p class="mt-2 text-2xl font-bold text-slate-900"><?= (int) $pending_tasks ?></p>
            </div>
            <div class="rounded-2xl border border-white/70 bg-white/70 px-4 py-3 shadow-sm backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Attendance</p>
                <p class="mt-2 text-2xl font-bold text-slate-900"><?= (int) $attendance_rate ?>%</p>
            </div>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3 mb-6">
    <!-- Pending Tasks Card -->
    <div class="stat-card p-5">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 to-indigo-600 text-white shadow-lg shadow-sky-500/30">
                <i class="fa-solid fa-list-check text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">Pending tasks</p>
                <h4 class="mt-1 text-3xl font-bold text-slate-900"><?= (int) $pending_tasks ?></h4>
            </div>
        </div>
    </div>

    <!-- Attendance Rate Card -->
    <div class="stat-card p-5">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-500 text-white shadow-lg shadow-emerald-500/30">
                <i class="fa-solid fa-calendar-check text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">Attendance rate</p>
                <h4 class="mt-1 text-3xl font-bold text-slate-900"><?= (int) $attendance_rate ?>%</h4>
            </div>
        </div>
    </div>

    <!-- Latest Grade Card -->
    <div class="stat-card p-5 sm:col-span-2 xl:col-span-1">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 text-white shadow-lg shadow-amber-500/30">
                <i class="fa-solid fa-star text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">Latest grade</p>
                <h4 class="mt-1 text-3xl font-bold text-slate-900"><?= htmlspecialchars($display_grade) ?></h4>
            </div>
        </div>
    </div>
</div>

<!-- Main Grid -->
<div class="grid gap-6 xl:grid-cols-2">
    <!-- Upcoming Deadlines -->
    <div class="glass-card rounded-[1.75rem] overflow-hidden">
        <div class="flex items-center justify-between border-b border-white/70 bg-white/60 px-6 py-4">
            <h3 class="text-lg font-semibold text-slate-900">Upcoming deadlines</h3>
            <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700">Next 3</span>
        </div>
        <div class="p-6">
            <?php if (empty($upcoming_deadlines)): ?>
                <div class="rounded-2xl border border-dashed border-slate-200 bg-white/60 p-6 text-sm text-slate-500">No upcoming deadlines right now.</div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach($upcoming_deadlines as $dl): ?>
                    <div class="flex items-center justify-between rounded-2xl border border-white/70 bg-white/70 px-4 py-4 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                                <i class="fa-regular fa-clock"></i>
                            </div>
                            <div>
                                <h5 class="text-sm font-semibold text-slate-900"><?= htmlspecialchars($dl['title']) ?></h5>
                                <p class="mt-1 text-xs text-slate-500">Due <?= date('M d, Y', strtotime($dl['due_date'])) ?></p>
                            </div>
                        </div>
                        <a href="/internship-portal/views/student/tasks.php" class="rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow-lg shadow-sky-500/25 transition hover:brightness-110">Open</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="glass-card rounded-[1.75rem] overflow-hidden">
        <div class="flex items-center justify-between border-b border-white/70 bg-white/60 px-6 py-4">
            <h3 class="text-lg font-semibold text-slate-900">Recent activity</h3>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Live feed</span>
        </div>
        <div class="p-6">
            <?php if (empty($recent_activities)): ?>
                <div class="rounded-2xl border border-dashed border-slate-200 bg-white/60 p-6 text-sm text-slate-500">No recent activity yet.</div>
            <?php else: ?>
                <div class="space-y-5">
                    <?php foreach($recent_activities as $act): ?>
                        <div class="relative border-l border-sky-200 pl-4">
                            <div class="absolute -left-[5px] top-1 h-2.5 w-2.5 rounded-full bg-sky-500"></div>
                            <?php if($act['type'] === 'task'): ?>
                                <p class="text-sm font-semibold text-slate-900">Task "<?= htmlspecialchars($act['detail']) ?>" <span class="ml-2 inline-flex rounded-full bg-sky-50 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-sky-700"><?= htmlspecialchars($act['status']) ?></span></p>
                            <?php else: ?>
                                <p class="text-sm font-semibold text-slate-900">Attendance logged</p>
                                <p class="mt-1 text-sm text-slate-500">Marked as <?= htmlspecialchars($act['detail']) ?></p>
                            <?php endif; ?>
                            <p class="mt-2 text-xs text-slate-400"><?= date('M d, Y g:i A', strtotime($act['date'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
