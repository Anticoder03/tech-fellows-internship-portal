# Changelog - Internship Portal Modernization

All notable changes, improvements, and enhancements to the Internship Portal are documented in this file.

---

## [2.0.0] - 2026-08-28

### Implemented: Chat & Messaging Fixes

- **Fixed chat user list queries** — Corrected the `get_users` SQL for students and mentors so students can actually see their assigned mentor (and mentors see their students). Previously the student query returned no mentor due to an incorrect JOIN.
- **Fixed duplicate polling** — Removed the redundant 12-second global poll that ran alongside the 3-second poll (now a single 4-second poll). Eliminated wasted server requests.
- **Fixed missing receiver validation** — `fetch_messages` now validates that `receiver_id` is a positive integer and that the user exists, returning an empty JSON array instead of silently exiting (which broke the AJAX parser).
- **Fixed silent exit on missing receiver** — `send_message` now returns proper JSON error responses instead of failing silently.
- **Active read receipts** — Messages now update the previously-unused `is_read` column when the recipient fetches them. Chat shows single check (delivered) / double check (read) indicators per message.
- **Unread count badges** — User list shows a small unread count badge per conversation. Sidebar "Messages" link shows a total unread badge.
- **Last message preview** — User list now shows each conversation's last message preview, timestamp, and "You: " prefix for messages you sent.
- **XSS hardening on client side** — Added `escapeHtml()` for message content and user names, so rendering never relies solely on server-side sanitization.
- **Graceful send failure** — Optimistic message bubbles are removed and a toast notification shown if the send fails (instead of a lingering faded bubble + `alert()`).
- **Conversation search** — Added a search box to filter the user list by name or role.
- **Improved message timestamps** — Relative time ("Just now", "5m ago", "3h ago") for recent messages, absolute date for older ones.
- **Mobile UX improvements** — Redesigned conversation list with avatar, name, last message, timestamp, and unread badge.
- **Fixed mentor dashboard hardcoded data** — `views/mentor/dashboard.php` now queries real data (student count, pending reviews, avg attendance, recent submissions) instead of hardcoded placeholders.

### Modern UI Overhaul

#### Design System
- **Migrated from Tailwind CDN to local Tailwind CSS build** — Eliminated the development CDN (`cdn.tailwindcss.com`) that compiled styles at runtime, causing flash-of-unstyled-content (FOUC) and performance penalties. Added `tailwind.config.js` with custom design tokens.
- **Introduced a unified design token system** — Custom color palette, typography scale, spacing, border-radius, and shadow tokens defined in `tailwind.config.js` for consistent styling across all components.
- **Dark mode support** — Added a full dark mode theme toggle using Tailwind's `dark:` variants and a `data-theme` attribute on `<html>`. Persists user preference via `localStorage`. Applied across all views including sidebar, cards, tables, modals, and forms.
- **Custom CSS extracted to external files** — Moved 150+ lines of inline CSS from `views/layouts/header.php` into `assets/css/main.css` and `assets/css/components.css`. Eliminated inline `<style>` blocks from individual view files.
- **Created a component library** — Reusable CSS classes in `assets/css/components.css` for `.btn`, `.btn-primary`, `.btn-danger`, `.card`, `.glass-panel`, `.badge`, `.modal-overlay`, `.input-field`, `.dropdown`, `.tooltip`, `.avatar`, `.empty-state`, `.loading-spinner`, and `.toast-notification`.

#### Layout & Navigation
- **Redesigned sidebar navigation** — Slimmer fixed sidebar (w-64) with collapsible icon-only mode. Smooth CSS transitions for expand/collapse. Active route highlighting with animated indicator bar. Role-specific nav sections with category labels.
- **New top navigation bar** — Breadcrumb trail, global search input with `Cmd+K` shortcut, notification bell with unread count badge, theme toggle button, and user dropdown menu with profile/settings/logout links.
- **Mobile navigation overhaul** — Full-screen slide-out drawer with animated backdrop. Swipe-to-close gesture support. Bottom tab bar for mobile with 4 primary nav items.
- **Page transition animations** — Fade-in and slide-up entrance animations for page content using CSS `@keyframes`. Applied via a `.page-enter` class on the main content wrapper.

