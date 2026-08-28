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

// Get all tasks created by this mentor
$query = "SELECT id, title, description, due_date FROM tasks WHERE mentor_id = ? ORDER BY due_date DESC";
$stmt = $conn->prepare($query);
$stmt->execute([$mentor_id]);
$tasks = $stmt->fetchAll();

include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Mentor tools</p>
        <h3 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Manage Tasks</h3>
    </div>
    <button onclick="$('#createTaskModal').removeClass('hidden')" class="rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-2.5 font-semibold text-white shadow-lg shadow-sky-500/25 transition hover:brightness-110">
        <i class="fa-solid fa-plus mr-2"></i> Create New Task
    </button>
</div>

<div id="alert-box" class="hidden mb-4 rounded-2xl p-4 text-sm"></div>

<div class="grid grid-cols-1 gap-6">
    <?php if (empty($tasks)): ?>
        <div class="glass-card rounded-[1.75rem] p-6 text-center text-slate-500">
            You haven't created any tasks yet.
        </div>
    <?php else: ?>
        <?php foreach ($tasks as $task): ?>
            <div class="glass-card overflow-hidden rounded-[1.75rem]">
                <div class="flex items-start justify-between border-b border-white/70 bg-white/60 p-6">
                    <div>
                        <h4 class="text-xl font-semibold text-slate-900"><?= htmlspecialchars($task['title']) ?></h4>
                        <p class="mt-1 text-sm text-slate-500">Due Date: <?= htmlspecialchars($task['due_date']) ?></p>
                    </div>
                </div>
                <div class="p-6">
                    <p class="mb-6 text-slate-600"><?= nl2br(htmlspecialchars($task['description'])) ?></p>
                    
                    <h5 class="mb-3 text-sm font-bold uppercase tracking-wider text-slate-700">Submissions</h5>
                    
                    <?php
                    // Get submissions for this task
                    $sub_query = "SELECT a.id as assignment_id, a.status, a.file_path, a.submission_link, a.submitted_at, a.grade, u.first_name, u.last_name 
                                  FROM assignments a 
                                  JOIN students s ON a.student_id = s.id 
                                  JOIN users u ON s.user_id = u.id 
                                  WHERE a.task_id = ?";
                    $sub_stmt = $conn->prepare($sub_query);
                    $sub_stmt->execute([$task['id']]);
                    $submissions = $sub_stmt->fetchAll();
                    ?>
                    
                    <?php if(empty($submissions)): ?>
                        <p class="text-sm text-gray-500 italic">No submissions yet.</p>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200/70 border border-white/70">
                                <thead class="bg-white/70">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium uppercase text-slate-500">Student</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium uppercase text-slate-500">Submitted At</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium uppercase text-slate-500">File / Link</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium uppercase text-slate-500">Status</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium uppercase text-slate-500">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200/70 bg-white/40">
                                    <?php foreach($submissions as $sub): ?>
                                    <tr>
                                        <td class="px-4 py-2 text-sm text-slate-900"><?= htmlspecialchars($sub['first_name'] . ' ' . $sub['last_name']) ?></td>
                                        <td class="px-4 py-2 text-sm text-slate-500"><?= htmlspecialchars($sub['submitted_at']) ?></td>
                                        <td class="px-4 py-2 text-sm">
                                            <?php if($sub['file_path']): ?>
                                                <a href="/internship-portal/uploads/submissions/<?= htmlspecialchars($sub['file_path']) ?>" download class="block text-sky-600 hover:underline"><i class="fa-solid fa-download"></i> Download File</a>
                                            <?php endif; ?>
                                            <?php if($sub['submission_link']): ?>
                                                <a href="<?= htmlspecialchars($sub['submission_link']) ?>" target="_blank" class="block text-indigo-600 hover:underline"><i class="fa-solid fa-external-link-alt"></i> View Link</a>
                                            <?php endif; ?>
                                            <?php if(!$sub['file_path'] && !$sub['submission_link']): ?>
                                                <span class="text-slate-400">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-2 text-sm">
                                            <?php if($sub['status'] === 'graded'): ?>
                                                <span class="px-2 inline-flex rounded-full bg-emerald-100 text-xs leading-5 font-semibold text-emerald-800">Graded (<?= htmlspecialchars($sub['grade']) ?>)</span>
                                            <?php else: ?>
                                                <span class="px-2 inline-flex rounded-full bg-amber-100 text-xs leading-5 font-semibold text-amber-800">Pending Review</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-2 text-sm">
                                            <?php if($sub['status'] !== 'graded'): ?>
                                            <button onclick="openGradeModal(<?= $sub['assignment_id'] ?>)" class="text-sky-600 hover:text-sky-800">Grade</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Create Task Modal -->
<div id="createTaskModal" class="hidden fixed inset-0 z-50 h-full w-full overflow-y-auto bg-slate-950/40 backdrop-blur-sm">
    <div class="relative top-20 mx-auto w-[90%] max-w-lg rounded-[1.75rem] border border-white/70 bg-white/80 p-5 shadow-2xl">
        <div class="mt-3">
            <h3 class="mb-4 text-lg font-medium leading-6 text-slate-900">Create New Task</h3>
            <form id="createTaskForm">
                <input type="hidden" name="mentor_id" value="<?= $mentor_id ?>">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700">Task Title</label>
                    <input type="text" name="title" required class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/90 px-3 py-2 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700">Description</label>
                    <textarea name="description" rows="4" required class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/90 px-3 py-2 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700">Due Date</label>
                    <input type="date" name="due_date" required class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/90 px-3 py-2 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="$('#createTaskModal').addClass('hidden')" class="rounded-2xl bg-slate-200 px-4 py-2 text-slate-800 transition hover:bg-slate-300">Cancel</button>
                    <button type="submit" class="rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-2 text-white shadow-lg shadow-sky-500/25 transition hover:brightness-110">Create Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Grade Modal -->
<div id="gradeModal" class="hidden fixed inset-0 z-50 h-full w-full overflow-y-auto bg-slate-950/40 backdrop-blur-sm">
    <div class="relative top-20 mx-auto w-[90%] max-w-sm rounded-[1.75rem] border border-white/70 bg-white/80 p-5 shadow-2xl">
        <div class="mt-3">
            <h3 class="mb-4 text-lg font-medium leading-6 text-slate-900">Grade Assignment</h3>
            <form id="gradeForm">
                <input type="hidden" name="assignment_id" id="grade_assignment_id">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700">Grade</label>
                    <select name="grade" required class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/90 px-3 py-2 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">
                        <option value="A+">A+</option>
                        <option value="A">A</option>
                        <option value="B+">B+</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="F">F</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700">Feedback (Optional)</label>
                    <textarea name="feedback" rows="3" class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/90 px-3 py-2 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100"></textarea>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="$('#gradeModal').addClass('hidden')" class="rounded-2xl bg-slate-200 px-4 py-2 text-slate-800 transition hover:bg-slate-300">Cancel</button>
                    <button type="submit" class="rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600 px-4 py-2 text-white shadow-lg shadow-emerald-500/25 transition hover:brightness-110">Submit Grade</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openGradeModal(id) {
    $('#grade_assignment_id').val(id);
    $('#gradeModal').removeClass('hidden');
}

$(document).ready(function() {
    // Create Task
    $('#createTaskForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '/internship-portal/controllers/MentorController.php?action=create_task',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if(res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                }
            }
        });
    });

    // Grade Assignment
    $('#gradeForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '/internship-portal/controllers/MentorController.php?action=grade_assignment',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if(res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                }
            }
        });
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
