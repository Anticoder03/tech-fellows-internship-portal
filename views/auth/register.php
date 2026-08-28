<?php
require_once __DIR__ . '/../../includes/session.php';
if (isLoggedIn()) {
    redirectUserDashboard();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create a student or mentor account for the internship portal.">
    <meta name="robots" content="noindex, nofollow">
    <title>Register - Internship Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease forwards',
                        'slide-up': 'slideUp 0.5s ease forwards',
                    },
                    keyframes: {
                        fadeIn: { from: { opacity: 0 }, to: { opacity: 1 } },
                        slideUp: { from: { opacity: 0, transform: 'translateY(16px)' }, to: { opacity: 1, transform: 'translateY(0)' } },
                    }
                }
            }
        };
    </script>
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f2027 100%);
            min-height: 100vh;
        }
        /* Floating blobs */
        .blob {
            position: fixed;
            border-radius: 9999px;
            filter: blur(80px);
            pointer-events: none;
            opacity: 0.25;
        }
        /* Input focus glow */
        .field-input:focus {
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.25), 0 1px 3px rgba(0,0,0,0.1);
        }
        /* Role card */
        .role-card input:checked + label {
            border-color: #38bdf8;
            background: rgba(56,189,248,0.08);
            box-shadow: 0 0 0 2px rgba(56,189,248,0.25);
        }
        .role-card input:checked + label .role-icon {
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            color: white;
        }
        .role-card input:checked + label .role-check {
            display: flex;
        }
        .role-check { display: none; }
    </style>