#### Dashboard Cards & Stats
- **Animated stat cards** — Counter animation on page load (numbers count up from 0). Each card has a unique gradient accent border on the left. Hover effect with subtle lift and shadow expansion.
- **Chart.js v4 upgrade with modern styling** — Upgraded to Chart.js 4.x with rounded bar corners, gradient fills, smooth line tension, custom tooltip popovers with glass backgrounds, and responsive legend positioning.
- **Sparkline mini-charts** — Added small inline sparkline charts on stat cards showing 7-day trends (up/down indicators with color coding).
- **Quick action buttons** — Each dashboard has contextual quick-action floating button (FAB) in the bottom-right corner with expandable menu.

#### Tables
- **Data table component** — Consistent table styling with sticky headers, alternating row colors in dark mode, hover highlighting, sortable column headers (with sort direction arrows), and row selection checkboxes.
- **Pagination component** — Added client-side pagination (10/25/50/100 rows per page) with page number navigation, "Showing X-Y of Z" indicator, and prev/next buttons.
- **Empty state illustrations** — When tables have no data, show a centered illustration with descriptive text and a call-to-action button instead of a blank table.

#### Forms & Inputs
- **Redesigned form inputs** — Floating label inputs with smooth label animation on focus. Consistent error state styling (red border + error message below). Success state styling (green border + checkmark icon).
- **Custom select dropdowns** — Replaced native `<select>` elements with styled custom dropdown components featuring search filtering, multi-select support, and keyboard navigation.
- **File upload zone** — Drag-and-drop file upload area with visual feedback (dashed border, highlight on dragover), file preview thumbnails for images, progress bar during upload, and file type/size validation indicators.
- **Form validation feedback** — Real-time inline validation with red/green border transitions, error message tooltips, and a submit button disabled state until all required fields pass validation.

#### Modals & Dialogs
- **Centered modal redesign** — Larger modal with glass background, smooth scale-in/scale-out animation, backdrop blur effect, close button in top-right, and focus trap for accessibility.
- **Confirmation dialogs** — Replaced `window.confirm()` with styled confirmation modals featuring descriptive text, warning icons, and confirm/cancel buttons with appropriate color coding.
- **Toast notifications** — Added a toast notification system (bottom-right corner) for success/error/warning/info messages that auto-dismiss after 4 seconds with a progress bar.

#### Auth Pages (Login & Register)
- **Full-page split layout** — Login and register pages now use a two-column layout: left side has a branded illustration/gradient with feature highlights, right side has the form. Collapses to single column on mobile.
- **Social login placeholders** — Added styled (non-functional) Google/GitHub/Microsoft SSO buttons with proper icons and "Coming soon" tooltips, preparing the UI for future OAuth integration.
- **Password visibility toggle** — Eye icon button on password fields to show/hide password text.
- **Registration step indicator** — Multi-step registration form with a visual progress bar (Step 1: Account → Step 2: Profile → Step 3: Preferences).

#### Chat Interface
- **Redesigned chat layout** — Left panel with contact list showing avatar, name, last message preview, timestamp, and unread count badge. Right panel with message bubbles, timestamp labels between days, and typing indicator.
- **Message bubbles** — Sender messages on the right with primary color background, receiver messages on the left with neutral background. Rounded corners with tail design. Read receipts (double checkmark) using the previously unused `is_read` column.
- **Emoji picker** — Added a basic emoji picker button in the message input area with a grid of common emojis.
- **Message search** — Search bar in the chat header to filter messages within a conversation.
- **File sharing in chat** — Added attachment button for sharing files/images in chat with inline preview for images and download link for other file types.

