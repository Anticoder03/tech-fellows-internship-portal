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

// Get Students under this mentor
$query = "SELECT s.id, u.first_name, u.last_name, u.email, s.university, s.status, s.start_date 
          FROM students s 
          JOIN users u ON s.user_id = u.id 
          WHERE s.mentor_id = ? ORDER BY u.first_name ASC";
$stmt = $conn->prepare($query);
$stmt->execute([$mentor_id]);
$students = $stmt->fetchAll();

include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Mentor tools</p>
        <h3 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">My Students</h3>
    </div>
</div>

<div class="glass-card overflow-hidden rounded-[1.75rem]">
    <div class="border-b border-white/70 bg-white/60 px-6 py-4">
        <h4 class="text-lg font-semibold text-slate-900">Assigned Interns</h4>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200/70">
            <thead class="bg-white/70">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Student Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">University</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Start Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/70 bg-white/40">
                <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-sm text-slate-500">No students assigned to you yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=<?= urlencode($student['first_name'].'+'.$student['last_name']) ?>&background=random" alt="">
                                    </div>
                                    <div class="ml-4 min-w-0">
                                    <div class="text-sm font-medium text-gray-900 truncate"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></div>
                                    <div class="text-xs text-gray-500 truncate"><?= htmlspecialchars($student['email']) ?></div>
                                </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                <?= htmlspecialchars($student['university']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                <?= htmlspecialchars($student['start_date']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($student['status'] === 'active'): ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800">Active</span>
                                <?php elseif ($student['status'] === 'completed'): ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-sky-100 text-sky-800">Completed</span>
                                <?php else: ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-rose-100 text-rose-800">Terminated</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="/internship-portal/views/chat.php" class="text-sky-600 hover:text-sky-800"><i class="fa-solid fa-comment"></i> Message</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
