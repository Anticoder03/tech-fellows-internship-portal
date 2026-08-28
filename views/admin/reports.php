<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

$database = new Database();
$conn = $database->getConnection();

// System stats
$stats = [
    'students' => $conn->query("SELECT COUNT(*) FROM students")->fetchColumn(),
    'mentors' => $conn->query("SELECT COUNT(*) FROM mentors")->fetchColumn(),
    'tasks' => $conn->query("SELECT COUNT(*) FROM tasks")->fetchColumn(),
    'submissions' => $conn->query("SELECT COUNT(*) FROM assignments WHERE status = 'submitted' OR status = 'graded'")->fetchColumn(),
];

// Activity Log (Recent Assignments)
$query = "SELECT u.first_name, u.last_name, t.title, a.status, a.submitted_at 
          FROM assignments a
          JOIN students s ON a.student_id = s.id
          JOIN users u ON s.user_id = u.id
          JOIN tasks t ON a.task_id = t.id
          ORDER BY a.updated_at DESC LIMIT 10";
$recent_activity = $conn->query($query)->fetchAll();

include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Administration</p>
        <h3 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">System Reports</h3>
    </div>
    <button class="rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-500/25 transition hover:brightness-110" onclick="window.print()">
        <i class="fa-solid fa-file-pdf mr-2"></i> Export to PDF
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="glass-card rounded-[1.75rem] p-6 border-t-4 border-sky-500">
        <h4 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Total Students</h4>
        <p class="mt-2 text-3xl font-bold text-slate-900"><?= $stats['students'] ?></p>
    </div>
    <div class="glass-card rounded-[1.75rem] p-6 border-t-4 border-emerald-500">
        <h4 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Total Mentors</h4>
        <p class="mt-2 text-3xl font-bold text-slate-900"><?= $stats['mentors'] ?></p>
    </div>
    <div class="glass-card rounded-[1.75rem] p-6 border-t-4 border-amber-500">
        <h4 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Created Tasks</h4>
        <p class="mt-2 text-3xl font-bold text-slate-900"><?= $stats['tasks'] ?></p>
    </div>
    <div class="glass-card rounded-[1.75rem] p-6 border-t-4 border-violet-500">
        <h4 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Total Submissions</h4>
        <p class="mt-2 text-3xl font-bold text-slate-900"><?= $stats['submissions'] ?></p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Chart -->
    <div class="glass-card rounded-[1.75rem] p-6">
        <h4 class="mb-4 text-lg font-semibold text-slate-900">Platform Growth</h4>
        <canvas id="growthChart" height="200"></canvas>
    </div>

    <!-- Recent Activity -->
    <div class="glass-card rounded-[1.75rem] p-6">
        <h4 class="mb-4 text-lg font-semibold text-slate-900">Recent Submissions</h4>
        <ul class="divide-y divide-slate-200/70">
            <?php if(empty($recent_activity)): ?>
                <li class="py-4 text-center text-slate-500">No recent activity</li>
            <?php else: ?>
                <?php foreach($recent_activity as $act): ?>
                <li class="py-3 flex justify-between items-center">
                    <div>
                        <p class="text-sm font-medium text-slate-900"><?= htmlspecialchars($act['first_name'] . ' ' . $act['last_name']) ?></p>
                        <p class="text-xs text-slate-500">Task: <?= htmlspecialchars($act['title']) ?></p>
                    </div>
                    <div class="text-right">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $act['status'] === 'graded' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
                            <?= ucfirst($act['status']) ?>
                        </span>
                        <p class="mt-1 text-xs text-slate-400"><?= date('M d, Y', strtotime($act['submitted_at'])) ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</div>

<script>
    const ctx = document.getElementById('growthChart').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Mentors', 'Students', 'Tasks', 'Submissions'],
            datasets: [{
                label: 'Total Count',
                data: [<?= $stats['mentors'] ?>, <?= $stats['students'] ?>, <?= $stats['tasks'] ?>, <?= $stats['submissions'] ?>],
                backgroundColor: [
                    'rgba(16, 185, 129, 0.6)',
                    'rgba(59, 130, 246, 0.6)',
                    'rgba(245, 158, 11, 0.6)',
                    'rgba(139, 92, 246, 0.6)'
                ],
                borderColor: [
                    'rgb(16, 185, 129)',
                    'rgb(59, 130, 246)',
                    'rgb(245, 158, 11)',
                    'rgb(139, 92, 246)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