</head>
<body class="font-sans text-slate-900 antialiased flex items-center justify-center p-4 sm:p-6 lg:p-8">

    <!-- Ambient blobs -->
    <div class="blob top-0 right-0 w-[500px] h-[500px] bg-sky-500"></div>
    <div class="blob bottom-0 left-0 w-[600px] h-[600px] bg-indigo-600"></div>
    <div class="blob top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] bg-emerald-500"></div>

    <!-- Main Card -->
    <div class="relative z-10 w-full max-w-xl animate-fade-in">
        <div class="overflow-hidden rounded-3xl bg-white/95 shadow-[0_32px_100px_rgba(0,0,0,0.5)] backdrop-blur-xl">

            <!-- Form Panel -->
            <div class="px-6 py-8 sm:px-10 sm:py-10">
                <!-- Form header -->
                <div class="mb-8 text-center">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 to-indigo-600 p-3 text-white shadow-lg shadow-sky-500/30">
                        <i class="fa-solid fa-user-plus text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Create an account</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Join the Internship Portal as a student or mentor.</p>
                </div>

                <!-- Alert box -->
                <div id="alert-box" class="hidden mb-5 flex items-start gap-3 rounded-xl p-4 text-sm font-medium"></div>

                <!-- Form -->
                <form id="registerForm" class="space-y-5">

                    <!-- Name row -->
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="first_name" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">First name</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                    <i class="fa-regular fa-user text-slate-300 text-sm"></i>
                                </div>
                                <input type="text" id="first_name" name="first_name" required
                                    class="field-input w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm text-slate-900 outline-none transition duration-150 placeholder:text-slate-300 focus:border-sky-400 focus:bg-white"
                                    placeholder="John" autocomplete="given-name">
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label for="last_name" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Last name</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                    <i class="fa-regular fa-user text-slate-300 text-sm"></i>
                                </div>
                                <input type="text" id="last_name" name="last_name" required
                                    class="field-input w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm text-slate-900 outline-none transition duration-150 placeholder:text-slate-300 focus:border-sky-400 focus:bg-white"
                                    placeholder="Doe" autocomplete="family-name">
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Email address</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <i class="fa-regular fa-envelope text-slate-300 text-sm"></i>
                            </div>
                            <input type="email" id="email" name="email" required
                                class="field-input w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm text-slate-900 outline-none transition duration-150 placeholder:text-slate-300 focus:border-sky-400 focus:bg-white"
                                placeholder="you@example.com" autocomplete="email">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="space-y-1.5">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Password</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <i class="fa-solid fa-lock text-slate-300 text-sm"></i>
                            </div>
                            <input type="password" id="password" name="password" required minlength="6"
                                class="field-input w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm text-slate-900 outline-none transition duration-150 placeholder:text-slate-300 focus:border-sky-400 focus:bg-white"
                                placeholder="Min. 6 characters" autocomplete="new-password">
                        </div>
                    </div>

                    <!-- Role selector as radio cards -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">I am registering as</label>
                        <div class="grid grid-cols-2 gap-3">
                            <!-- Student card -->
                            <div class="role-card">
                                <input type="radio" id="roleStudent" name="role" value="student" class="sr-only" checked>
                                <label for="roleStudent" class="flex cursor-pointer flex-col items-center gap-2 rounded-xl border-2 border-slate-200 bg-slate-50 p-4 text-center transition duration-150 hover:border-sky-300">
                                    <div class="role-icon flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-400 transition duration-150">
                                        <i class="fa-solid fa-user-graduate text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">Student</p>
                                        <p class="text-xs text-slate-400">Intern / learner</p>
                                    </div>
                                    <div class="role-check h-5 w-5 items-center justify-center rounded-full bg-sky-500 text-white">
                                        <i class="fa-solid fa-check text-[0.6rem]"></i>
                                    </div>
                                </label>
                            </div>
                            <!-- Mentor card -->
                            <div class="role-card">
                                <input type="radio" id="roleMentor" name="role" value="mentor" class="sr-only">
                                <label for="roleMentor" class="flex cursor-pointer flex-col items-center gap-2 rounded-xl border-2 border-slate-200 bg-slate-50 p-4 text-center transition duration-150 hover:border-sky-300">
                                    <div class="role-icon flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-400 transition duration-150">
                                        <i class="fa-solid fa-chalkboard-user text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">Mentor</p>
                                        <p class="text-xs text-slate-400">Supervisor / guide</p>
                                    </div>
                                    <div class="role-check h-5 w-5 items-center justify-center rounded-full bg-sky-500 text-white">
                                        <i class="fa-solid fa-check text-[0.6rem]"></i>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="relative flex items-center gap-3">
                        <div class="h-px flex-1 bg-slate-100"></div>
                        <span class="text-[0.7rem] font-semibold uppercase tracking-widest text-slate-300">Additional info</span>
                        <div class="h-px flex-1 bg-slate-100"></div>
                    </div>

                    <!-- Mentor Extra Fields -->
                    <div id="mentorFields" class="hidden space-y-4">
                        <div class="space-y-1.5">
                            <label for="department" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Department</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                    <i class="fa-solid fa-building text-slate-300 text-sm"></i>
                                </div>
                                <input type="text" id="department" name="department"
                                    class="field-input w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm text-slate-900 outline-none transition duration-150 placeholder:text-slate-300 focus:border-sky-400 focus:bg-white"
                                    placeholder="e.g. Computer Science">
                            </div>
                        </div>
                    </div>

                    <!-- Student Extra Fields -->
                    <div id="studentFields" class="space-y-4">
                        <div class="space-y-1.5">
                            <label for="university" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">University / College</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                    <i class="fa-solid fa-school text-slate-300 text-sm"></i>
                                </div>
                                <input type="text" id="university" name="university"
                                    class="field-input w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm text-slate-900 outline-none transition duration-150 placeholder:text-slate-300 focus:border-sky-400 focus:bg-white"
                                    placeholder="Your institution" autocomplete="organization">
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <label for="start_date" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <i class="fa-regular fa-calendar mr-1 text-slate-300"></i>Start date
                                </label>
                                <input type="date" id="start_date" name="start_date"
                                    class="field-input w-full rounded-xl border border-slate-200 bg-slate-50 py-3 px-4 text-sm text-slate-900 outline-none transition duration-150 focus:border-sky-400 focus:bg-white">
                            </div>
                            <div class="space-y-1.5">
                                <label for="end_date" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <i class="fa-regular fa-calendar-check mr-1 text-slate-300"></i>End date
                                </label>
                                <input type="date" id="end_date" name="end_date"
                                    class="field-input w-full rounded-xl border border-slate-200 bg-slate-50 py-3 px-4 text-sm text-slate-900 outline-none transition duration-150 focus:border-sky-400 focus:bg-white">
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" id="submitBtn"
                        class="group relative mt-2 flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-sky-500/30 transition duration-200 hover:shadow-sky-500/50 hover:brightness-110 focus:outline-none focus:ring-4 focus:ring-sky-200 disabled:cursor-not-allowed disabled:opacity-60">
                        <span id="btnText">Create Account</span>
                        <i id="btnLoader" class="fa-solid fa-circle-notch fa-spin hidden"></i>
                        <i class="fa-solid fa-arrow-right text-xs opacity-70 transition duration-200 group-hover:translate-x-0.5" id="btnArrow"></i>
                    </button>
                </form>

                <!-- Sign-in link -->
                <p class="mt-6 text-center text-sm text-slate-500">
                    Already have an account?
                    <a href="login.php" class="font-semibold text-sky-500 transition hover:text-sky-400 hover:underline">Sign in</a>
                </p>
            </div>
            <!-- end form panel -->
        </div>
    </div>
    <!-- end main card -->

    <script>
    $(document).ready(function () {
        const alertBox = $('#alert-box');

        // Session expired notice
        if (new URLSearchParams(window.location.search).has('session_expired')) {
            alertBox.removeClass('hidden')
                .addClass('bg-red-50 text-red-700 border border-red-200')
                .html('<i class="fa-solid fa-triangle-exclamation mr-2"></i>Your session expired. Please sign in again.');
        }

        // Role toggle via radio cards
        function updateRole() {
            const role = $('input[name="role"]:checked').val();
            if (role === 'mentor') {
                $('#studentFields').addClass('hidden').find('input').prop('required', false);
                $('#mentorFields').removeClass('hidden').find('input').prop('required', true);
            } else {
                $('#mentorFields').addClass('hidden').find('input').prop('required', false);
                $('#studentFields').removeClass('hidden').find('input').prop('required', true);
            }
        }

        $('input[name="role"]').on('change', updateRole);
        updateRole(); // initial

        // Form submit
        $('#registerForm').on('submit', function (e) {
            e.preventDefault();

            const btn = $('#submitBtn');
            const btnText = $('#btnText');
            const btnLoader = $('#btnLoader');
            const btnArrow = $('#btnArrow');

            btn.prop('disabled', true);
            btnText.text('Creating account…');
            btnLoader.removeClass('hidden');
            btnArrow.addClass('hidden');
            alertBox.addClass('hidden').removeClass('bg-red-50 text-red-700 border-red-200 bg-emerald-50 text-emerald-700 border-emerald-200');

            // Build form data – radio inputs need manual collect
            const formData = $(this).serialize();

            $.ajax({
                url: '/internship-portal/controllers/AuthController.php?action=register',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        alertBox.removeClass('hidden')
                            .addClass('bg-emerald-50 text-emerald-700 border border-emerald-200')
                            .html('<i class="fa-solid fa-circle-check mr-2"></i>' + response.message);
                        $('#registerForm')[0].reset();
                        updateRole();
                        setTimeout(() => { window.location.href = 'login.php'; }, 2000);
                    } else {
                        alertBox.removeClass('hidden')
                            .addClass('bg-red-50 text-red-700 border border-red-200')
                            .html('<i class="fa-solid fa-circle-xmark mr-2"></i>' + response.message);
                        btn.prop('disabled', false);
                        btnText.text('Create Account');
                        btnLoader.addClass('hidden');
                        btnArrow.removeClass('hidden');
                    }
                },
                error: function () {
                    alertBox.removeClass('hidden')
                        .addClass('bg-red-50 text-red-700 border border-red-200')
                        .html('<i class="fa-solid fa-circle-xmark mr-2"></i>An error occurred. Please try again.');
                    btn.prop('disabled', false);
                    btnText.text('Create Account');
                    btnLoader.addClass('hidden');
                    btnArrow.removeClass('hidden');
                }
            });
        });
    });
    </script>
</body>
</html>