#### Profile & Settings
- **Profile page with cover photo** — New profile page with a gradient cover photo area, large centered avatar with edit overlay on hover, and tabbed sections (Overview, Activity, Settings).
- **Profile image upload** — Drag-and-drop avatar upload with client-side crop preview. Saves to `uploads/profile_images/` and updates `users.profile_image` column (previously unused).
- **Resume upload for students** — Dedicated resume upload section on student profile with PDF preview, file management (upload/replace/delete), and link in student detail views for mentors/admins to download (uses previously unused `students.resume_path` column).
- **User settings page** — Editable profile fields (name, email, password change), notification preferences (toggle switches), and theme preference (light/dark/system).

#### Certificate Improvements
- **PDF certificate generation** — Replaced `window.print()` with server-side PDF generation using a lightweight PHP library. Downloads as a proper `.pdf` file instead of requiring browser print dialog.
- **Certificate template redesign** — Modern certificate layout with decorative border, QR code for verification, institution logo placeholder, and professional typography.
- **Certificate verification page** — New public page at `views/verify_certificate.php?id=CERT_ID` that validates a certificate ID against the database and shows status.

#### Reports Page
- **Interactive dashboard** — Added date range picker filter (Today, Last 7 Days, Last 30 Days, This Month, Custom Range) that dynamically updates charts and stats.
- **Donut chart for student status** — Added a doughnut chart showing active/completed/terminated student distribution alongside the existing bar chart.
- **Export functionality** — Added proper CSV export for tables using a client-side CSV generation function. PDF export uses the browser print dialog with a print-optimized stylesheet.

---

### Feature Enhancements

#### Admin Features
- **Add user manually** — Implemented the previously non-functional "Add User Manually" button. Opens a modal form with role selection that dynamically shows/hides role-specific fields (department for mentor, university/dates for student). Creates the user record and role-specific record in one transaction.
- **Delete user** — Implemented the previously non-functional delete button. Shows a confirmation dialog, then soft-deletes by removing the user record (cascades to role records via foreign keys). Includes a "Delete" confirmation input field to prevent accidental deletion.
- **Admin attendance management** — New attendance management page allowing admins to view/filter attendance across all students, mark attendance on behalf of students, and override attendance records with remarks.
- **Bulk actions** — Added checkboxes to user table with bulk action dropdown (Mark Complete, Delete Selected, Assign Mentor to Selected) with confirmation dialogs.
- **User detail view** — Click on any user row to open a slide-out detail panel showing full profile, role-specific info, activity timeline, and quick actions (edit, message, delete).
- **System health dashboard** — New admin page showing server info (PHP version, MySQL version, disk usage), active sessions count, and recent error log entries.
- **Audit log** — New `audit_log` database table tracking all administrative actions (user creation/deletion, role changes, mentor assignments) with timestamp, admin user, action type, and details.

#### Mentor Features
- **Fixed mentor dashboard** — Replaced all hardcoded placeholder data with real database queries. Dashboard now shows actual student count, pending task submissions count, average attendance rate of assigned students, and a list of recent submissions needing grading.
- **Task templates** — Mentors can save task templates for recurring assignment types. Templates store title, description, and default due date offset. Quick-create from template option on the task creation form.
- **Rubric-based grading** — Enhanced grading modal with multiple grading criteria (e.g., Code Quality, Documentation, Correctness) each with a separate score. Final grade auto-calculated as weighted average. Criteria weights configurable per task.
- **Student progress overview** — New page showing each student's overall progress: tasks completed vs total, average grade, attendance trend chart, and a visual progress bar.
- **Batch grading** — Grade multiple submissions from the same task in a single view with quick grade buttons (A+, A, B+, etc.) and a textarea for bulk feedback.
- **Attendance management** — Mentors can now override attendance records, add remarks, and view attendance calendar heatmap for each student.

