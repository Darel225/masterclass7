<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>EduManager – Gestion des Étudiants</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0a0f;
            --surface: #12121a;
            --surface2: #1a1a26;
            --border: rgba(255,255,255,0.07);
            --accent: #6c63ff;
            --accent2: #ff6b6b;
            --accent3: #43e97b;
            --text: #e8e8f0;
            --text-muted: #6b6b85;
            --glow: 0 0 40px rgba(108,99,255,0.15);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -20%;
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(108,99,255,0.08) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -20%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(67,233,123,0.05) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* NAV */
        .topbar {
            background: rgba(18,18,26,0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.3rem;
            letter-spacing: -0.5px;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-dot {
            width: 10px;
            height: 10px;
            background: var(--accent);
            border-radius: 50%;
            box-shadow: 0 0 12px var(--accent);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(0.85); }
        }

        .nav-badge {
            background: var(--surface2);
            border: 1px solid var(--border);
            color: var(--text-muted);
            font-size: 0.75rem;
            padding: 4px 12px;
            border-radius: 20px;
            font-family: 'DM Sans', sans-serif;
        }

        /* MAIN LAYOUT */
        .main-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
            position: relative;
            z-index: 1;
        }

        /* PAGE HEADER */
        .page-header {
            margin-bottom: 2.5rem;
        }

        .page-header h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            letter-spacing: -1px;
            color: #fff;
            line-height: 1.1;
        }

        .page-header h1 span {
            background: linear-gradient(135deg, var(--accent), #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-header p {
            color: var(--text-muted);
            margin-top: 0.5rem;
            font-size: 0.95rem;
        }

        /* CARDS */
        .card-dark {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--glow);
            animation: fadeUp 0.4s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* TABLE */
        .table-dark-custom {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.9rem;
        }

        .table-dark-custom thead th {
            background: var(--surface2);
            color: var(--text-muted);
            font-family: 'Syne', sans-serif;
            font-size: 0.72rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
        }

        .table-dark-custom thead th:first-child { border-radius: 10px 0 0 0; }
        .table-dark-custom thead th:last-child  { border-radius: 0 10px 0 0; }

        .table-dark-custom tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.2s;
        }

        .table-dark-custom tbody tr:hover {
            background: rgba(108,99,255,0.05);
        }

        .table-dark-custom tbody td {
            padding: 16px 20px;
            color: var(--text);
            vertical-align: middle;
        }

        .table-dark-custom tbody tr:last-child td { border-bottom: none; }

        .id-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 0.75rem;
            color: var(--text-muted);
            font-family: 'Syne', sans-serif;
        }

        .name-cell {
            font-weight: 500;
            color: #fff;
        }

        .email-cell {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .age-pill {
            display: inline-block;
            background: rgba(108,99,255,0.12);
            color: #a78bfa;
            border: 1px solid rgba(108,99,255,0.2);
            border-radius: 20px;
            padding: 3px 12px;
            font-size: 0.82rem;
            font-weight: 500;
        }

        /* BUTTONS */
        .btn-primary-custom {
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 20px rgba(108,99,255,0.3);
        }

        .btn-primary-custom:hover {
            background: #7c74ff;
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(108,99,255,0.4);
            color: #fff;
        }

        .btn-ghost {
            background: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 20px;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .btn-ghost:hover {
            background: var(--surface2);
            color: var(--text);
            border-color: rgba(255,255,255,0.15);
        }

        .btn-edit {
            background: rgba(251,191,36,0.1);
            color: #fbbf24;
            border: 1px solid rgba(251,191,36,0.2);
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 0.78rem;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-edit:hover {
            background: rgba(251,191,36,0.2);
            color: #fcd34d;
        }

        .btn-delete {
            background: rgba(255,107,107,0.1);
            color: #ff6b6b;
            border: 1px solid rgba(255,107,107,0.2);
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 0.78rem;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-delete:hover {
            background: rgba(255,107,107,0.2);
            color: #ff8585;
        }

        /* FORM */
        .form-group { margin-bottom: 1.5rem; }

        .form-label-custom {
            display: block;
            font-family: 'Syne', sans-serif;
            font-size: 0.75rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-control-custom {
            width: 100%;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            padding: 12px 16px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            transition: all 0.2s;
            outline: none;
        }

        .form-control-custom:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(108,99,255,0.15);
            background: rgba(108,99,255,0.05);
        }

        .form-control-custom::placeholder { color: var(--text-muted); }

        /* ALERTS */
        .alert-custom {
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: fadeUp 0.3s ease;
        }

        .alert-success {
            background: rgba(67,233,123,0.1);
            border: 1px solid rgba(67,233,123,0.2);
            color: #43e97b;
        }

        .alert-danger {
            background: rgba(255,107,107,0.1);
            border: 1px solid rgba(255,107,107,0.2);
            color: #ff6b6b;
        }

        /* STATS */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.2rem 1.5rem;
            animation: fadeUp 0.4s ease both;
        }

        .stat-card:nth-child(2) { animation-delay: 0.05s; }
        .stat-card:nth-child(3) { animation-delay: 0.1s; }

        .stat-label {
            font-size: 0.72rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text-muted);
            font-family: 'Syne', sans-serif;
        }

        .stat-value {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2rem;
            color: #fff;
            line-height: 1.1;
            margin-top: 4px;
        }

        .stat-value.purple { color: var(--accent); }
        .stat-value.green  { color: var(--accent3); }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
        }

        .empty-icon { font-size: 3rem; margin-bottom: 1rem; opacity: 0.4; }

        /* Section divider */
        .section-divider {
            height: 1px;
            background: var(--border);
            margin: 2rem 0;
        }

        /* Form actions */
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
        }
    </style>
</head>
<body>

<nav class="topbar">
    <a href="index.php" class="logo">
        <div class="logo-dot"></div>
        EduManager
    </a>
    <span class="nav-badge">v2.0</span>
</nav>

<div class="main-wrapper">