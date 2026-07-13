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
    <title>Login - Internship Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.24), transparent 28%),
                radial-gradient(circle at bottom right, rgba(16, 185, 129, 0.18), transparent 26%),
                linear-gradient(135deg, #eff6ff 0%, #f8fafc 45%, #ecfeff 100%);
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.72);
            box-shadow: 0 24px 80px rgba(15, 23, 42, 0.12);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 text-slate-900">
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute left-10 top-10 h-44 w-44 rounded-full bg-sky-400/15 blur-3xl"></div>
        <div class="absolute right-12 bottom-10 h-56 w-56 rounded-full bg-emerald-400/15 blur-3xl"></div>
    </div>

    <div class="glass-panel relative z-10 w-full max-w-md overflow-hidden rounded-[2rem]">
        <div class="p-8 sm:p-10">
            <div class="mb-8 text-center">
                <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 to-indigo-600 text-white shadow-xl shadow-sky-500/30">
                    <i class="fa-solid fa-graduation-cap text-2xl"></i>
                </div>
                <h2 class="mt-5 text-3xl font-semibold tracking-tight text-slate-900">Welcome back</h2>
                <p class="mt-2 text-sm text-slate-500">Sign in to continue to your internship workspace</p>
            </div>

            <div id="alert-box" class="hidden mb-4 rounded-2xl p-4 text-sm"></div>

            <form id="loginForm" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email address</label>
                    <div class="relative mt-2 rounded-2xl shadow-sm">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                            <i class="fa-regular fa-envelope text-slate-400"></i>
                        </div>
                        <input type="email" name="email" id="email" required class="block w-full rounded-2xl border border-slate-200 bg-white/70 py-3.5 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-sky-400 focus:ring-4 focus:ring-sky-100" placeholder="you@example.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <div class="relative mt-2 rounded-2xl shadow-sm">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                            <i class="fa-solid fa-lock text-slate-400"></i>
                        </div>
                        <input type="password" name="password" id="password" required class="block w-full rounded-2xl border border-slate-200 bg-white/70 py-3.5 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-sky-400 focus:ring-4 focus:ring-sky-100" placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                        <label for="remember-me" class="ml-2 block text-sm text-slate-700"> Remember me </label>
                    </div>

                    <div class="text-sm">
                        <a href="#" class="font-medium text-sky-600 hover:text-sky-500"> Forgot password? </a>
                    </div>
                </div>

                <div>
                    <button type="submit" id="submitBtn" class="relative flex w-full justify-center rounded-2xl border border-transparent bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-sky-500/25 transition duration-200 hover:brightness-110 focus:outline-none focus:ring-4 focus:ring-sky-200">
                        <span id="btnText">Sign in</span>
                        <i id="btnLoader" class="fa-solid fa-circle-notch fa-spin absolute right-4 top-1/2 hidden -translate-y-1/2"></i>
                    </button>
                </div>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-sm text-slate-600">
                    Don't have an account? 
                    <a href="register.php" class="font-medium text-sky-600 transition duration-150 hover:text-sky-500">Register here</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                
                const btn = $('#submitBtn');
                const btnText = $('#btnText');
                const btnLoader = $('#btnLoader');
                const alertBox = $('#alert-box');
                
                btn.prop('disabled', true);
                btnText.text('Signing in...');
                btnLoader.removeClass('hidden');
                alertBox.addClass('hidden');

                $.ajax({
                    url: '/internship-portal/controllers/AuthController.php?action=login',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                                alertBox.removeClass('hidden bg-red-100 text-red-700 border-red-400')
                                    .addClass('bg-emerald-50 text-emerald-700 border border-emerald-200')
                                    .text('Login successful! Redirecting...');
                            window.location.href = response.redirect;
                        } else {
                                alertBox.removeClass('hidden bg-emerald-50 text-emerald-700 border-emerald-200')
                                    .addClass('bg-rose-50 text-rose-700 border border-rose-200')
                                    .text(response.message);
                            btn.prop('disabled', false);
                            btnText.text('Sign in');
                            btnLoader.addClass('hidden');
                        }
                    },
                    error: function() {
                            alertBox.removeClass('hidden bg-emerald-50 text-emerald-700 border-emerald-200')
                                .addClass('bg-rose-50 text-rose-700 border border-rose-200')
                                .text('An error occurred. Please try again.');
                        btn.prop('disabled', false);
                        btnText.text('Sign in');
                        btnLoader.addClass('hidden');
                    }
                });
            });
        });
    </script>
</body>
</html>
