<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduNexus - Premium Monolith</title>
    <?php require_once __DIR__ . '/../vite.php'; ?>
    <?= vite_assets() ?>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-light: #818cf8;
            --secondary: #ec4899;
            --dark: #0f172a;
            --dark/80: rgba(15, 23, 42, 0.8);
            --light: #f8fafc;
            --surface: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            background-color: var(--dark);
            color: var(--light);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }
        
        /* Animated Background Gradients */
        .bg-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, var(--primary) 0%, transparent 70%);
            top: -200px;
            left: -200px;
            opacity: 0.15;
            filter: blur(80px);
            z-index: -1;
            animation: pulse 10s infinite alternate;
        }

        .bg-glow-right {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, var(--secondary) 0%, transparent 70%);
            bottom: -100px;
            right: -100px;
            opacity: 0.15;
            filter: blur(80px);
            z-index: -1;
            animation: pulse 8s infinite alternate-reverse;
        }

        @keyframes pulse {
            0% { transform: scale(1) translate(0, 0); }
            100% { transform: scale(1.2) translate(50px, 50px); }
        }

        /* Glassmorphism Header */
        .site-header {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 1.25rem 4rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-sizing: border-box;
            background: transparent;
        }

        .site-header.scrolled {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1rem 4rem;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 700;
            text-decoration: none;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.5px;
        }

        .logo span {
            background: linear-gradient(to right, var(--primary-light), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        nav a {
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            margin-left: 2rem;
            transition: color 0.3s;
        }

        nav a:hover {
            color: white;
        }

        /* Glass Buttons */
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 999px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(255,255,255,0.2);
        }

        .btn-gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            box-shadow: 0 10px 20px -10px var(--primary);
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -10px var(--primary);
            filter: brightness(1.1);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 2rem;
            position: relative;
        }

        .badge {
            background: rgba(99, 102, 241, 0.2);
            border: 1px solid rgba(99, 102, 241, 0.4);
            color: var(--primary-light);
            padding: 0.5rem 1rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 2rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            animation: fadeUp 0.8s ease forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero h1 {
            font-size: clamp(3rem, 6vw, 5.5rem);
            font-weight: 700;
            line-height: 1.1;
            margin: 0 0 1.5rem 0;
            max-width: 1000px;
            letter-spacing: -2px;
            animation: fadeUp 1s ease forwards 0.2s;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero p {
            font-size: 1.25rem;
            color: #94a3b8;
            max-width: 600px;
            margin: 0 auto 3rem auto;
            line-height: 1.7;
            animation: fadeUp 1s ease forwards 0.4s;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            animation: fadeUp 1s ease forwards 0.6s;
            opacity: 0;
            transform: translateY(20px);
        }

        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Feature Grid Glass Cards */
        .features {
            padding: 8rem 4rem;
            position: relative;
            z-index: 10;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 2.5rem;
            transition: all 0.4s ease;
        }

        .glass-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 20px 40px -20px rgba(0,0,0,0.5), inset 0 0 0 1px rgba(255,255,255,0.1);
        }

        .glass-card h3 {
            font-size: 1.5rem;
            margin: 0 0 1rem 0;
            color: white;
        }

        .glass-card p {
            color: #94a3b8;
            line-height: 1.6;
            margin: 0;
        }
    </style>
</head>
<body>

    <div class="bg-glow"></div>
    <div class="bg-glow-right"></div>

    <header class="site-header" id="mainHeader">
        <a href="/" class="logo">Edu<span>Nexus</span></a>
        <nav>
            <a href="#">Platform</a>
            <a href="#">Solutions</a>
            <a href="#">Resources</a>
            <a href="/login" class="btn btn-glass" style="margin-left: 2rem;">Sign In</a>
        </nav>
    </header>

    <section class="hero">
        <div class="badge">Next Generation OS</div>
        <h1>The Ultimate Monolithic <br><span>Education Platform.</span></h1>
        <p>A beautifully unified, lightning-fast PHP powerhouse. Say goodbye to fragmented microservices and hello to seamless, server-side rendered perfection.</p>
        <div class="hero-actions">
            <a href="/dashboard" class="btn btn-gradient">Enter Dashboard</a>
            <a href="#" class="btn btn-glass">Read Documentation</a>
        </div>
    </section>

    <section class="features">
        <div class="features-grid">
            <div class="glass-card">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">⚡️</div>
                <h3>Hyper Fast SSR</h3>
                <p>Pure PHP delivering native HTML directly from the server. Zero client-side hydration delays. Instant interactivity.</p>
            </div>
            <div class="glass-card">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🔐</div>
                <h3>Fort Knox Security</h3>
                <p>Enterprise-grade local SQLite PDO architecture. Immune to massive NoSQL injection vectors. Secure by default.</p>
            </div>
            <div class="glass-card">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🎨</div>
                <h3>Glassmorphic UI</h3>
                <p>Top-tier aesthetic design. Dynamic blur filters, advanced CSS variables, and fluid keyframe animations baked right in.</p>
            </div>
        </div>
    </section>

</body>
</html>
