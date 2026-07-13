<?php
$role = getUserRole();
$current_page = basename($_SERVER['PHP_SELF']);
?>
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 z-30 w-72 overflow-y-auto transition duration-300 transform glass-panel lg:translate-x-0 lg:static lg:inset-0 -translate-x-full" id="sidebar">
        <div class="flex items-center justify-between px-6 pt-6">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 to-indigo-600 text-white shadow-lg shadow-sky-500/30">
                    <i class="fa-solid fa-graduation-cap text-xl"></i>
                </div>
                <div>
                    <span class="block text-xl font-semibold text-slate-900">InternPortal</span>
                    <span class="block text-xs uppercase tracking-[0.24em] text-slate-500">Modern dashboard</span>
                </div>
            </div>
        </div>

        <nav class="mt-8 px-4 pb-6 space-y-2">
            <a class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-600 transition duration-200 hover:bg-white/70 hover:text-slate-900 <?= $current_page == 'dashboard.php' ? 'sidebar-active' : '' ?>" href="/internship-portal/views/<?= $role ?>/dashboard.php">
                <i class="fa-solid fa-chart-pie w-5 text-sky-500"></i>
                <span>Dashboard</span>
            </a>

            <?php if ($role === 'admin'): ?>
                <a class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-600 transition duration-200 hover:bg-white/70 hover:text-slate-900 <?= $current_page == 'users.php' ? 'sidebar-active' : '' ?>" href="/internship-portal/views/admin/users.php">
                    <i class="fa-solid fa-users w-5 text-indigo-500"></i>
                    <span>Manage Users</span>
                </a>
                <a class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-600 transition duration-200 hover:bg-white/70 hover:text-slate-900 <?= $current_page == 'assign_mentors.php' ? 'sidebar-active' : '' ?>" href="/internship-portal/views/admin/assign_mentors.php">
                    <i class="fa-solid fa-user-tag w-5 text-fuchsia-500"></i>
                    <span>Assign Mentors</span>
                </a>
                <a class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-600 transition duration-200 hover:bg-white/70 hover:text-slate-900 <?= $current_page == 'reports.php' ? 'sidebar-active' : '' ?>" href="/internship-portal/views/admin/reports.php">
                    <i class="fa-solid fa-file-invoice w-5 text-emerald-500"></i>
                    <span>Reports</span>
                </a>
            <?php endif; ?>

            <?php if ($role === 'mentor'): ?>
                <a class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-600 transition duration-200 hover:bg-white/70 hover:text-slate-900" href="/internship-portal/views/mentor/students.php">
                    <i class="fa-solid fa-user-graduate w-5 text-cyan-500"></i>
                    <span>My Students</span>
                </a>
                <a class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-600 transition duration-200 hover:bg-white/70 hover:text-slate-900" href="/internship-portal/views/mentor/tasks.php">
                    <i class="fa-solid fa-list-check w-5 text-amber-500"></i>
                    <span>Manage Tasks</span>
                </a>
                <a class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-600 transition duration-200 hover:bg-white/70 hover:text-slate-900" href="/internship-portal/views/mentor/attendance.php">
                    <i class="fa-solid fa-calendar-check w-5 text-emerald-500"></i>
                    <span>Attendance</span>
                </a>
            <?php endif; ?>

            <?php if ($role === 'student'): ?>
                <a class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-600 transition duration-200 hover:bg-white/70 hover:text-slate-900" href="/internship-portal/views/student/tasks.php">
                    <i class="fa-solid fa-list-check w-5 text-indigo-500"></i>
                    <span>My Tasks</span>
                </a>
                <a class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-600 transition duration-200 hover:bg-white/70 hover:text-slate-900" href="/internship-portal/views/student/attendance.php">
                    <i class="fa-solid fa-calendar-days w-5 text-emerald-500"></i>
                    <span>Attendance</span>
                </a>
                <a class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-600 transition duration-200 hover:bg-white/70 hover:text-slate-900" href="/internship-portal/views/student/certificate.php">
                    <i class="fa-solid fa-certificate w-5 text-amber-500"></i>
                    <span>Certificate</span>
                </a>
            <?php endif; ?>
            
            <!-- Chat is for everyone -->
            <a class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-600 transition duration-200 hover:bg-white/70 hover:text-slate-900" href="/internship-portal/views/chat.php">
                <i class="fa-solid fa-comments w-5 text-violet-500"></i>
                <span>Messages</span>
            </a>
            
            <!-- Logout -->
            <a class="mt-6 flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-rose-600 transition duration-200 hover:bg-rose-50" href="/internship-portal/controllers/AuthController.php?action=logout">
                <i class="fa-solid fa-right-from-bracket w-5"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>

    <!-- Main Content wrapper -->
    <div class="relative z-10 flex-1 flex flex-col overflow-hidden">
        <!-- Top Navbar -->
        <header class="flex items-center justify-between border-b border-white/60 bg-white/55 px-6 py-4 backdrop-blur-xl">
            <div class="flex items-center">
                <button id="sidebarToggle" class="rounded-2xl p-2 text-slate-500 transition hover:bg-white/70 hover:text-slate-900 focus:outline-none lg:hidden">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>

            <div class="flex items-center">
                <div class="relative">
                    <button class="relative block h-11 w-11 overflow-hidden rounded-2xl border border-white/70 shadow-lg shadow-slate-900/10 focus:outline-none">
                        <img class="h-full w-full object-cover" src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['first_name'] . ' ' . $_SESSION['last_name']) ?>&background=0D8ABC&color=fff" alt="Your avatar">
                    </button>
                </div>
                <div class="ml-3 hidden md:block">
                    <p class="text-sm font-semibold text-slate-900"><?= htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']) ?></p>
                    <p class="text-xs font-medium uppercase tracking-[0.2em] text-slate-500 capitalize"><?= htmlspecialchars($_SESSION['role']) ?></p>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-transparent">
            <div class="container mx-auto px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
