<?php
require_once __DIR__ . '/../../includes/session.php';
requireMentor();
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';

require_once __DIR__ . '/../../config/database.php';
$db = new Database();
$conn = $db->getConnection();
$user_id = $_SESSION['user_id'];

// Mentor record lookup
$mentorStmt = $conn->prepare("SELECT id, department FROM mentors WHERE user_id = ?");
$mentorStmt->execute([$user_id]);
$mentorRow = $mentorStmt->fetch();
$mentorId = $mentorRow ? $mentorRow['id'] : null;

// Stats
$studentCount = 0;
$pendingReviews = 0;
$avgAttendance = 0;

if ($mentorId) {
    $studentStmt = $conn->prepare("SELECT COUNT(*) FROM students WHERE mentor_id = ?");
    $studentStmt->execute([$mentorId]);
    $studentCount = (int) $studentStmt->fetchColumn();

    $pendingStmt = $conn->prepare("
        SELECT COUNT(*)
        FROM assignments a
        INNER JOIN tasks t ON t.id = a.task_id
        WHERE t.mentor_id = ? AND a.status = 'submitted'
    ");
    $pendingStmt->execute([$mentorId]);
    $pendingReviews = (int) $pendingStmt->fetchColumn();

    $attStmt = $conn->prepare("
        SELECT
            (SELECT COUNT(*) FROM attendance at
             INNER JOIN students s ON s.id = at.student_id
             WHERE s.mentor_id = ? AND at.status = 'present') * 100.0
            /
            GREATEST((SELECT COUNT(*) FROM attendance at
             INNER JOIN students s ON s.id = at.student_id
             WHERE s.mentor_id = ?), 1) AS pct
    ");
    $attStmt->execute([$mentorId, $mentorId]);
    $attRow = $attStmt->fetch();
    $avgAttendance = $attRow && $attRow['pct'] !== null ? round((float) $attRow['pct']) : 0;
}

// Recent submissions needing review
$recentStmt = $conn->prepare("
    SELECT a.id, a.status, a.submitted_at,
           u.first_name, u.last_name,
           t.title
    FROM assignments a
    INNER JOIN tasks t ON t.id = a.task_id
    INNER JOIN students s ON s.id = a.student_id
    INNER JOIN users u ON u.id = s.user_id
    WHERE t.mentor_id = ? AND a.status = 'submitted'
    ORDER BY a.submitted_at DESC
    LIMIT 6
");
$recentStmt->execute([$mentorId]);
$recentSubmissions = $recentStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="mb-8 page-hero rounded-[2rem] p-6 shadow-glass soft-border md:p-8">
    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Mentor workspace</p>
    <h3 class="mt-2 text-2xl sm:text-3xl md:text-4xl font-semibold tracking-tight text-slate-900">Mentor Dashboard</h3>
    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">Review student progress, keep task feedback moving, and monitor cohort performance.</p>
</div>

<div class="mt-4">
    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        <div>
            <div class="glass-card flex items-center rounded-[1.75rem] px-5 py-6">
                <div class="rounded-2xl bg-gradient-to-br from-sky-500 to-indigo-600 p-3 text-white shadow-lg shadow-sky-500/25">
                    <i class="fa-solid fa-users text-2xl"></i>
                </div>
                <div class="mx-5">
                    <h4 class="text-3xl font-semibold tracking-tight text-slate-900"><?= $studentCount ?></h4>
                    <div class="text-sm text-slate-500">My Students</div>
                </div>
            </div>
        </div>

        <div>
            <div class="glass-card flex items-center rounded-[1.75rem] px-5 py-6">
                <div class="rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 p-3 text-white shadow-lg shadow-amber-500/25">
                    <i class="fa-solid fa-tasks text-2xl"></i>
                </div>
                <div class="mx-5">
                    <h4 class="text-3xl font-semibold tracking-tight text-slate-900"><?= $pendingReviews ?></h4>
                    <div class="text-sm text-slate-500">Pending Reviews</div>
                </div>
            </div>
        </div>

        <div>
            <div class="glass-card flex items-center rounded-[1.75rem] px-5 py-6">
                <div class="rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 p-3 text-white shadow-lg shadow-emerald-500/25">
                    <i class="fa-solid fa-check-circle text-2xl"></i>
                </div>
                <div class="mx-5">
                    <h4 class="text-3xl font-semibold tracking-tight text-slate-900"><?= $avgAttendance ?>%</h4>
                    <div class="text-sm text-slate-500">Avg. Attendance</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-8">
    <div class="glass-card w-full rounded-[1.75rem] p-6">
        <div class="flex items-center justify-between mb-4">
            <h4 class="text-xl font-semibold text-slate-900">Recent Task Submissions</h4>
            <a href="/internship-portal/views/mentor/tasks.php" class="text-sm font-medium text-sky-600 hover:text-sky-800 transition">View all tasks</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/70">
                <thead class="bg-white/70">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Task</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Submitted On</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 bg-white/40">
                    <?php if (count($recentSubmissions) === 0): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-400">
                                <i class="fa-regular fa-folder-open text-3xl mb-2 block"></i>
                                No pending submissions right now. Great job!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentSubmissions as $rs): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=<?= urlencode($rs['first_name'] . ' ' . $rs['last_name']) ?>&background=random" alt="">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-slate-900"><?= htmlspecialchars($rs['first_name'] . ' ' . $rs['last_name']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-slate-900"><?= htmlspecialchars($rs['title']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                    <?= date('M j, Y g:i A', strtotime($rs['submitted_at'])) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-amber-100 text-amber-800">
                                        Pending
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="/internship-portal/views/mentor/tasks.php#submission-<?= (int) $rs['id'] ?>" class="text-sky-600 hover:text-sky-800">Review</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
