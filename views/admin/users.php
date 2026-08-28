<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

$database = new Database();
$conn = $database->getConnection();

// Fetch all users with basic related data
$query = "SELECT u.id, u.role, u.first_name, u.last_name, u.email, u.created_at,
                 s.status as student_status, s.university, 
                 m.department
          FROM users u
          LEFT JOIN students s ON u.id = s.user_id
          LEFT JOIN mentors m ON u.id = m.user_id
          ORDER BY u.created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$users = $stmt->fetchAll();

include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Administration</p>
        <h3 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Manage Users</h3>
    </div>
    <button class="rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-2.5 font-semibold text-white shadow-lg shadow-sky-500/25 transition hover:brightness-110 text-sm sm:text-base">
        <i class="fa-solid fa-plus mr-2"></i> Add User Manually
    </button>
</div>

<div id="alert-box" class="hidden mb-4 rounded-2xl p-4 text-sm"></div>

<div class="glass-card overflow-hidden rounded-[1.75rem]">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/70 bg-white/60 px-4 sm:px-6 py-4">
        <h4 class="text-lg font-semibold text-slate-900">All Registered Users</h4>
        <input type="text" id="searchInput" placeholder="Search by name or email..." class="w-full sm:w-auto rounded-2xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200/70" id="usersTable">
            <thead class="bg-white/70">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Details</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/70 bg-white/40">
                <?php foreach ($users as $user): ?>
                    <tr class="user-row transition-colors hover:bg-white/60">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=<?= urlencode($user['first_name'].'+'.$user['last_name']) ?>&background=random" alt="">
                                </div>
                                <div class="ml-4 min-w-0">
                                    <div class="text-sm font-medium text-gray-900 user-name truncate"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></div>
                                    <div class="text-xs text-gray-500 user-email truncate"><?= htmlspecialchars($user['email']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                <?= $user['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 
                                   ($user['role'] === 'mentor' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') ?> uppercase">
                                <?= htmlspecialchars($user['role']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            <?php if ($user['role'] === 'student'): ?>
                                <?= htmlspecialchars($user['university']) ?>
                            <?php elseif ($user['role'] === 'mentor'): ?>
                                <?= htmlspecialchars($user['department']) ?>
                            <?php else: ?>
                                System Administrator
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if ($user['role'] === 'student'): ?>
                                <?php if ($user['student_status'] === 'active'): ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800">Active</span>
                                <?php elseif ($user['student_status'] === 'completed'): ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-sky-100 text-sky-800">Completed</span>
                                <?php else: ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-rose-100 text-rose-800">Terminated</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800">Active</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <?php if ($user['role'] === 'student' && $user['student_status'] === 'active'): ?>
                                <button onclick="markStudentComplete(<?= $user['id'] ?>)" class="text-green-600 hover:text-green-900 mr-3" title="Mark Internship as Completed">
                                    <i class="fa-solid fa-check-circle"></i>
                                </button>
                            <?php endif; ?>
                            <a href="/internship-portal/views/chat.php" class="text-indigo-600 hover:text-indigo-900 mr-3" title="Message"><i class="fa-solid fa-comment"></i></a>
                            <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                <button class="text-rose-600 hover:text-rose-900" title="Delete User"><i class="fa-solid fa-trash"></i></button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Simple client-side search
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('.user-row');

    rows.forEach(row => {
        let name = row.querySelector('.user-name').textContent.toLowerCase();
        let email = row.querySelector('.user-email').textContent.toLowerCase();
        
        if (name.includes(filter) || email.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

function markStudentComplete(userId) {
    if(confirm('Are you sure you want to mark this student as completed? This will generate their certificate.')) {
        $.ajax({
            url: '/internship-portal/controllers/AdminController.php?action=complete_student',
            type: 'POST',
            data: { user_id: userId },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    location.reload();
                } else {
                    alert(response.message);
                }
            }
        });
    }
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
