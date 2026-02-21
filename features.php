<?php
// index.php - Smart Library with enhanced Features page (PHP version)
// All pages: home, login, register, search, features, services, duedate, feedback, about

// Determine which page to display (default: home)
$valid_pages = ['home', 'login', 'register', 'search', 'features', 'services', 'duedate', 'feedback', 'about'];
$page = isset($_GET['page']) && in_array($_GET['page'], $valid_pages) ? $_GET['page'] : 'home';

// Page titles for browser tab
$page_titles = [
    'home' => 'Smart Library · Home',
    'login' => 'Smart Library · Login',
    'register' => 'Smart Library · Register',
    'search' => 'Smart Library · Search',
    'features' => 'Smart Library · Core Features',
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
            background-color: #f2f7ff;
            color: #111;
            line-height: 1.5;
        }

        /* ========== GLOBAL COLOR PALETTE ========== */
        :root {
            --pure-white: #ffffff;
            --soft-bg: #f8fcff;
            --black: #000000;
            --dark-blue: #0b2b5c;       
            --accent-blue: #1e4a8b;      
            --bright-blue: #2b6ef0;
            --light-blue-mist: #d9e9ff;
            --border-light: #cdddec;
        }

        /* navigation */
        .navbar {
            background-color: #0a1929;   
            padding: 1rem 0;
            border-bottom: 2px solid #1e4a8b;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 6px 14px rgba(0, 35, 70, 0.2);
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
            color: #ecf3ff;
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
            color: #7aa9ff;
        }

        .nav-links li a:hover,
        .nav-links li a.active {
            background-color: #1e3f6b;
            color: white;
        }

        .nav-links li a:hover i,
        .nav-links li a.active i {
            color: #c6dbff;
        }

        /* pages container - in PHP we show only one page at a time */
        .pages {
            margin-top: 2.5rem;
            margin-bottom: 4rem;
        }

        .page {
            display: block; /* Only current page is shown, no need for toggling */
        }

        /* ========== TYPOGRAPHY : BLACK / BLUE ========== */
        h1, h2, h3 {
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--dark-blue);
        }

        h1 {
            font-size: 3rem;
            margin-bottom: 0.25rem;
            color: #0b2b5c;
        }

        h2 {
            font-size: 2.2rem;
            border-left: 8px solid var(--bright-blue);
            padding-left: 1.3rem;
            margin: 2rem 0 1.5rem 0;
            color: #103a6b;
        }

        p, li, label {
            color: #1f2a3f;
        }

        /* ========== GLOBAL CARD STYLE ========== */
        .white-card {
            background: var(--pure-white);
            border-radius: 48px;
            padding: 2.5rem 2.8rem;
            box-shadow: 0 25px 45px -18px rgba(0, 40, 80, 0.25);
            border: 1px solid var(--border-light);
            margin-bottom: 2rem;
        }

        /* form elements */
        input, select, textarea {
            width: 100%;
            padding: 1rem 1.4rem;
            background: #f6fcff;
            border: 1.5px solid #b8ceec;
            border-radius: 60px;
            font-size: 1rem;
            color: #001a33;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2b6ef0;
            outline: none;
            box-shadow: 0 0 0 4px rgba(43, 110, 240, 0.2);
            background: white;
        }

        button, .btn {
            background: #103a6b;
            color: white;
            font-weight: 700;
            padding: 1rem 2.2rem;
            border: none;
            border-radius: 60px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.2s;
            border: 1px solid #2b6ef0;
            box-shadow: 0 10px 20px -10px #103a6b;
        }

        button:hover {
            background: #1e4e8f;
        }

        .badge {
            background: #e1efff;
            color: #0b2b5c;
            padding: 0.4rem 1.8rem;
            border-radius: 60px;
            display: inline-block;
            font-weight: 600;
            border: 1px solid #98b9e9;
        }

        /* ========== FEATURES PAGE SPECIAL ========== */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .feature-card {
            background: #f6fbff;
            border-radius: 36px;
            padding: 2.2rem 1.8rem;
            border: 1px solid #c6dafe;
            transition: all 0.2s ease;
            box-shadow: 0 8px 18px -6px rgba(0,60,130,0.08);
        }

        .feature-card:hover {
            transform: translateY(-6px);
            border-color: #2b6ef0;
            box-shadow: 0 20px 30px -12px #103a6b33;
        }

        .feature-icon {
            font-size: 2.8rem;
            color: #1e4a8b;
            margin-bottom: 1.2rem;
        }

        .feature-card h3 {
            font-size: 1.8rem;
            color: #0b2b5c;
            margin-bottom: 0.8rem;
        }

        .feature-card p {
            color: #1f4172;
            font-size: 1rem;
            line-height: 1.5;
        }

        .feature-tag {
            display: inline-block;
            background: #d5e6ff;
            color: #103a6b;
            border-radius: 40px;
            padding: 0.3rem 1.2rem;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 1.5rem;
            border: 1px solid #9bbaf0;
        }

        .feature-highlight {
            background: linear-gradient(145deg, #ecf5ff, #ffffff);
            border-radius: 40px;
            padding: 2rem;
            margin: 2.5rem 0 1rem;
            border: 1px solid #b7d2f5;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }

        .feature-highlight span {
            font-size: 1.3rem;
            color: #0b2b5c;
            font-weight: 600;
        }

        /* search page */
        .modern-search-bar {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 80px;
            border: 2px solid #bdd6f5;
            padding: 0.3rem 0.3rem 0.3rem 2rem;
            margin: 1.5rem 0 2rem;
        }

        .modern-search-bar i {
            color: #2b6ef0;
            font-size: 1.5rem;
        }

        .modern-search-bar input {
            border: none;
            background: transparent;
            padding: 1.2rem 1rem;
            width: 100%;
            font-size: 1.2rem;
        }

        .modern-search-bar button {
            padding: 0.9rem 2.5rem;
            background: #103a6b;
            border-radius: 60px;
            margin: 0.3rem;
        }

        .filter-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
            margin: 1.5rem 0 2.5rem;
        }

        .pill {
            background: #ecf3ff;
            color: #0f3d75;
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
            border: 1px solid #b9d2f5;
        }

        .result-item {
            background: #f6fbff;
            border-radius: 40px;
            padding: 1.4rem 2rem;
            margin-bottom: 1rem;
            border: 1px solid #d0e2fd;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }

        .availability {
            background: #c7e2c7;
            color: #0d4e0d;
            padding: 0.3rem 1.2rem;
            border-radius: 30px;
        }

        .feature-grid-home {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .feature-item-home {
            background: #f2f9ff;
            border-radius: 32px;
            padding: 1.8rem 1.4rem;
            border: 1px solid #c1d6f0;
        }

        /* Active nav link in PHP */
        .nav-link-active {
            background-color: #1e3f6b;
            color: white !important;
        }
        .nav-link-active i {
            color: #c6dbff !important;
        }

        .footer-note {
            text-align: center;
            color: #2f4858;
            padding: 2.5rem 0;
            border-top: 1px solid #bdd0e8;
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
                <li><a href="?page=features" class="nav-link <?php echo $page == 'features' ? 'nav-link-active' : ''; ?>"><i class="fas fa-star"></i> Features</a></li>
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
        <!-- HOME PAGE -->
        <section id="home" class="page">
            <div class="white-card">
                <h1><i class="fas fa-robot" style="color: #1e4a8b;"></i> smart library</h1>
                <p style="font-size:1.3rem; color:#1f4172;">intelligent · inclusive · innovative</p>
                <div class="feature-grid-home">
                    <div class="feature-item-home"><i class="fas fa-book-open"></i> AI recommendations</div>
                    <div class="feature-item-home"><i class="fas fa-microchip"></i> smart shelf</div>
                    <div class="feature-item-home"><i class="fas fa-globe"></i> 55+ languages</div>
                </div>
                <div class="badge">24k+ members · 15k digital items</div>
            </div>
        </section>

        <?php elseif ($page == 'login'): ?>
        <!-- LOGIN PAGE -->
        <section id="login" class="page">
            <h2><i class="fas fa-sign-in-alt"></i> login</h2>
            <div class="white-card" style="max-width:500px; margin:0 auto;">
                <form method="post" action="">
                    <div class="form-group"><label>Library ID</label><input type="text" name="library_id"></div>
                    <div class="form-group"><label>Password</label><input type="password" name="password"></div>
                    <button type="submit" style="width:100%;">login</button>
                </form>
            </div>
        </section>

        <?php elseif ($page == 'register'): ?>
        <!-- REGISTER PAGE -->
        <section id="register" class="page">
            <h2><i class="fas fa-user-plus"></i> register</h2>
            <div class="white-card" style="max-width:700px; margin:0 auto;">
                <form method="post" action="">
                    <div class="form-group"><label>full name</label><input type="text" name="fullname"></div>
                    <div class="form-group"><label>email</label><input type="email" name="email"></div>
                    <div class="form-group"><label>languages</label><input type="text" name="languages"></div>
                    <button type="submit">register</button>
                </form>
            </div>
        </section>

        <?php elseif ($page == 'search'): ?>
        <!-- SEARCH PAGE -->
        <section id="search" class="page">
            <div class="search-header" style="display:flex; gap:1rem; align-items:center;">
                <h2><i class="fas fa-search"></i> smart catalog</h2>
                <span class="badge"><i class="fas fa-robot"></i> AI‑powered</span>
            </div>
            <div class="modern-search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search by title, author, topic, ISBN...">
                <button><i class="fas fa-arrow-right"></i> discover</button>
            </div>
            <div class="filter-pills">
                <span class="pill"><i class="fas fa-book"></i> all</span>
                <span class="pill"><i class="fas fa-microchip"></i> AI & data</span>
                <span class="pill"><i class="fas fa-language"></i> languages</span>
            </div>
            <div class="result-item">
                <div><h4>Architects of Intelligence</h4><p>Martin Ford</p></div>
                <div class="availability">available</div>
            </div>
            <div class="result-item">
                <div><h4>The Smart Library Manifesto</h4><p>Chen & Kumar</p></div>
                <div class="availability" style="background:#ffecba; color:#7a5d00;">due 2025-05-06</div>
            </div>
        </section>

        <?php elseif ($page == 'features'): ?>
        <!-- FEATURES PAGE — ENHANCED WITH SIX FEATURE CARDS -->
        <section id="features" class="page">
            <h2><i class="fas fa-star" style="margin-right: 10px;"></i> why smart library? — core features</h2>
            <div class="white-card" style="padding: 2rem 2.2rem;">
                <!-- main features grid (six key innovations) -->
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-brain"></i></div>
                        <h3>AI recommendations</h3>
                        <p>Machine learning suggests books, articles, and resources tailored to your interests and reading history.</p>
                        <span class="feature-tag">personalized</span>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-robot"></i></div>
                        <h3>smart librarian 24/7</h3>
                        <p>Conversational AI assists with queries, reservations, and research guidance — any time, any language.</p>
                        <span class="feature-tag">always online</span>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-globe"></i></div>
                        <h3>55+ languages</h3>
                        <p>Multilingual interface and real‑time translation for catalog, searches, and community events.</p>
                        <span class="feature-tag">inclusive</span>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-vr-cardboard"></i></div>
                        <h3>VR reading & study</h3>
                        <p>Immersive virtual environments for deep focus, book clubs, and interactive learning.</p>
                        <span class="feature-tag">innovative</span>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-qrcode"></i></div>
                        <h3>instant digital checkout</h3>
                        <p>Scan with your phone — no waiting. E‑books, audiobooks, and articles delivered instantly.</p>
                        <span class="feature-tag">frictionless</span>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-leaf"></i></div>
                        <h3>sustainable smart shelves</h3>
                        <p>IoT sensors monitor usage, climate, and automate returns — reducing waste and energy.</p>
                        <span class="feature-tag">eco‑friendly</span>
                    </div>
                </div>

                <!-- feature highlight: due date AI -->
                <div class="feature-highlight">
                    <span><i class="fas fa-calendar-check" style="color: #1e4a8b;"></i>  predictive due date assistant</span>
                    <span class="badge">AI estimates your return habit</span>
                </div>

                <!-- extra details (availability, languages) -->
                <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; margin-top: 2rem;">
                    <div style="background:#eaf3ff; border-radius:40px; padding:1rem 2rem;">
                        <i class="fas fa-circle-check" style="color:#103a6b;"></i> real‑time availability
                    </div>
                    <div style="background:#eaf3ff; border-radius:40px; padding:1rem 2rem;">
                        <i class="fas fa-headphones" style="color:#103a6b;"></i>  audiobook syncing
                    </div>
                </div>
                <p style="margin-top: 2rem; color:#0b2b5c;"><i class="fas fa-microchip"></i>  all features are included in your free library membership.</p>
            </div>
        </section>

        <?php elseif ($page == 'services'): ?>
        <!-- SERVICES PAGE -->
        <section id="services" class="page">
            <h2><i class="fas fa-concierge-bell"></i> services</h2>
            <div class="white-card">
                <div class="feature-grid-home">
                    <div class="feature-item-home"><i class="fas fa-language"></i> 55+ languages</div>
                    <div class="feature-item-home"><i class="fas fa-circle-check"></i> real‑time availability</div>
                    <div class="feature-item-home"><i class="fas fa-ear-listen"></i> assistive tech</div>
                </div>
            </div>
        </section>

        <?php elseif ($page == 'duedate'): ?>
        <!-- DUE DATE & RETURN PAGE -->
        <section id="duedate" class="page">
            <h2><i class="fas fa-calendar-alt"></i> due / return</h2>
            <div class="white-card">
                <div style="display:flex; flex-wrap:wrap; gap:2rem;">
                    <div><i class="fas fa-book" style="color:#103a6b;"></i> <strong>AI ethics</strong><br>due 2025-05-12</div>
                    <div><i class="fas fa-book" style="color:#103a6b;"></i> <strong>Deep learning</strong><br>due 2025-05-18</div>
                </div>
            </div>
        </section>

        <?php elseif ($page == 'feedback'): ?>
        <!-- FEEDBACK PAGE -->
        <section id="feedback" class="page">
            <h2><i class="fas fa-star"></i> feedback</h2>
            <div class="white-card">
                <textarea rows="4" placeholder="share your experience..."></textarea>
                <button style="margin-top:1rem;">send feedback</button>
            </div>
        </section>

        <?php elseif ($page == 'about'): ?>
        <!-- ABOUT US PAGE -->
        <section id="about" class="page">
            <h2><i class="fas fa-users"></i> about us</h2>
            <div class="white-card">
                <p style="font-size:1.2rem;">Smart library: 50k+ members · AI hub · 4 branches</p>
                <p>📍 245 knowledge ave · contact@smartlib.io</p>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <footer class="container footer-note">
        <p><i class="fas fa-robot" style="color: #1e4a8b;"></i> smart library · white/black/blue · <?php echo htmlspecialchars($page); ?> page</p>
    </footer>

    <!-- No JavaScript needed for page switching in PHP version -->
    <!-- Floating identifier (kept for consistency) -->
    <div style="position:fixed; bottom:10px; right:10px; background: #0b2b5c; color:white; padding:0.3rem 1.2rem; border-radius:60px; font-size:0.8rem; z-index:99;">
        ⚡ <?php echo htmlspecialchars($page); ?> page · white/blue/black
    </div>
</body>
</html>