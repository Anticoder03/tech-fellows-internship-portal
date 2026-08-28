<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

$database = new Database();
$conn = $database->getConnection();

// Fetch all students
$query_students = "SELECT s.id as student_id, u.first_name, u.last_name, u.email, s.university, s.mentor_id,
                   mu.first_name as mentor_first_name, mu.last_name as mentor_last_name
                   FROM students s
                   JOIN users u ON s.user_id = u.id
                   LEFT JOIN mentors m ON s.mentor_id = m.id
                   LEFT JOIN users mu ON m.user_id = mu.id
                   WHERE s.status = 'active'
                   ORDER BY u.first_name ASC";
$stmt_students = $conn->prepare($query_students);
$stmt_students->execute();
$students = $stmt_students->fetchAll();

// Fetch all mentors
$query_mentors = "SELECT m.id as mentor_id, u.first_name, u.last_name, m.department
                  FROM mentors m
                  JOIN users u ON m.user_id = u.id
                  ORDER BY u.first_name ASC";
$stmt_mentors = $conn->prepare($query_mentors);
$stmt_mentors->execute();
$mentors = $stmt_mentors->fetchAll();

include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Administration</p>
        <h3 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Assign Mentors</h3>
    </div>
</div>

<div id="alert-box" class="hidden mb-4 rounded-2xl p-4 text-sm"></div>

<div class="glass-card overflow-hidden rounded-[1.75rem]">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/70 bg-white/60 px-4 sm:px-6 py-4">
        <h4 class="text-lg font-semibold text-slate-900">Active Students</h4>
        <input type="text" id="searchInput" placeholder="Search student..." class="w-full sm:w-auto rounded-2xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200/70">
            <thead class="bg-white/70">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Student Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">University</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Current Mentor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Assign New Mentor</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/70 bg-white/40">
                <?php foreach ($students as $student): ?>
                    <tr class="student-row hover:bg-white/60">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 student-name"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></div>
                            <div class="text-xs text-gray-500"><?= htmlspecialchars($student['email']) ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            <?= htmlspecialchars($student['university']) ?>
                        </td>
                        <td class="current-mentor-display px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            <?php if ($student['mentor_id']): ?>
                                <span class="px-2 inline-flex rounded-full bg-sky-100 text-xs leading-5 font-semibold text-sky-800">
                                    <?= htmlspecialchars($student['mentor_first_name'] . ' ' . $student['mentor_last_name']) ?>
                                </span>
                            <?php else: ?>
                                <span class="px-2 inline-flex rounded-full bg-rose-100 text-xs leading-5 font-semibold text-rose-800">
                                    Unassigned
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 sm:px-6 py-4">
                            <form class="assign-mentor-form flex flex-wrap items-center gap-2">
                                <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>">
                                <select name="mentor_id" class="flex-1 min-w-[160px] rounded-2xl border border-slate-200 bg-white/80 px-3 py-1.5 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100" required>
                                    <option value="">Select Mentor...</option>
                                    <?php foreach ($mentors as $mentor): ?>
                                        <option value="<?= $mentor['mentor_id'] ?>" <?= ($student['mentor_id'] == $mentor['mentor_id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name'] . ' (' . $mentor['department'] . ')') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 px-3 py-1.5 text-xs font-semibold text-white shadow-lg shadow-sky-500/25 transition hover:brightness-110">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('.student-row');

    rows.forEach(row => {
        let name = row.querySelector('.student-name').textContent.toLowerCase();
        if (name.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

$(document).ready(function() {
    $('.assign-mentor-form').on('submit', function(e) {
        e.preventDefault();
        let form = $(this);
        let btn = form.find('button');
        let select = form.find('select option:selected').text();
        
        btn.prop('disabled', true).text('...');
        
        $.ajax({
            url: '/internship-portal/controllers/AdminController.php?action=assign_mentor',
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    $('#alert-box').removeClass('hidden bg-rose-50 text-rose-700 border-rose-200')
                                   .addClass('bg-emerald-50 text-emerald-700 border border-emerald-200')
                                   .text(response.message);
                    
                    // Update UI optimistically
                    let displayTd = form.closest('tr').find('.current-mentor-display');
                    displayTd.html(`<span class="px-2 inline-flex rounded-full bg-sky-100 text-xs leading-5 font-semibold text-sky-800">${select.split('(')[0].trim()}</span>`);
                    
                    setTimeout(() => { $('#alert-box').addClass('hidden'); }, 3000);
                } else {
                    $('#alert-box').removeClass('hidden bg-emerald-50 text-emerald-700 border-emerald-200')
                                   .addClass('bg-rose-50 text-rose-700 border border-rose-200')
                                   .text(response.message);
                }
            },
            complete: function() {
                btn.prop('disabled', false).text('Update');
            }
        });
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
