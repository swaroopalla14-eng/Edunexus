<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduNexus - Admin Dashboard</title>
    <?= vite_assets() ?>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #ec4899;
            --dark: #0f172a;
            --surface: #1e293b;
            --glass: rgba(30, 41, 59, 0.7);
            --border: rgba(255, 255, 255, 0.08);
            --text: #f8fafc;
            --muted: #94a3b8;
        }

        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            background-color: var(--dark);
            color: var(--text);
            height: 100vh;
            overflow: hidden;
        }

        /* Dashboard Layout */
        .layout {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        /* Modern Sidebar */
        .sidebar {
            width: 280px;
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid var(--border);
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            z-index: 50;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo span {
            background: linear-gradient(to right, #818cf8, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .nav-item {
            padding: 0.875rem 1rem;
            border-radius: 12px;
            color: var(--muted);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(99, 102, 241, 0.1);
            color: white;
        }

        .nav-item.active {
            border-left: 3px solid var(--primary);
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.15) 0%, transparent 100%);
        }

        /* Main Content */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            position: relative;
        }

        /* Animated Background inside Main */
        .main::before {
            content: '';
            position: absolute;
            top: -200px;
            right: -200px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(99,102,241,0.1) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(60px);
            z-index: 0;
        }

        /* Top Header */
        .top-header {
            height: 80px;
            padding: 0 3rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(99,102,241,0.3);
        }

        .btn-logout {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            color: white;
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.5);
        }

        /* Dashboard Content */
        .content-area {
            padding: 3rem;
            position: relative;
            z-index: 10;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 600;
            margin: 0 0 0.5rem 0;
            color: white;
        }

        .page-subtitle {
            color: var(--muted);
            margin: 0 0 2.5rem 0;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--glass);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -20px rgba(0,0,0,0.5);
            background: rgba(30, 41, 59, 0.85);
        }

        .stat-card:hover::after {
            opacity: 1;
        }

        .stat-label {
            color: var(--muted);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
        }

        /* Announcements Feed */
        .announcements-wrapper {
            background: var(--glass);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem;
        }

        .feed-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .feed-header h2 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .announcement-item {
            padding: 1.5rem;
            border-radius: 12px;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 1rem;
            transition: background 0.2s;
        }

        .announcement-item:last-child {
            margin-bottom: 0;
        }

        .announcement-item:hover {
            background: rgba(255,255,255,0.04);
        }

        .announcement-title {
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            margin: 0 0 0.5rem 0;
        }

        .announcement-body {
            color: var(--muted);
            line-height: 1.6;
            margin: 0 0 1rem 0;
        }

        .announcement-meta {
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

    <div class="layout">
        <!-- Premium Sidebar -->
        <aside class="sidebar">
            <a href="/" class="logo">Edu<span>Nexus</span></a>
            
            <div style="margin-top: 1rem;" class="nav-links">
                <a href="/dashboard" class="nav-item active">Dashboard</a>
                <a href="#" class="nav-item">Academics</a>
                <a href="#" class="nav-item">Assignments</a>
                <a href="#" class="nav-item">Finance System</a>
                <a href="#" class="nav-item">Proctoring AI</a>
                <a href="#" class="nav-item">Settings</a>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="main">
            <header class="top-header">
                <div></div> <!-- Placeholder for search/breadcrumbs -->
                <div class="user-profile">
                    <span style="font-weight: 500;"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin User') ?></span>
                    <div class="avatar"><?= substr($_SESSION['user_name'] ?? 'A', 0, 1) ?></div>
                    <a href="/" class="btn-logout" style="margin-left: 1rem;">Sign Out</a>
                </div>
            </header>

            <main class="content-area">
                <h1 class="page-title">Command Center</h1>
                <p class="page-subtitle">Real-time systems overview and terminal constraints.</p>

                <!-- Dynamic Data Rendered via PHP PDO -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-label">Total Courses</div>
                        <div class="stat-value"><?= htmlspecialchars($courseCount ?? '0') ?></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Active Students</div>
                        <div class="stat-value"><?= htmlspecialchars($studentCount ?? '0') ?></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?= htmlspecialchars($assignmentCount ?? '0') ?></div>
                        <div class="stat-label" style="margin-top: 0.5rem;">Live Assignments</div>
                    </div>
                </div>

                <!-- Active Relational Data Loops -->
                <div class="announcements-wrapper">
                    <div class="feed-header">
                        <h2>Global Network Announcements</h2>
                        <a href="#" style="color: var(--primary); font-size: 0.875rem; text-decoration: none;">View All</a>
                    </div>
                    
                    <?php if(!empty($announcements)): foreach($announcements as $ann): ?>
                        <div class="announcement-item">
                            <h3 class="announcement-title"><?= htmlspecialchars($ann['title']) ?></h3>
                            <p class="announcement-body"><?= htmlspecialchars($ann['content']) ?></p>
                            <span class="announcement-meta">Broadcasted on <?= date('M d, Y', strtotime($ann['created_at'])) ?></span>
                        </div>
                    <?php endforeach; else: ?>
                        <p style="color: var(--muted); text-align: center; padding: 2rem;">No network broadcasts detected.</p>
                    <?php endif; ?>
                </div>

            </main>
        </div>
    </div>

</body>
</html>
