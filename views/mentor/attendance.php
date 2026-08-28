<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
requireMentor();

$database = new Database();
$conn = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Get Mentor ID
$stmt = $conn->prepare("SELECT id FROM mentors WHERE user_id = ?");
$stmt->execute([$user_id]);
$mentor = $stmt->fetch();
if (!$mentor) {
    die("Error: Mentor profile not found in database. Please ensure your profile is fully set up.");
}
$mentor_id = $mentor['id'];

// Get all attendance for students under this mentor
$query = "SELECT a.id, a.date, a.status, u.first_name, u.last_name, s.university 
          FROM attendance a
          JOIN students s ON a.student_id = s.id
          JOIN users u ON s.user_id = u.id
          WHERE s.mentor_id = ?
          ORDER BY a.date DESC, u.first_name ASC
          LIMIT 50";
$stmt = $conn->prepare($query);
$stmt->execute([$mentor_id]);
$attendances = $stmt->fetchAll();

include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Mentor tools</p>
        <h3 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Student Attendance</h3>
    </div>
</div>

<div class="glass-card overflow-hidden rounded-[1.75rem]">
    <div class="flex items-center justify-between border-b border-white/70 bg-white/60 px-6 py-4">
        <h4 class="text-lg font-semibold text-slate-900">Recent Logs</h4>
        <!-- Filter could go here -->
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200/70">
            <thead class="bg-white/70">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Student Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/70 bg-white/40">
                <?php if (empty($attendances)): ?>
                    <tr>
                        <td colspan="3" class="px-6 py-4 whitespace-nowrap text-center text-sm text-slate-500">No attendance logs found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($attendances as $log): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                                <?= htmlspecialchars($log['date']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-slate-900"><?= htmlspecialchars($log['first_name'] . ' ' . $log['last_name']) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($log['status'] === 'present'): ?>
                                    <span class="px-2 inline-flex rounded-full bg-emerald-100 text-xs leading-5 font-semibold text-emerald-800">Present</span>
                                <?php elseif ($log['status'] === 'absent'): ?>
                                    <span class="px-2 inline-flex rounded-full bg-rose-100 text-xs leading-5 font-semibold text-rose-800">Absent</span>
                                <?php else: ?>
                                    <span class="px-2 inline-flex rounded-full bg-amber-100 text-xs leading-5 font-semibold text-amber-800">Leave</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
