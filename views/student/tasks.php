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

// Get Tasks and assignments status
$query = "
    SELECT t.id as task_id, t.title, t.description, t.due_date, a.id as assignment_id, a.status, a.grade 
    FROM tasks t
    LEFT JOIN assignments a ON t.id = a.task_id AND a.student_id = ?
    WHERE t.mentor_id = ?
    ORDER BY t.due_date DESC
";
$stmt = $conn->prepare($query);
$stmt->execute([$student_id, $mentor_id]);
$tasks = $stmt->fetchAll();

include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Student tools</p>
        <h3 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">My Tasks</h3>
    </div>
</div>

<div id="alert-box" class="hidden mb-4 rounded-2xl p-4 text-sm"></div>

<div class="grid grid-cols-1 gap-6">
    <?php if (empty($tasks)): ?>
        <div class="glass-card rounded-[1.75rem] p-6 text-center text-slate-500">
            No tasks assigned yet.
        </div>
    <?php else: ?>
        <?php foreach ($tasks as $task): ?>
            <div class="glass-card rounded-[1.75rem] border-l-4 p-6 <?= $task['status'] === 'submitted' ? 'border-emerald-500' : 'border-sky-500' ?>">
                <div class="flex flex-wrap justify-between items-start gap-3">
                    <div>
                        <h4 class="text-xl font-semibold text-slate-900"><?= htmlspecialchars($task['title']) ?></h4>
                        <p class="mt-1 text-sm text-slate-500">Due Date: <?= htmlspecialchars($task['due_date']) ?></p>
                    </div>
                    <div>
                        <?php if ($task['status'] === 'submitted'): ?>
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">Submitted</span>
                        <?php elseif ($task['status'] === 'graded'): ?>
                            <span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-semibold text-violet-800">Graded (<?= htmlspecialchars($task['grade']) ?>)</span>
                        <?php else: ?>
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">Pending</span>
                        <?php endif; ?>
                    </div>
                </div>
                <p class="mt-4 text-slate-600"><?= nl2br(htmlspecialchars($task['description'])) ?></p>
                
                <?php if (!$task['status'] || $task['status'] === 'pending'): ?>
                    <div class="mt-6 border-t border-white/70 pt-4">
                        <form class="submit-assignment-form flex flex-col space-y-4" enctype="multipart/form-data">
                            <input type="hidden" name="task_id" value="<?= $task['task_id'] ?>">
                            <input type="hidden" name="student_id" value="<?= $student_id ?>">
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-slate-700">Upload File (Optional)</label>
                                    <input type="file" name="assignment_file" class="block w-full rounded-2xl border border-slate-200 bg-white/80 text-sm text-slate-500 file:mr-4 file:rounded-xl file:border-0 file:bg-sky-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-sky-700 hover:file:bg-sky-100">
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-slate-700">Submission Link (Optional)</label>
                                    <input type="url" name="submission_link" placeholder="https://github.com/..." class="block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">
                                </div>
                            </div>
                            
                            <div class="text-right">
                                <button type="submit" class="inline-flex justify-center rounded-2xl border border-transparent bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-500/25 transition hover:brightness-110">
                                    Submit Assignment
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
$(document).ready(function() {
    $('.submit-assignment-form').on('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        var alertBox = $('#alert-box');
        
        $.ajax({
            url: '/internship-portal/controllers/StudentController.php?action=submit_assignment',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                        alertBox.removeClass('hidden bg-rose-50 text-rose-700 border-rose-200')
                            .addClass('bg-emerald-50 text-emerald-700 border border-emerald-200')
                            .text(response.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                        alertBox.removeClass('hidden bg-emerald-50 text-emerald-700 border-emerald-200')
                            .addClass('bg-rose-50 text-rose-700 border border-rose-200')
                            .text(response.message);
                }
            },
            error: function() {
                    alertBox.removeClass('hidden bg-emerald-50 text-emerald-700 border-emerald-200')
                        .addClass('bg-rose-50 text-rose-700 border border-rose-200')
                        .text("An error occurred during file upload.");
            }
        });
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
