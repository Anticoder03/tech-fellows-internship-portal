<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

$database = new Database();
$conn = $database->getConnection();

$total_users = (int) $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$active_students = (int) $conn->query("SELECT COUNT(*) FROM students WHERE status = 'active'")->fetchColumn();
$mentor_count = (int) $conn->query("SELECT COUNT(*) FROM mentors")->fetchColumn();

$recent_registrations = $conn->query(
    "SELECT u.first_name, u.last_name, u.role, u.created_at, s.status as student_status, m.department
     FROM users u
     LEFT JOIN students s ON s.user_id = u.id
     LEFT JOIN mentors m ON m.user_id = u.id
     ORDER BY u.created_at DESC
     LIMIT 5"
)->fetchAll();

$growth_rows = $conn->query(
    "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_key, COUNT(*) AS total
     FROM users
     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
     GROUP BY DATE_FORMAT(created_at, '%Y-%m')
     ORDER BY month_key ASC"
)->fetchAll();

$growth_labels = [];
$growth_values = [];
$months_lookup = [];
for ($i = 5; $i >= 0; $i--) {
    $month_key = date('Y-m', strtotime("first day of -{$i} month"));
    $months_lookup[$month_key] = date('M Y', strtotime("first day of -{$i} month"));
    $growth_values[$month_key] = 0;
}

foreach ($growth_rows as $row) {
    if (isset($growth_values[$row['month_key']])) {
        $growth_values[$row['month_key']] = (int) $row['total'];
    }
}

foreach ($months_lookup as $month_key => $label) {
    $growth_labels[] = $label;
    $growth_values_list[] = $growth_values[$month_key];
}

include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="mb-8 page-hero rounded-[2rem] p-6 shadow-glass soft-border md:p-8">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Administration</p>
            <h3 class="mt-2 text-2xl sm:text-3xl md:text-4xl font-semibold tracking-tight text-slate-900">Admin Dashboard</h3>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">Monitor platform growth, student activity, and mentor coverage through a cleaner, more expressive interface.</p>
        </div>
        <div class="grid grid-cols-2 gap-3 text-sm sm:grid-cols-3">
            <div class="rounded-2xl bg-white/70 px-4 py-3 shadow-sm soft-border">
                <div class="text-slate-500">Status</div>
                <div class="mt-1 font-semibold text-slate-900">All systems live</div>
            </div>
            <div class="rounded-2xl bg-white/70 px-4 py-3 shadow-sm soft-border">
                <div class="text-slate-500">Focus</div>
                <div class="mt-1 font-semibold text-slate-900">User operations</div>
            </div>
            <div class="col-span-2 rounded-2xl bg-white/70 px-4 py-3 shadow-sm soft-border sm:col-span-1">
                <div class="text-slate-500">Theme</div>
                <div class="mt-1 font-semibold text-slate-900">Glassmorphism</div>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        <div>
            <div class="glass-card flex items-center rounded-[1.75rem] px-5 py-6">
                <div class="rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 p-3 text-white shadow-lg shadow-indigo-500/25">
                    <i class="fa-solid fa-users text-2xl"></i>
                </div>
                <div class="mx-5">
                    <h4 class="text-3xl font-semibold tracking-tight text-slate-900"><?= $total_users ?></h4>
                    <div class="text-sm text-slate-500">Total Users</div>
                </div>
            </div>
        </div>

        <div>
            <div class="glass-card flex items-center rounded-[1.75rem] px-5 py-6">
                <div class="rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 p-3 text-white shadow-lg shadow-emerald-500/25">
                    <i class="fa-solid fa-user-graduate text-2xl"></i>
                </div>
                <div class="mx-5">
                    <h4 class="text-3xl font-semibold tracking-tight text-slate-900"><?= $active_students ?></h4>
                    <div class="text-sm text-slate-500">Active Students</div>
                </div>
            </div>
        </div>

        <div>
            <div class="glass-card flex items-center rounded-[1.75rem] px-5 py-6">
                <div class="rounded-2xl bg-gradient-to-br from-rose-500 to-pink-600 p-3 text-white shadow-lg shadow-rose-500/25">
                    <i class="fa-solid fa-chalkboard-user text-2xl"></i>
                </div>
                <div class="mx-5">
                    <h4 class="text-3xl font-semibold tracking-tight text-slate-900"><?= $mentor_count ?></h4>
                    <div class="text-sm text-slate-500">Mentors</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-8">
    <div class="flex flex-col gap-6 md:flex-row">
        <!-- Chart 1 -->
        <div class="glass-card w-full rounded-[1.75rem] p-6 md:w-2/3">
            <h4 class="mb-4 text-xl font-semibold text-slate-900">Internship Activity Over Time</h4>
            <canvas id="activityChart" height="100"></canvas>
        </div>
        <!-- Latest Users List -->
        <div class="glass-card w-full rounded-[1.75rem] p-6 md:w-1/3">
            <h4 class="mb-4 text-xl font-semibold text-slate-900">Recent Registrations</h4>
            <div class="flex flex-col space-y-4">
                <?php foreach ($recent_registrations as $registration): ?>
                    <div class="flex items-center rounded-2xl bg-white/60 p-3">
                        <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=<?= urlencode($registration['first_name'] . '+' . $registration['last_name']) ?>&background=random" alt="Avatar">
                        <div class="ml-4">
                            <h4 class="text-sm font-semibold text-slate-900"><?= htmlspecialchars($registration['first_name'] . ' ' . $registration['last_name']) ?></h4>
                            <span class="text-xs text-slate-500 capitalize">
                                <?= htmlspecialchars($registration['role']) ?> • Joined <?= date('M d', strtotime($registration['created_at'])) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('activityChart').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($growth_labels) ?>,
            datasets: [{
                label: 'New Registrations',
                data: <?= json_encode($growth_values_list) ?>,
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top'
                }
            }
        }
    });
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
