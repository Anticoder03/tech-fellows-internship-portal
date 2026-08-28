<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InternPortal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui']
                    },
                    boxShadow: {
                        glass: '0 24px 80px rgba(15, 23, 42, 0.14)'
                    }
                }
            }
        };
    </script>
    <style>
        :root {
            color-scheme: light;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.22), transparent 30%),
                radial-gradient(circle at top right, rgba(16, 185, 129, 0.18), transparent 26%),
                linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
        }

        body::before,
        body::after {
            content: '';
            position: fixed;
            inset: auto;
            width: 22rem;
            height: 22rem;
            border-radius: 9999px;
            filter: blur(90px);
            opacity: 0.45;
            pointer-events: none;
            z-index: 0;
        }

        body::before {
            top: -6rem;
            right: -5rem;
            background: rgba(96, 165, 250, 0.55);
        }

        body::after {
            bottom: -7rem;
            left: -6rem;
            background: rgba(34, 197, 94, 0.32);
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.66);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.65);
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.12);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 16px 45px rgba(15, 23, 42, 0.08);
        }

        .soft-border {
            border: 1px solid rgba(148, 163, 184, 0.16);
        }

        .sidebar-active {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.16), rgba(37, 99, 235, 0.08));
            border: 1px solid rgba(59, 130, 246, 0.22);
            color: #0f172a;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }

        .page-hero {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.84), rgba(255, 255, 255, 0.55));
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .app-shell {
            position: relative;
            z-index: 1;
        }

        .section-label {
            letter-spacing: 0.28em;
            text-transform: uppercase;
            font-size: 0.72rem;
            font-weight: 700;
            color: #2563eb;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            border-radius: 1.75rem;
            border: 1px solid rgba(255, 255, 255, 0.72);
            background: rgba(255, 255, 255, 0.74);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            inset: auto -2rem -2rem auto;
            width: 7rem;
            height: 7rem;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.14), transparent 72%);
            pointer-events: none;
        }

        .student-nav-item {
            position: relative;
            overflow: hidden;
        }

        .student-nav-item::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.12), rgba(99, 102, 241, 0.04));
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .student-nav-item:hover::before,
        .student-nav-item.sidebar-active::before {
            opacity: 1;
        }
    </style>
</head>
<body class="relative flex h-screen overflow-hidden text-slate-900 antialiased app-shell">
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute -top-20 left-1/4 h-64 w-64 rounded-full bg-sky-400/20 blur-3xl"></div>
        <div class="absolute top-1/3 -right-20 h-72 w-72 rounded-full bg-emerald-400/15 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 h-80 w-80 rounded-full bg-indigo-400/10 blur-3xl"></div>
    </div>
    <!-- Mobile sidebar backdrop -->
    <div x-show="isSidebarOpen" class="fixed inset-0 z-20 transition-opacity bg-slate-950/35 backdrop-blur-sm lg:hidden"></div>
