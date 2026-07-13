<?php
require_once __DIR__ . '/../../includes/session.php';
requireMentor();
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="mb-8 page-hero rounded-[2rem] p-6 shadow-glass soft-border md:p-8">
    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Mentor workspace</p>
    <h3 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 md:text-4xl">Mentor Dashboard</h3>
    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">Review student progress, keep task feedback moving, and monitor cohort performance with a lighter, more polished layout.</p>
</div>

<div class="mt-4">
    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        <div>
            <div class="glass-card flex items-center rounded-[1.75rem] px-5 py-6">
                <div class="rounded-2xl bg-gradient-to-br from-sky-500 to-indigo-600 p-3 text-white shadow-lg shadow-sky-500/25">
                    <i class="fa-solid fa-users text-2xl"></i>
                </div>
                <div class="mx-5">
                    <h4 class="text-3xl font-semibold tracking-tight text-slate-900">12</h4>
                    <div class="text-sm text-slate-500">My Students</div>
                </div>
            </div>
        </div>

        <div>
            <div class="glass-card flex items-center rounded-[1.75rem] px-5 py-6">
                <div class="rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 p-3 text-white shadow-lg shadow-amber-500/25">
                    <i class="fa-solid fa-tasks text-2xl"></i>
                </div>
                <div class="mx-5">
                    <h4 class="text-3xl font-semibold tracking-tight text-slate-900">5</h4>
                    <div class="text-sm text-slate-500">Pending Reviews</div>
                </div>
            </div>
        </div>

        <div>
            <div class="glass-card flex items-center rounded-[1.75rem] px-5 py-6">
                <div class="rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 p-3 text-white shadow-lg shadow-emerald-500/25">
                    <i class="fa-solid fa-check-circle text-2xl"></i>
                </div>
                <div class="mx-5">
                    <h4 class="text-3xl font-semibold tracking-tight text-slate-900">89%</h4>
                    <div class="text-sm text-slate-500">Avg. Attendance</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-8">
    <div class="glass-card w-full rounded-[1.75rem] p-6">
        <h4 class="mb-4 text-xl font-semibold text-slate-900">Recent Task Submissions</h4>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/70">
                <thead class="bg-white/70">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Task</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Submitted On</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 bg-white/40">
                    <!-- Placeholder Rows -->
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=Alice+Wonder&background=random" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Alice Wonder</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">Build REST API</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            Today, 10:30 AM
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-amber-100 text-amber-800">
                                Pending
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="#" class="text-sky-600 hover:text-sky-800">Review</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
