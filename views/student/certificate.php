<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
requireStudent();

$database = new Database();
$conn = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Get Student Data
$stmt = $conn->prepare("SELECT s.status, s.start_date, s.end_date, s.university, u.first_name, u.last_name FROM students s JOIN users u ON s.user_id = u.id WHERE u.id = ?");
$stmt->execute([$user_id]);
$student = $stmt->fetch();
if (!$student) {
    die("Error: Student profile not found in database. Please ensure your profile is fully set up.");
}

$is_eligible = ($student['status'] === 'completed');

include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="mb-6 flex items-center justify-between gap-4 print:hidden">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Student achievement</p>
        <h3 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Internship Certificate</h3>
    </div>
</div>

<?php if (!$is_eligible): ?>
    <div class="glass-card mb-6 rounded-[1.5rem] border-l-4 border-amber-400 p-4 print:hidden">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fa-solid fa-triangle-exclamation text-amber-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-slate-700">
                    Your certificate will be available here once your internship status is marked as <strong>completed</strong> by an administrator.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Preview mode -->
    <div class="opacity-50 pointer-events-none select-none filter blur-sm">
<?php else: ?>
    <div class="mb-4 text-right print:hidden">
        <button onclick="window.print()" class="inline-flex items-center rounded-2xl border border-transparent bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-2 font-semibold text-xs uppercase tracking-widest text-white shadow-lg shadow-sky-500/25 transition hover:brightness-110 focus:outline-none focus:ring-4 focus:ring-sky-200">
            <i class="fa-solid fa-print mr-2"></i> Print / Save PDF
        </button>
    </div>
    <div>
<?php endif; ?>

    <!-- Certificate HTML Layout -->
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #certificate-container, #certificate-container * {
                visibility: visible;
            }
            #certificate-container {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 0;
            }
            /* Set landscape for printing */
            @page { size: landscape; margin: 0; }
        }
        .cert-bg {
            background: linear-gradient(to bottom right, #ffffff, #eff6ff);
            border: 10px solid #0f172a;
            position: relative;
        }
        @media (min-width: 640px) {
            .cert-bg {
                border-width: 20px;
            }
        }
        .cert-bg::before {
            content: "";
            position: absolute;
            top: 5px; left: 5px; right: 5px; bottom: 5px;
            border: 2px solid #60a5fa;
        }
        .cert-pattern {
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>

    <div id="certificate-container" class="mx-auto mb-10 w-full max-w-5xl bg-white p-1 sm:p-2 shadow-2xl overflow-x-auto">
        <div class="cert-bg cert-pattern p-6 sm:p-10 lg:p-16 text-center min-h-[500px] sm:min-h-[600px] lg:min-h-[700px] flex flex-col justify-center relative">
            
            <div class="absolute top-4 left-4 sm:top-10 sm:left-10">
                <i class="fa-solid fa-graduation-cap text-3xl sm:text-6xl text-sky-800"></i>
            </div>
            
            <div class="absolute top-4 right-4 sm:top-10 sm:right-10 text-right">
                <p class="font-mono text-[10px] sm:text-xs text-slate-500">CERT-ID: <?= strtoupper(substr(md5($user_id . $student['start_date']), 0, 10)) ?></p>
                <p class="font-mono text-[10px] sm:text-xs text-slate-500">DATE: <?= date('F d, Y') ?></p>
            </div>

            <h1 class="mb-2 text-2xl sm:text-4xl lg:text-5xl font-bold tracking-wider text-slate-900 uppercase">Certificate of Completion</h1>
            <p class="mb-4 sm:mb-8 text-base sm:text-xl italic text-slate-600">This is proudly presented to</p>

            <h2 class="mb-4 sm:mb-8 inline-block min-w-[50%] border-b-2 border-slate-400 pb-2 text-3xl sm:text-5xl lg:text-6xl font-script text-slate-900" style="font-family: 'Great Vibes', cursive, serif;">
                <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>
            </h2>

            <p class="mx-auto max-w-2xl text-sm sm:text-base lg:text-xl leading-relaxed text-slate-700">
                For successfully completing the internship program at <strong class="text-slate-900">InternPortal Inc.</strong> <br>
                from <strong class="text-slate-900"><?= date('F d, Y', strtotime($student['start_date'])) ?></strong> to <strong class="text-slate-900"><?= date('F d, Y', strtotime($student['end_date'])) ?></strong>.
            </p>
            
            <p class="mx-auto mt-2 sm:mt-4 max-w-2xl text-xs sm:text-sm lg:text-base text-slate-600">
                During this period, the candidate demonstrated outstanding dedication, technical proficiency, and professional excellence.
            </p>

            <div class="mt-8 sm:mt-16 flex flex-col sm:flex-row justify-between items-center sm:items-end gap-6 sm:gap-4 px-4 sm:px-10 lg:px-20">
                <div class="text-center w-48 sm:w-64">
                    <div class="mb-2 border-b border-slate-500 pb-2">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Signature_of_John_Hancock.svg" class="h-8 sm:h-12 mx-auto opacity-70" alt="Signature">
                    </div>
                    <p class="font-bold text-sm sm:text-base text-slate-800">John Hancock</p>
                    <p class="text-xs sm:text-sm text-slate-500">Program Director</p>
                </div>

                <!-- Gold Seal -->
                <div class="relative w-20 h-20 sm:w-32 sm:h-32 flex items-center justify-center flex-shrink-0">
                    <div class="absolute inset-0 rounded-full border-4 border-amber-600 bg-amber-400 shadow-lg transform rotate-45"></div>
                    <div class="absolute inset-1 flex items-center justify-center rounded-full border-2 border-amber-500 bg-amber-300">
                        <span class="text-center text-xs sm:text-sm font-bold leading-tight text-amber-800">
                            SEAL OF<br>EXCELLENCE
                        </span>
                    </div>
                </div>

                <div class="text-center w-48 sm:w-64">
                    <div class="mb-2 h-10 sm:h-14 border-b border-slate-500 pb-2">
                        <!-- Placeholder for Mentor Signature -->
                    </div>
                    <p class="font-bold text-sm sm:text-base text-slate-800">Mentor / Supervisor</p>
                    <p class="text-xs sm:text-sm text-slate-500">InternPortal Inc.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
