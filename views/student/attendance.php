<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
requireStudent();

$database = new Database();
$conn = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Get Student ID
$stmt = $conn->prepare("SELECT id FROM students WHERE user_id = ?");
$stmt->execute([$user_id]);
$student = $stmt->fetch();
if (!$student) {
    die("Error: Student profile not found in database. Please ensure your profile is fully set up.");
}
$student_id = $student['id'];

// Get Attendance History
$query = "SELECT date, status, remarks FROM attendance WHERE student_id = ? ORDER BY date DESC LIMIT 30";
$stmt = $conn->prepare($query);
$stmt->execute([$student_id]);
$attendance_records = $stmt->fetchAll();

// Check if marked today
$today = date('Y-m-d');
$marked_today = false;
foreach ($attendance_records as $record) {
    if ($record['date'] === $today) {
        $marked_today = true;
        break;
    }
}

include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Student tools</p>
        <h3 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Attendance</h3>
    </div>
</div>

<div id="alert-box" class="hidden mb-4 rounded-2xl p-4 text-sm"></div>

<div class="glass-card rounded-[1.75rem] p-6 mb-8 text-center">
    <h4 class="mb-2 text-xl font-semibold text-slate-900">Today's Attendance (<?= date('M d, Y') ?>)</h4>
    <?php if ($marked_today): ?>
        <div class="inline-flex items-center justify-center rounded-full bg-emerald-100 px-4 py-2 text-sm font-medium text-emerald-700 shadow-sm">
            <i class="fa-solid fa-check-circle mr-2"></i> Attendance Already Marked
        </div>
    <?php else: ?>
        <form id="markAttendanceForm" class="inline-block">
            <input type="hidden" name="student_id" value="<?= $student_id ?>">
            <input type="hidden" name="status" value="present">
            <button type="submit" class="inline-flex items-center justify-center rounded-2xl border border-transparent bg-gradient-to-r from-sky-500 to-indigo-600 px-6 py-3 text-base font-semibold text-white shadow-lg shadow-sky-500/25 transition hover:brightness-110">
                Mark as Present
            </button>
        </form>
    <?php endif; ?>
</div>

<div class="glass-card overflow-hidden rounded-[1.75rem]">
    <div class="border-b border-white/70 bg-white/60 px-6 py-4">
        <h4 class="text-lg font-semibold text-slate-900">Recent Attendance Records</h4>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200/70">
            <thead class="bg-white/70">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Remarks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/70 bg-white/40">
                <?php if (empty($attendance_records)): ?>
                    <tr>
                        <td colspan="3" class="px-6 py-4 whitespace-nowrap text-center text-sm text-slate-500">No records found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($attendance_records as $record): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900"><?= htmlspecialchars($record['date']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($record['status'] === 'present'): ?>
                                    <span class="px-2 inline-flex rounded-full bg-emerald-100 text-xs leading-5 font-semibold text-emerald-800">Present</span>
                                <?php elseif ($record['status'] === 'absent'): ?>
                                    <span class="px-2 inline-flex rounded-full bg-rose-100 text-xs leading-5 font-semibold text-rose-800">Absent</span>
                                <?php else: ?>
                                    <span class="px-2 inline-flex rounded-full bg-amber-100 text-xs leading-5 font-semibold text-amber-800">Leave</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500"><?= htmlspecialchars($record['remarks'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#markAttendanceForm').on('submit', function(e) {
        e.preventDefault();
        
        var alertBox = $('#alert-box');
        var btn = $(this).find('button');
        btn.prop('disabled', true).text('Marking...');
        
        $.ajax({
            url: '/internship-portal/controllers/StudentController.php?action=mark_attendance',
            type: 'POST',
            data: $(this).serialize(),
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
                    btn.prop('disabled', false).text('Mark as Present');
                }
            },
            error: function() {
                    alertBox.removeClass('hidden bg-emerald-50 text-emerald-700 border-emerald-200')
                        .addClass('bg-rose-50 text-rose-700 border border-rose-200')
                        .text("An error occurred.");
                btn.prop('disabled', false).text('Mark as Present');
            }
        });
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
