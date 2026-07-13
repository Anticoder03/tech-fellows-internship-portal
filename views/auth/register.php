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
    <title>Register - Internship Portal</title>
    <link rel="stylesheet" href="../../assets/css/neomorphism.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="neo-text-primary">
    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1rem;">
        <div class="neo-panel" style="max-width: 700px; width: 100%;">
        <div class="neo-panel-header" style="text-align: center;">
            <div style="display: inline-flex; height: 64px; width: 64px; align-items: center; justify-content: center; border-radius: 16px; background-color: var(--neo-primary); color: white; box-shadow: var(--neo-shadow-sm); margin-bottom: 1rem;">
                <i class="fa-solid fa-user-plus" style="font-size: 1.5rem;"></i>
            </div>
            <h2 style="font-size: 1.875rem; font-weight: 700; margin: 0.5rem 0 0; color: var(--neo-text-primary);">Create an account</h2>
            <p style="margin-top: 0.5rem; color: var(--neo-text-secondary); font-size: 0.95rem;">Join the internship portal</p>
        </div>

        <div class="neo-panel-body">
            <div id="alert-box" style="margin-bottom: 1rem; display: none;"></div>

            <form id="registerForm" style="display: flex; flex-direction: column; gap: 1.5rem;">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="neo-form-group">
                        <label for="first_name">First name</label>
                        <input type="text" id="first_name" name="first_name" required class="neo-pressed" placeholder="John" style="width: 100%;">
                    </div>
                    <div class="neo-form-group">
                        <label for="last_name">Last name</label>
                        <input type="text" id="last_name" name="last_name" required class="neo-pressed" placeholder="Doe" style="width: 100%;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="neo-form-group">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" required class="neo-pressed" placeholder="you@example.com" style="width: 100%;">
                    </div>
                    <div class="neo-form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required minlength="6" class="neo-pressed" placeholder="At least 6 characters" style="width: 100%;">
                    </div>
                </div>

                <div class="neo-form-group">
                    <label for="roleSelect">Register as</label>
                    <select name="role" id="roleSelect" class="neo-pressed" style="width: 100%;">
                        <option value="student">Student</option>
                        <option value="mentor">Mentor</option>
                    </select>
                </div>

                <!-- Mentor Extra Fields -->
                <div id="mentorFields" style="display: none; gap: 1.5rem; flex-direction: column;">
                    <div class="neo-form-group">
                        <label for="department">Department</label>
                        <input type="text" id="department" name="department" class="neo-pressed" placeholder="Your department" style="width: 100%;">
                    </div>
                </div>

                <!-- Student Extra Fields -->
                <div id="studentFields" style="gap: 1.5rem; flex-direction: column; display: flex;">
                    <div class="neo-form-group">
                        <label for="university">University / College</label>
                        <input type="text" id="university" name="university" class="neo-pressed" placeholder="Your institution" style="width: 100%;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="neo-form-group">
                            <label for="start_date">Expected start date</label>
                            <input type="date" id="start_date" name="start_date" class="neo-pressed" style="width: 100%;">
                        </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="neo-form-group">
                            <label for="start_date">Expected start date</label>
                            <input type="date" id="start_date" name="start_date" class="neo-pressed" style="width: 100%;">
                        </div>
                        <div class="neo-form-group">
                            <label for="end_date">Expected end date</label>
                            <input type="date" id="end_date" name="end_date" class="neo-pressed" style="width: 100%;">
                        </div>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="neo-btn neo-btn-primary neo-btn-block" style="position: relative;">
                    <span id="btnText">Create Account</span>
                    <i id="btnLoader" class="fa-solid fa-circle-notch" style="display: none; margin-left: 0.5rem;"></i>
                </button>
            </form>
            
            <div style="margin-top: 1.5rem; text-align: center;">
                <p style="color: var(--neo-text-secondary); font-size: 0.9rem;">
                    Already have an account? 
                    <a href="login.php" style="font-weight: 600; color: var(--neo-primary); text-decoration: none;">Sign in here</a>
                </p>
            </div>
        </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Role toggle
            $('#roleSelect').change(function() {
                if ($(this).val() === 'mentor') {
                    $('#studentFields').hide();
                    $('#studentFields input').removeAttr('required');
                    $('#mentorFields').show();
                    $('#mentorFields input').attr('required', 'required');
                } else {
                    $('#mentorFields').hide();
                    $('#mentorFields input').removeAttr('required');
                    $('#studentFields').show();
                    $('#studentFields input').attr('required', 'required');
                }
            });

            // Initial trigger
            $('#roleSelect').trigger('change');

            $('#registerForm').on('submit', function(e) {
                e.preventDefault();
                
                const btn = $('#submitBtn');
                const btnText = $('#btnText');
                const btnLoader = $('#btnLoader');
                const alertBox = $('#alert-box');
                
                btn.prop('disabled', true);
                btnText.text('Registering...');
                btnLoader.removeClass('hidden');
                alertBox.addClass('hidden');

                $.ajax({
                    url: '/internship-portal/controllers/AuthController.php?action=register',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                                alertBox.removeClass('hidden bg-rose-50 text-rose-700 border-rose-200')
                                    .addClass('bg-emerald-50 text-emerald-700 border border-emerald-200')
                                    .text(response.message);
                            $('#registerForm')[0].reset();
                            setTimeout(function() {
                                window.location.href = 'login.php';
                            }, 2000);
                        } else {
                                alertBox.removeClass('hidden bg-emerald-50 text-emerald-700 border-emerald-200')
                                    .addClass('bg-rose-50 text-rose-700 border border-rose-200')
                                    .text(response.message);
                            btn.prop('disabled', false);
                            btnText.text('Create Account');
                            btnLoader.addClass('hidden');
                        }
                    },
                    error: function() {
                            alertBox.removeClass('hidden bg-emerald-50 text-emerald-700 border-emerald-200')
                                .addClass('bg-rose-50 text-rose-700 border border-rose-200')
                                .text('An error occurred. Please try again.');
                        btn.prop('disabled', false);
                        btnText.text('Create Account');
                        btnLoader.addClass('hidden');
                    }
                });
            });
        });
    </script>
</body>
</html>