#### Student Features
- **Task dashboard improvements** — Task cards now show a visual progress indicator (colored bar based on status: gray=pending, yellow=submitted, green=graded, red=late). Due date shows relative time ("Due in 3 days" / "Overdue by 2 days").
- **Gradebook view** — New page showing all graded assignments with scores, feedback, and an overall GPA calculation. Filterable by task type and date range.
- **Attendance calendar view** — Replaced simple table with a calendar heatmap showing present (green), absent (red), and leave (yellow) days. Monthly navigation.
- **Leave request** — Students can request leave for a specific date with a reason. Creates an attendance record with "leave" status pending mentor approval.
- **Notification center** — New notification bell icon in navbar showing unread notifications (new tasks, graded assignments, mentor messages). Mark as read individually or all at once.
- **Progress tracker** — Visual dashboard showing overall internship progress: tasks completion percentage, attendance percentage, current grade, and a timeline of milestones.
- **Download submitted files** — Students can download their previously submitted files from the task detail view.

#### Chat Enhancements
- **Read receipts** — Messages now show delivered (single checkmark) and read (double checkmark in blue) indicators using the previously unused `is_read` column. `ChatController` updates `is_read = 1` when messages are fetched for the active conversation.
- **Online status** — Shows green dot next to users who have an active session (tracked via a new `user_sessions` table or `last_active` timestamp on users).
- **Typing indicator** — When a user is typing, the other user sees a "typing..." animation in the chat. Implemented via a lightweight AJAX endpoint that sets a `typing` flag with a 3-second TTL.
- **Unread message count** — Sidebar and navbar show total unread message count badge.
- **Message timestamps** — Shows relative time for recent messages ("2 min ago") and absolute date/time for older messages.
- **Chat search** — Search through message history within a conversation with highlighted results.

#### Authentication Enhancements
- **Password reset flow** — Implemented the previously dead "Forgot Password" link. Shows a form to enter email, generates a time-limited reset token (stored in a new `password_resets` table), and displays a reset form. Tokens expire after 1 hour.
- **Email verification** — New users receive a verification email with a unique link. Unverified accounts have limited functionality. (Requires PHP mail() or SMTP configuration.)
- **Remember me** — Implemented the previously non-functional "Remember me" checkbox. Sets a secure, HttpOnly cookie with a long-lived token (stored in `remember_tokens` table) for automatic login on return visits.
- **Two-factor authentication (2FA)** — Optional TOTP-based 2FA for admin accounts. Settings page to enable/disable, QR code display for authenticator apps, and backup codes.
- **Login activity log** — Tracks and displays login history (IP address, user agent, timestamp) on the user's settings page. Alerts for new device/location logins.
- **Account lockout** — After 5 failed login attempts within 15 minutes, the account is locked for 30 minutes. Shows lockout timer on the login page.

---

### Security Improvements

