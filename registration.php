<?php
// index.php - Smart Library with white/blue/black register page (PHP version)
// All pages: home, login, register, search, services, duedate, feedback, about

// Determine which page to display (default: home)
$valid_pages = ['home', 'login', 'register', 'search', 'services', 'duedate', 'feedback', 'about'];
$page = isset($_GET['page']) && in_array($_GET['page'], $valid_pages) ? $_GET['page'] : 'home';

// Page titles for browser tab
$page_titles = [
    'home' => 'Smart Library · Home',
    'login' => 'Smart Library · Login',
    'register' => 'Smart Library · Register',
    'search' => 'Smart Library · Search',
    'services' => 'Smart Library · Services',
    'duedate' => 'Smart Library · Due/Return',
    'feedback' => 'Smart Library · Feedback',
    'about' => 'Smart Library · About'
];
$page_title = $page_titles[$page];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: #f4f7fc;
            color: #111;
            line-height: 1.5;
        }

        /* ========== GLOBAL COLOR PALETTE ========== */
        :root {
            --charcoal: #121212;
            --soft-purple: #8a6de9;
            --light-gray: #eaeef5;
            --pure-white: #ffffff;
            --accent-blue: #1e3a8a;
            --accent-bright-blue: #2563eb;
            --black: #000000;
            --gray-soft: #f8fafc;
        }

        /* navigation */
        .navbar {
            background-color: #0c0c0c;
            padding: 1rem 0;
            border-bottom: 1px solid #2a2a2a;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem 1.2rem;
            list-style: none;
            justify-content: center;
            align-items: center;
        }

        .nav-links li a {
            color: #d1d1d1;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 40px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 1rem;
        }

        .nav-links li a i {
            color: var(--soft-purple);
        }

        .nav-links li a:hover,
        .nav-links li a.active {
            background-color: #2f293a;
            color: white;
        }

        .nav-links li a:hover i,
        .nav-links li a.active i {
            color: #c9aeff;
        }

        /* pages container - in PHP we show only one page at a time */
        .pages {
            margin-top: 2.2rem;
            margin-bottom: 4rem;
        }

        .page {
            display: block; /* Only current page is shown, no need for toggling */
        }

        /* ========== TYPOGRAPHY ========== */
        h1, h2, h3 {
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        h1 {
            font-size: 2.7rem;
            background: linear-gradient(130deg, #ffffff 0%, var(--soft-purple) 80%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        h2 {
            color: white;
            font-size: 2rem;
            border-left: 6px solid var(--soft-purple);
            padding-left: 1.2rem;
            margin: 2rem 0 1.5rem 0;
        }

        /* HOME library images */
        .library-showcase {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            justify-content: center;
            margin: 2rem 0 1rem;
        }

        .showcase-img {
            width: 100%;
            max-width: 320px;
            height: 200px;
            border-radius: 28px;
            background: linear-gradient(145deg, #1f1b2b, #16121f);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 30px -8px black;
            border: 1px solid #3f3151;
            color: var(--soft-purple);
            font-size: 1rem;
            flex-direction: column;
            gap: 0.5rem;
        }

        .showcase-img i {
            font-size: 3.5rem;
            filter: drop-shadow(0 0 8px #b187e6);
        }

        .showcase-img span {
            background: #2a2433;
            padding: 0.2rem 1.2rem;
            border-radius: 40px;
            font-size: 0.9rem;
            color: #ccc;
        }

        /* card general */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .card {
            background: #1e1e1e;
            border-radius: 28px;
            padding: 1.8rem 1.4rem;
            border: 1px solid #2c2c2c;
            box-shadow: 0 15px 30px -10px black;
            color: #ddd;
        }

        /* ------- REGISTER PAGE SPECIFIC: WHITE BACKGROUND + BLACK/BLUE FONTS ------- */
        .register-white-card {
            background-color: #ffffff;
            border-radius: 40px;
            padding: 2.5rem 2.8rem;
            max-width: 700px;
            margin: 1rem auto 2rem auto;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid #e2e8f0;
            color: #000000;
        }

        .register-white-card h2 {
            color: #1e3a8a;
            font-size: 2.2rem;
            border-left: 8px solid #2563eb;
            padding-left: 1.2rem;
            margin-top: 0;
            margin-bottom: 2rem;
            background: transparent;
            -webkit-text-fill-color: #1e3a8a;
            background: none;
        }

        .register-white-card label {
            color: #0b1b3a;
            font-weight: 600;
            margin-bottom: 0.3rem;
            display: block;
            font-size: 0.95rem;
        }

        .register-white-card input,
        .register-white-card select,
        .register-white-card textarea {
            width: 100%;
            padding: 1rem 1.4rem;
            background-color: #f9fcff;
            border: 1.5px solid #cbd5e1;
            border-radius: 60px;
            font-size: 1rem;
            color: #0b1a33;
            transition: 0.2s;
        }

        .register-white-card input:focus,
        .register-white-card select:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
            background-color: #ffffff;
        }

        .register-white-card button {
            background-color: #1e3a8a;
            color: white;
            font-weight: 700;
            padding: 1rem 2.2rem;
            border: none;
            border-radius: 60px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: 0.2s;
            width: 100%;
            margin-top: 0.5rem;
            box-shadow: 0 10px 20px -8px #1e3a8a66;
            border: 1px solid #2563eb;
        }

        .register-white-card button:hover {
            background-color: #2563eb;
            box-shadow: 0 15px 25px -8px #1e3a8a;
        }

        .register-white-card i {
            color: #1e3a8a;
            margin-right: 8px;
        }

        /* glass panel for other pages */
        .glass-panel {
            background: rgba(20, 20, 20, 0.8);
            backdrop-filter: blur(8px);
            border: 1px solid #3a2b4a;
            border-radius: 32px;
            padding: 2rem;
        }

        /* due row */
        .due-row {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            background: #1a1a1a;
            border-radius: 40px;
            padding: 1.6rem 2rem;
            border: 1px solid #312942;
            margin-top: 1rem;
            color: #ddd;
        }

        .badge {
            background: #2f293a;
            color: var(--soft-purple);
            padding: 0.2rem 1rem;
            border-radius: 40px;
            display: inline-block;
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: #232323;
            border-radius: 60px;
            border: 1px solid #3a2b4a;
            padding: 0.3rem 0.3rem 0.3rem 1.5rem;
            margin: 2rem 0;
        }

        .search-bar i {
            color: var(--soft-purple);
        }

        .search-bar input {
            border: none;
            background: transparent;
            padding: 0.9rem 0.8rem;
            color: white;
            width: 100%;
        }

        .search-bar button {
            border-radius: 60px;
            padding: 0.7rem 2rem;
            background: var(--soft-purple);
            color: black;
            font-weight: 600;
        }

        footer {
            text-align: center;
            color: #888;
            padding: 2.5rem 0 1.5rem;
            border-top: 1px solid #242424;
        }

        /* Active nav link in PHP */
        .nav-link-active {
            background-color: #2f293a;
            color: white !important;
        }
        .nav-link-active i {
            color: #c9aeff !important;
        }

        hr {
            border: 0.5px solid #2a2a2a;
        }

        @media (max-width: 700px) {
            .container { padding: 0 1rem; }
            .register-white-card { padding: 1.8rem; }
        }
    </style>
</head>
<body>
    <!-- navigation (multipage) with PHP active state -->
    <nav class="navbar">
        <div class="container">
            <ul class="nav-links">
                <li><a href="?page=home" class="nav-link <?php echo $page == 'home' ? 'nav-link-active' : ''; ?>"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="?page=login" class="nav-link <?php echo $page == 'login' ? 'nav-link-active' : ''; ?>"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <li><a href="?page=register" class="nav-link <?php echo $page == 'register' ? 'nav-link-active' : ''; ?>"><i class="fas fa-user-plus"></i> Register</a></li>
                <li><a href="?page=search" class="nav-link <?php echo $page == 'search' ? 'nav-link-active' : ''; ?>"><i class="fas fa-search"></i> Search</a></li>
                <li><a href="?page=services" class="nav-link <?php echo $page == 'services' ? 'nav-link-active' : ''; ?>"><i class="fas fa-book-open"></i> Services</a></li>
                <li><a href="?page=duedate" class="nav-link <?php echo $page == 'duedate' ? 'nav-link-active' : ''; ?>"><i class="fas fa-calendar-alt"></i> Due/Return</a></li>
                <li><a href="?page=feedback" class="nav-link <?php echo $page == 'feedback' ? 'nav-link-active' : ''; ?>"><i class="fas fa-comment"></i> Feedback</a></li>
                <li><a href="?page=about" class="nav-link <?php echo $page == 'about' ? 'nav-link-active' : ''; ?>"><i class="fas fa-info-circle"></i> About</a></li>
            </ul>
        </div>
    </nav>

    <main class="container pages">
        <!-- ********** DYNAMIC PAGE CONTENT ********** -->
        
        <?php if ($page == 'home'): ?>
        <!-- HOME PAGE (charcoal/purple theme) -->
        <section id="home" class="page">
            <h1>smart library</h1>
            <p style="color: #ccc;">intelligent · modern · connected</p>
            <div class="library-showcase">
                <div class="showcase-img"><i class="fas fa-robot"></i> <span>AI stacks</span></div>
                <div class="showcase-img"><i class="fas fa-book-reader"></i> <span>smart reading</span></div>
                <div class="showcase-img"><i class="fas fa-vr-cardboard"></i> <span>VR study</span></div>
                <div class="showcase-img"><i class="fas fa-laptop-code"></i> <span>digital archives</span></div>
            </div>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin: 2rem 0;">
                <div style="background: #1a1a1a; border-radius: 30px; padding: 1.2rem; flex:1; border:1px solid #4a2f6e;">
                    <i class="fas fa-wifi" style="color: var(--soft-purple);"></i>  smart lockers 24/7
                </div>
                <div style="background: #1a1a1a; border-radius: 30px; padding: 1.2rem; flex:1; border:1px solid #4a2f6e;">
                    <i class="fas fa-camera" style="color: var(--soft-purple);"></i>  AI inventory
                </div>
            </div>
            <h2>today's picks</h2>
            <div class="card-grid">
                <div class="card"><i class="fas fa-clock" style="color: var(--soft-purple);"></i> open until 22:00</div>
                <div class="card"><i class="fas fa-language"></i> 50+ languages</div>
                <div class="card"><i class="fas fa-book"></i> 12k e‑resources</div>
            </div>
        </section>

        <?php elseif ($page == 'login'): ?>
        <!-- LOGIN PAGE (consistent dark) -->
        <section id="login" class="page">
            <h2><i class="fas fa-sign-in-alt"></i> login</h2>
            <div class="glass-panel" style="max-width:500px; margin:0 auto;">
                <form method="post" action="">
                    <div class="form-group"><label>Library ID</label><input type="text" name="library_id"></div>
                    <div class="form-group"><label>Password</label><input type="password" name="password"></div>
                    <button type="submit" class="btn" style="background: var(--soft-purple);">login</button>
                </form>
            </div>
        </section>

        <?php elseif ($page == 'register'): ?>
        <!-- REGISTER PAGE — INNOVATIVE WHITE BACKGROUND + BLACK/BLUE -->
        <section id="register" class="page">
            <div class="register-white-card">
                <h2><i class="fas fa-user-plus" style="color:#1e3a8a;"></i> create smart account</h2>
                <p style="color: #0b1b3a; margin-bottom: 1.8rem; font-weight: 400;">Join the future of libraries — all fields required</p>

                <form method="post" action="">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> full name</label>
                        <input type="text" name="fullname" placeholder="e.g., Morgan Chen" style="color: black;">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> email address</label>
                        <input type="email" name="email" placeholder="morgan@smartlib.com">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> phone (with country code)</label>
                        <input type="tel" name="phone" placeholder="+1 234 567 890">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-language"></i> preferred languages</label>
                        <input type="text" name="languages" placeholder="e.g., English, Spanish, Mandarin">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> create password</label>
                        <input type="password" name="password" placeholder="········">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-id-card"></i> library card (optional)</label>
                        <input type="text" name="library_card" placeholder="leave blank for new">
                    </div>
                    <button type="submit"><i class="fas fa-arrow-right"></i> register with smart access</button>
                    <p style="margin-top: 1.4rem; font-size: 0.9rem; color: #1e3a8a; text-align: center;">
                        <i class="fas fa-shield-alt"></i> 256‑bit encrypted · GDPR ready
                    </p>
                </form>
            </div>
            <div style="text-align:center; color:#4466aa; margin-top:0.5rem;"><i class="fas fa-check-circle"></i> white background · black & blue typography</div>
        </section>

        <?php elseif ($page == 'search'): ?>
        <!-- SEARCH PAGE (with search icon) -->
        <section id="search" class="page">
            <h2><i class="fas fa-search"></i> search</h2>
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="title, author, topic ...">
                <button><i class="fas fa-arrow-right"></i> go</button>
            </div>
            <div class="badge">semantic AI · 12k results</div>
        </section>

        <?php elseif ($page == 'services'): ?>
        <!-- SERVICES PAGE -->
        <section id="services" class="page">
            <h2><i class="fas fa-concierge-bell"></i> services</h2>
            <div class="card-grid">
                <div class="card"><i class="fas fa-language fa-2x" style="color: var(--soft-purple);"></i><h3>languages</h3><p>50+ including braille</p></div>
                <div class="card"><i class="fas fa-circle-check fa-2x" style="color: var(--soft-purple);"></i><h3>availability</h3><p>real‑time shelf status</p></div>
                <div class="card"><i class="fas fa-headphones fa-2x"></i><h3>AI assist</h3><p>24/7 chat</p></div>
            </div>
        </section>

        <?php elseif ($page == 'duedate'): ?>
        <!-- DUE DATE / RETURN PAGE -->
        <section id="duedate" class="page">
            <h2><i class="fas fa-calendar-alt"></i> due & return</h2>
            <div class="due-row">
                <div><i class="fas fa-book"></i> <strong>Neural Networks</strong> <br> due: 2025-04-12</div>
                <div><i class="fas fa-book"></i> <strong>Smart Cities</strong> <br> due: 2025-04-18</div>
                <div><i class="fas fa-undo-alt"></i> return via smart kiosk</div>
            </div>
        </section>

        <?php elseif ($page == 'feedback'): ?>
        <!-- FEEDBACK PAGE -->
        <section id="feedback" class="page">
            <h2><i class="fas fa-star"></i> feedback</h2>
            <div class="glass-panel">
                <form method="post" action="">
                    <textarea name="message" rows="3" placeholder="your experience..."></textarea>
                    <button type="submit">send</button>
                </form>
            </div>
        </section>

        <?php elseif ($page == 'about'): ?>
        <!-- ABOUT US PAGE -->
        <section id="about" class="page">
            <h2><i class="fas fa-users"></i> about</h2>
            <div style="background:#1e1e1e; border-radius:30px; padding:2rem; color:#ccc;">
                <p><strong>smart library</strong> · founded 2022 · inclusive AI · 50k members</p>
                <p style="margin-top:1rem;">📍 245 knowledge street · #smart-purple</p>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <footer class="container">
        <p><i class="fas fa-robot" style="color: var(--soft-purple);"></i> smart library · charcoal & purple · <?php echo htmlspecialchars($page); ?> page</p>
    </footer>

    <!-- No JavaScript needed for page switching in PHP version -->
    <!-- floating note -->
    <div style="position:fixed; bottom:10px; right:10px; background:#1e1e3f; color:#b1b1ff; padding:0.3rem 1.2rem; border-radius:60px; font-size:0.8rem; border:1px solid #6d5f9a; z-index:99;">
        ⚡ <?php echo $page == 'register' ? 'Register: white background · black/blue fonts' : htmlspecialchars($page) . ' page'; ?>
    </div>
</body>
</html>