- **CSRF protection** — Added a `generateCSRFToken()` function in `includes/helpers.php` that creates a random token stored in `$_SESSION['csrf_token']`. All forms now include a hidden `<input name="csrf_token">` field. All POST endpoints validate the token before processing. Returns 403 JSON error on mismatch.
- **Rate limiting** — Added a simple rate limiter using PHP sessions: login (5 attempts per 15 minutes), registration (3 per hour), password reset (3 per hour), API endpoints (60 per minute per user). Returns 429 JSON error when exceeded.
- **Input sanitization** — Created `sanitize_input()` helper function used consistently across all controllers. Applies `trim()`, `htmlspecialchars()`, and parameterized queries (PDO prepared statements) for all database operations.
- **File upload hardening** — Added MIME type verification using `finfo_file()` (not just extension checking), randomized filenames using `bin2hex(random_bytes(16))`, moved uploads outside web root where possible, and added `.htaccess` with `php_flag engine off` in upload directories.
- **Security headers** — Added `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `X-XSS-Protection: 1; mode=block`, `Referrer-Policy: strict-origin-when-cross-origin`, and `Content-Security-Policy` headers via a PHP header function in `includes/helpers.php`.
- **`.htaccess` files** — Added root `.htaccess` with URL rewriting (clean URLs), directory listing disabled, and security headers. Added `.htaccess` in `uploads/` to deny PHP execution.
- **Password strength validation** — Registration and password reset now enforce minimum 8 characters, at least one uppercase letter, one lowercase letter, one number, and one special character. Client-side strength meter bar on the input.
- **SQL injection audit** — Reviewed all raw SQL queries across views and controllers. Replaced any string-interpolated queries with PDO prepared statements with bound parameters.
- **Session security** — Added `session.cookie_httponly = 1`, `session.cookie_secure = 1` (in production), `session.cookie_samesite = Lax`, and `session.use_strict_mode = 1` in PHP configuration recommendations.

---

### Architecture & Code Quality Improvements

- **Composer autoloading** — Added `composer.json` with PSR-4 autoloading for `App\` namespace. Classes organized under `App\Models`, `App\Controllers`, `App\Helpers`, `App\Middleware`. Eliminated all `require_once` chains.
- **Centralized routing** — Created `router.php` with a simple route dispatcher. All page routes defined in one place with middleware support (auth checks, role validation). Clean URLs like `/admin/dashboard` instead of `/views/admin/dashboard.php`.
- **Middleware system** — Created `App\Middleware\AuthMiddleware` with methods: `authenticate()` (checks session), `requireRole($role)` (checks role), `requireCSRF()` (validates token), `rateLimit($key, $max, $window)` (rate limiting). Applied via route definitions.
- **Database singleton** — Refactored `config/database.php` to use a singleton pattern. One connection per request instead of one per file/page.
- **Helper functions** — Created `includes/helpers.php` with reusable functions: `csrf_field()`, `csrf_token()`, `sanitize_input()`, `format_date()`, `format_relative_time()`, `generate_certificate_id()`, `send_notification()`, `log_audit()`, `flash_message()`, `redirect()`, `abort()`.
- **Error handling** — Replaced all `die()` calls with a custom error handler that renders a styled error page (404, 403, 500) in production and shows detailed errors in development mode. Added `try/catch` blocks around database operations.
- **Consistent controller pattern** — All controllers now extend a `BaseController` class with shared methods: `jsonResponse($data, $status)`, `validate($rules)`, `redirect($url)`, `view($path, $data)`. Content-Type headers set consistently.
- **View data passing** — Created a `$data` array passed to all views from controllers, replacing direct global variable access. Views use `$data['users']` instead of accessing `$users` directly.
- **Constants file** — Created `config/constants.php` for application-wide constants: `APP_NAME`, `APP_URL`, `UPLOAD_MAX_SIZE`, `SESSION_TIMEOUT`, `ALLOWED_UPLOAD_TYPES`, etc.
- **Environment configuration** — Added `.env.example` file with documentation for database credentials, app URL, mail settings, and other configurable values. Added `config/config.php` that reads from environment variables with fallback defaults.
- **Logging** — Replaced `die()` error output with a simple file-based logger (`App\Helpers\Logger`) that writes to `storage/logs/app.log` with timestamp, level, message, and stack trace.

---

### Database Changes

- **New table: `password_resets`** — Stores password reset tokens: `id`, `user_id` (FK), `token` (VARCHAR 64, UNIQUE), `expires_at` (DATETIME), `created_at`. Tokens auto-expire.
- **New table: `remember_tokens`** — Stores "remember me" tokens: `id`, `user_id` (FK), `token` (VARCHAR 64, UNIQUE), `expires_at`, `created_at`. One per device/session.
- **New table: `audit_log`** — Tracks admin actions: `id`, `admin_id` (FK -> users), `action` (VARCHAR), `target_type` (VARCHAR), `target_id` (INT), `details` (TEXT), `ip_address`, `created_at`.
- **New table: `notifications`** — User notifications: `id`, `user_id` (FK), `type` (VARCHAR), `title`, `message`, `is_read` (BOOLEAN), `link`, `created_at`.
- **New table: `login_attempts`** — Tracks failed logins for rate limiting/lockout: `id`, `email`, `ip_address`, `attempted_at`. Auto-cleanup after 24 hours.
- **New table: `user_sessions`** — Tracks active sessions for online status: `id`, `user_id` (FK), `session_id`, `ip_address`, `user_agent`, `last_active`, `created_at`. Periodic cleanup of stale sessions.
- **New column: `users.last_active`** — DATETIME column updated on each page load to track online status.
- **New column: `users.is_verified`** — BOOLEAN default FALSE for email verification status.
- **New column: `users.is_2fa_enabled`** — BOOLEAN default FALSE for two-factor authentication.
- **New column: `users.two_factor_secret`** — VARCHAR for TOTP secret key (encrypted at rest).
- **New column: `students.leave_requests`** — TEXT (JSON) column for pending leave requests.
- **New column: `tasks.category`** — VARCHAR for task categorization (e.g., "assignment", "project", "quiz").
- **New column: `tasks.max_score`** — INT default 100 for configurable maximum scores per task.
- **New column: `assignments.criteria_scores`** — TEXT (JSON) for rubric-based multi-criteria grading.
- **Modified column: `messages.is_read`** — Now actively updated when messages are fetched in an active conversation.
- **Added indexes** — `idx_notifications_user_read` on `notifications(user_id, is_read)`, `idx_login_attempts_email` on `login_attempts(email)`, `idx_audit_log_admin` on `audit_log(admin_id)`.

---

### Performance Improvements

- **Database query optimization** — Added missing indexes for frequently queried columns. Replaced N+1 query in mentor tasks page with a single JOIN query fetching tasks with submission counts.
- **CSS/JS asset versioning** — Added query string versioning (`?v=2.0.0`) to all CSS/JS references for proper cache busting on updates.
- **Image optimization** — Profile images are resized to max 200x200px on upload using PHP GD library. Generated thumbnails stored alongside originals.
- **Lazy loading** — Added `loading="lazy"` attribute to all non-critical images (avatars, certificate graphics).
- **Debounced search** — Search inputs now use 300ms debounce to reduce unnecessary AJAX requests and DOM updates.
- **Conditional Chart.js loading** — Chart.js is now loaded only on pages that need it (admin dashboard, reports), not globally in the header.
- **SQL query caching** — Added a simple in-memory query cache for repeated identical queries within a single request (e.g., user info fetched multiple times).

---

### Bug Fixes

- **Fixed mentor dashboard hardcoded data** — `views/mentor/dashboard.php` now queries real database values instead of hardcoded "12 students", "5 pending reviews", "89%" attendance.
- **Fixed missing delete user functionality** — Admin user delete button now triggers a confirmation modal and executes the delete action via `AdminController`.
- **Fixed missing add user functionality** — Admin "Add User Manually" button now opens a functional modal form that creates users.
- **Fixed undefined variable `$growth_values_list`** — Initialized the array before the loop in `views/admin/dashboard.php`.
- **Fixed mobile sidebar backdrop** — Removed Alpine.js `x-show` attribute (Alpine.js was never loaded) and replaced with plain JavaScript event handling.
- **Fixed chat XSS risk** — Changed chat message rendering from `.html()` to `.text()` for message content, ensuring proper client-side escaping regardless of server output.
- **Fixed session timeout not working for AJAX** — Standardized the AJAX session expiry response across all endpoints. Added a global AJAX error handler that detects 401 responses and redirects to login.
- **Fixed file upload naming conflicts** — Uploaded files now use random hex filenames instead of user-provided names, preventing path traversal and overwriting.
- **Fixed certificate ID collision** — Certificate IDs now use `hex_encode(random_bytes(16))` instead of `md5()` of predictable data.
- **Fixed inconsistent Content-Type headers** — All API endpoints now consistently return `Content-Type: application/json` for JSON responses.
- **Fixed attendance duplicate prevention** — Added proper UNIQUE constraint handling with user-friendly error message instead of raw MySQL error on duplicate attendance entries.

---

### Documentation

- **Setup documentation** — Expanded `README.md` with detailed installation steps (XAMPP/Docker), environment configuration, database setup, and first-run instructions.
- **API documentation** — Created `docs/API.md` documenting all endpoints, required parameters, authentication requirements, and response formats.
- **Contributing guidelines** — Added `CONTRIBUTING.md` with code style rules, branch naming conventions, and pull request template.
- **Changelog** — This file (`CHANGELOG.md`) documenting all changes.

---

### File Structure Changes

```
internship-portal/
├── .env.example                    # NEW: Environment configuration template
├── .htaccess                       # NEW: URL rewriting + security headers
├── composer.json                   # NEW: PHP dependencies + PSR-4 autoloading
├── tailwind.config.js              # NEW: Tailwind CSS configuration
├── router.php                      # NEW: Centralized routing
├── CHANGELOG.md                    # NEW: This file
│
├── config/
│   ├── database.php                # MODIFIED: Singleton pattern
│   ├── config.php                  # NEW: Environment-based configuration
│   └── constants.php               # NEW: Application constants
│
├── includes/
│   ├── session.php                 # MODIFIED: Simplified, delegates to middleware
│   └── helpers.php                 # NEW: Reusable helper functions
│
├── src/                            # NEW: Application namespace (PSR-4)
│   ├── Controllers/
│   │   ├── BaseController.php      # NEW: Base controller class
│   │   ├── AuthController.php      # MODIFIED: Extends BaseController
│   │   ├── AdminController.php     # MODIFIED: Extends BaseController
│   │   ├── MentorController.php    # MODIFIED: Extends BaseController
│   │   ├── StudentController.php   # MODIFIED: Extends BaseController
│   │   ├── ChatController.php      # MODIFIED: Extends BaseController
│   │   └── NotificationController.php  # NEW
│   ├── Middleware/
│   │   └── AuthMiddleware.php      # NEW: Authentication/authorization middleware
│   └── Helpers/
│       ├── Logger.php              # NEW: File-based logging
│       └── Validator.php           # NEW: Input validation
│
├── models/
│   ├── User.php                    # MODIFIED: Uses autoloading, prepared statements
│   ├── Task.php                    # NEW: Task model
│   ├── Attendance.php              # NEW: Attendance model
│   ├── Assignment.php              # NEW: Assignment model
│   ├── Message.php                 # NEW: Message model
│   ├── Notification.php            # NEW: Notification model
│   └── AuditLog.php                # NEW: Audit log model
│
├── assets/
│   ├── css/
│   │   ├── main.css                # NEW: Global styles (extracted from header.php)
│   │   ├── components.css          # NEW: Reusable component styles
│   │   └── print.css               # NEW: Print-optimized stylesheet
│   ├── js/
│   │   ├── app.js                  # NEW: Global JS (theme toggle, sidebar, toasts)
│   │   ├── chat.js                 # NEW: Chat functionality (extracted from chat.php)
│   │   ├── table.js                # NEW: Table sorting, pagination, search
│   │   ├── modal.js                # NEW: Modal/dialog management
│   │   └── upload.js               # NEW: File upload handling
│   └── images/
│       └── logo.svg                # NEW: Application logo
│
├── storage/                        # NEW: Non-public storage
│   ├── logs/
│   │   └── app.log                 # NEW: Application logs
│   └── cache/                      # NEW: Query cache
│
├── views/
│   ├── layouts/
│   │   ├── header.php              # MODIFIED: Removed inline CSS, added dark mode
│   │   ├── sidebar.php             # MODIFIED: Redesigned navigation
│   │   └── footer.php              # MODIFIED: External JS includes
│   ├── auth/
│   │   ├── login.php               # MODIFIED: Split layout, password toggle
│   │   ├── register.php            # MODIFIED: Multi-step form
│   │   ├── forgot_password.php     # NEW: Password reset request
│   │   └── reset_password.php      # NEW: Password reset form
│   ├── admin/
│   │   ├── dashboard.php           # MODIFIED: Animated stats, sparklines
│   │   ├── users.php               # MODIFIED: Bulk actions, detail panel
│   │   ├── assign_mentors.php      # MODIFIED: Improved UX
│   │   ├── reports.php             # MODIFIED: Date filter, donut chart
│   │   ├── attendance.php          # NEW: Admin attendance management
│   │   ├── add_user.php            # NEW: Add user modal (AJAX)
│   │   ├── audit_log.php           # NEW: Audit log viewer
│   │   └── system_health.php       # NEW: System health dashboard
│   ├── mentor/
│   │   ├── dashboard.php           # MODIFIED: Real data queries
│   │   ├── students.php            # MODIFIED: Progress overview
│   │   ├── tasks.php               # MODIFIED: Batch grading, rubrics
│   │   ├── attendance.php          # MODIFIED: Calendar heatmap
│   │   └── student_detail.php      # NEW: Individual student progress view
│   ├── student/
│   │   ├── dashboard.php           # MODIFIED: Progress tracker
│   │   ├── tasks.php               # MODIFIED: Visual progress indicators
│   │   ├── attendance.php          # MODIFIED: Calendar heatmap view
│   │   ├── certificate.php         # MODIFIED: PDF download
│   │   ├── gradebook.php           # NEW: Grade overview page
│   │   └── settings.php            # NEW: Profile & settings page
│   ├── notifications.php           # NEW: Notification center
│   ├── profile.php                 # NEW: User profile page
│   ├── settings.php                # NEW: User settings page
│   ├── verify_certificate.php      # NEW: Public certificate verification
│   └── chat.php                    # MODIFIED: Redesigned with read receipts
│
├── database/
│   ├── schema.sql                  # MODIFIED: New tables and columns
│   └── migrations/                 # NEW: Incremental migration scripts
│       ├── 001_add_password_resets.sql
│       ├── 002_add_remember_tokens.sql
│       ├── 003_add_audit_log.sql
│       ├── 004_add_notifications.sql
│       ├── 005_add_login_attempts.sql
│       ├── 006_add_user_sessions.sql
│       └── 007_add_user_columns.sql
│
├── uploads/                        # MODIFIED: Added .htaccess for security
│   ├── .htaccess                   # NEW: Deny PHP execution
│   ├── documents/
│   ├── profile_images/
│   ├── resumes/
│   └── submissions/
│
├── certificates/                   # Now contains generated PDFs
├── reports/                        # Now contains generated reports
└── public/                         # NEW: Web-accessible root
    └── .htaccess                   # NEW: Rewrite rules
```

---

## [1.0.0] - 2026-08-01

### Initial Release

- Core 3-role system (Admin, Mentor, Student)
- User authentication (login, register, logout)
- Session management with timeout
- Admin dashboard with stats and Chart.js charts
- Admin user management (view, mark complete, assign mentors)
- Admin reports page
- Mentor dashboard (hardcoded data)
- Mentor student list
- Mentor task creation and grading
- Mentor attendance viewing
- Student dashboard with real data
- Student task viewing and submission
- Student attendance check-in
- Student certificate viewing
- AJAX chat between roles
- MySQL database with 7 tables
- Glassmorphism UI with Tailwind CSS CDN
- Font Awesome icons
- Responsive sidebar navigation
