<?php
// index.php - Smart Library with enhanced Returns page (PHP version)
// All pages: home, login, register, search, availability, features, services, duedate, returns, feedback, about

// Determine which page to display (default: home)
$valid_pages = ['home', 'login', 'register', 'search', 'availability', 'features', 'services', 'duedate', 'returns', 'feedback', 'about'];
$page = isset($_GET['page']) && in_array($_GET['page'], $valid_pages) ? $_GET['page'] : 'home';

// Page titles for browser tab
$page_titles = [
    'home' => 'Smart Library · Home',
    'login' => 'Smart Library · Login',
    'register' => 'Smart Library · Register',
    'search' => 'Smart Library · Search',
    'availability' => 'Smart Library · Availability',
    'features' => 'Smart Library · Features',
    'services' => 'Smart Library · Services',
    'duedate' => 'Smart Library · Due/Return',
    'returns' => 'Smart Library · Returns Dashboard',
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
        h1, h2, h3, h4 {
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

        /* ========== RETURNS PAGE SPECIAL ========== */
        .returns-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }

        .returns-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin: 2rem 0;
            justify-content: center;
        }

        .return-stat-card {
            background: #f0f7ff;
            border-radius: 36px;
            padding: 1.8rem 2.2rem;
            text-align: center;
            border: 1px solid #bad2f5;
            flex: 1 1 160px;
        }

        .return-stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            color: #0b2b5c;
        }

        .return-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 1.8rem 0;
        }

        .return-tab {
            background: #ecf3ff;
            color: #103a6b;
            padding: 0.7rem 1.8rem;
            border-radius: 60px;
            font-weight: 600;
            border: 1px solid #b9d2f5;
            cursor: default;
        }

        .return-tab.active-tab {
            background: #103a6b;
            color: white;
            border-color: #103a6b;
        }

        .return-item {
            background: #f6fbff;
            border-radius: 40px;
            padding: 1.4rem 2rem;
            margin-bottom: 1rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #d0e2fd;
        }

        .return-info h4 {
            color: #0b2b5c;
            font-size: 1.2rem;
        }

        .return-meta {
            display: flex;
            gap: 1.5rem;
            color: #1e4a8b;
            font-size: 0.95rem;
        }

        .return-status {
            border-radius: 30px;
            padding: 0.4rem 1.4rem;
            font-weight: 600;
        }

        .status-ok {
            background: #d4f0d4;
            color: #0b5e0b;
        }

        .status-warning {
            background: #fff3c9;
            color: #8f6300;
        }

        .return-dropoff {
            background: #e3efff;
            border-radius: 40px;
            padding: 1.5rem 2rem;
            margin: 2rem 0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }

        .qr-placeholder {
            background: white;
            border-radius: 20px;
            padding: 0.8rem 1.8rem;
            border: 2px dashed #103a6b;
            color: #103a6b;
            font-weight: 600;
        }

        /* shared components */
        .modern-search-bar {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 80px;
            border: 2px solid #bdd6f5;
            padding: 0.3rem 0.3rem 0.3rem 2rem;
            margin: 1.5rem 0 2rem;
        }
        .modern-search-bar input { border: none; background: transparent; padding: 1.2rem 1rem; width: 100%; }
        .modern-search-bar button { padding: 0.9rem 2.5rem; background: #103a6b; border-radius: 60px; margin: 0.3rem; }
        .filter-pills { display: flex; flex-wrap: wrap; gap: 0.8rem; margin: 1.5rem 0; }
        .pill { background: #ecf3ff; color: #0f3d75; padding: 0.6rem 1.5rem; border-radius: 40px; border: 1px solid #b9d2f5; }
        .feature-grid-home { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem; margin: 2rem 0; }
        .feature-item-home { background: #f2f9ff; border-radius: 32px; padding: 1.8rem 1.4rem; border: 1px solid #c1d6f0; }
        .footer-note { text-align: center; color: #2f4858; padding: 2.5rem 0 1.5rem; border-top: 1px solid #bdd0e8; }
        .availability-stats { display: flex; flex-wrap: wrap; gap: 1.5rem; margin: 2rem 0; }
        .stat-circle { background: #ecf5ff; border-radius: 50%; width: 120px; height: 120px; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 3px solid #2b6ef0; color: #103a6b; }
        .status-badge { border-radius: 30px; padding: 0.4rem 1.4rem; }
        .feedback-tip { background: #e3efff; border-radius: 40px; padding: 1.2rem 2rem; margin-top: 2rem; }
        .team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 2rem; margin: 2.5rem 0; }
        .team-card { background: #f6fbff; border-radius: 36px; padding: 2rem 1.5rem; text-align: center; border: 1px solid #c1d6f5; }
        .branch-info { display: flex; flex-wrap: wrap; gap: 2rem; margin: 2rem 0; }
        .branch-card { background: #ecf5ff; border-radius: 32px; padding: 1.5rem 2rem; flex: 1 1 200px; border: 1px solid #bad2f5; }

        /* Active nav link in PHP */
        .nav-link-active {
            background-color: #1e3f6b;
            color: white !important;
        }
        .nav-link-active i {
            color: #c6dbff !important;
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
                <li><a href="?page=availability" class="nav-link <?php echo $page == 'availability' ? 'nav-link-active' : ''; ?>"><i class="fas fa-chart-line"></i> Availability</a></li>
                <li><a href="?page=features" class="nav-link <?php echo $page == 'features' ? 'nav-link-active' : ''; ?>"><i class="fas fa-star"></i> Features</a></li>
                <li><a href="?page=services" class="nav-link <?php echo $page == 'services' ? 'nav-link-active' : ''; ?>"><i class="fas fa-book-open"></i> Services</a></li>
                <li><a href="?page=duedate" class="nav-link <?php echo $page == 'duedate' ? 'nav-link-active' : ''; ?>"><i class="fas fa-calendar-alt"></i> Due/Return</a></li>
                <li><a href="?page=returns" class="nav-link <?php echo $page == 'returns' ? 'nav-link-active' : ''; ?>"><i class="fas fa-rotate-left"></i> Returns</a></li>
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
            <div style="display:flex; gap:1rem; align-items:center;">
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
            <div class="result-item" style="background:#f6fbff; border-radius:40px; padding:1.4rem 2rem; margin-bottom:1rem; display:flex; justify-content:space-between;">
                <div><h4>Architects of Intelligence</h4><p>Martin Ford</p></div>
                <div class="status-badge" style="background:#d4f0d4; color:#0b5e0b; padding:0.4rem 1.4rem; border-radius:30px;">available</div>
            </div>
        </section>

        <?php elseif ($page == 'availability'): ?>
        <!-- AVAILABILITY PAGE -->
        <section id="availability" class="page">
            <h2><i class="fas fa-chart-line"></i> real‑time availability</h2>
            <div class="white-card">
                <div class="availability-stats">
                    <div class="stat-circle"><span class="stat-number">8,742</span><span>books</span></div>
                    <div class="stat-circle"><span class="stat-number">1,231</span><span>e‑resources</span></div>
                </div>
                <div style="background:#f6fbff; border-radius:40px; padding:1rem;">
                    <div style="display:flex; justify-content:space-between; padding:0.8rem;"><span><strong>AI: A Modern Approach</strong></span> <span class="status-badge" style="background:#d4f0d4;">6 available</span></div>
                </div>
            </div>
        </section>

        <?php elseif ($page == 'features'): ?>
        <!-- FEATURES PAGE -->
        <section id="features" class="page">
            <h2><i class="fas fa-star"></i> core features</h2>
            <div class="white-card">
                <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:2rem;">
                    <div><i class="fas fa-brain" style="color:#1e4a8b; font-size:2rem;"></i><h3>AI recommendations</h3></div>
                    <div><i class="fas fa-robot" style="color:#1e4a8b; font-size:2rem;"></i><h3>24/7 librarian</h3></div>
                </div>
            </div>
        </section>

        <?php elseif ($page == 'services'): ?>
        <!-- SERVICES PAGE -->
        <section id="services" class="page">
            <h2><i class="fas fa-concierge-bell"></i> services</h2>
            <div class="white-card">
                <p>55+ languages · real‑time availability · assistive tech</p>
            </div>
        </section>

        <?php elseif ($page == 'duedate'): ?>
        <!-- DUE DATE & RETURN PAGE (original) -->
        <section id="duedate" class="page">
            <h2><i class="fas fa-calendar-alt"></i> due / return</h2>
            <div class="white-card">
                <div>AI ethics – due 2025-05-12</div>
                <div>Deep learning – due 2025-05-18</div>
            </div>
        </section>

        <?php elseif ($page == 'returns'): ?>
        <!-- RETURNS PAGE — INNOVATIVE, WHITE/BLUE/BLACK -->
        <section id="returns" class="page">
            <div class="returns-header">
                <h2><i class="fas fa-rotate-left" style="margin-right:10px;"></i> returns dashboard</h2>
                <span class="badge"><i class="fas fa-qrcode"></i> scan & go</span>
            </div>

            <!-- returns stats -->
            <div class="returns-stats">
                <div class="return-stat-card">
                    <div class="return-stat-number">3</div>
                    <div>items to return</div>
                </div>
                <div class="return-stat-card">
                    <div class="return-stat-number">2</div>
                    <div>days until due</div>
                </div>
                <div class="return-stat-card">
                    <div class="return-stat-number">0</div>
                    <div>overdue</div>
                </div>
                <div class="return-stat-card">
                    <div class="return-stat-number">5</div>
                    <div>return lockers</div>
                </div>
            </div>

            <!-- tabs for different views -->
            <div class="return-tabs">
                <span class="return-tab active-tab"><i class="fas fa-list"></i> my items</span>
                <span class="return-tab"><i class="fas fa-history"></i> past returns</span>
                <span class="return-tab"><i class="fas fa-map-pin"></i> drop-off points</span>
            </div>

            <!-- main white card for returns list -->
            <div class="white-card" style="padding: 1.8rem;">
                <h3 style="margin-top:0; margin-bottom:1.2rem;"><i class="fas fa-book"></i> items ready to return</h3>
                
                <!-- return item 1 -->
                <div class="return-item">
                    <div class="return-info">
                        <h4>Architects of Intelligence</h4>
                        <div class="return-meta">
                            <span><i class="fas fa-calendar"></i> due 2025-05-12</span>
                            <span><i class="fas fa-barcode"></i> ID: SM-8742</span>
                        </div>
                    </div>
                    <div>
                        <span class="return-status status-ok"><i class="fas fa-check-circle"></i> return eligible</span>
                    </div>
                </div>

                <!-- return item 2 -->
                <div class="return-item">
                    <div class="return-info">
                        <h4>Deep Learning with Python</h4>
                        <div class="return-meta">
                            <span><i class="fas fa-calendar"></i> due 2025-05-18</span>
                            <span><i class="fas fa-barcode"></i> ID: SM-9210</span>
                        </div>
                    </div>
                    <div>
                        <span class="return-status status-ok"><i class="fas fa-check-circle"></i> return eligible</span>
                    </div>
                </div>

                <!-- return item 3 (warning) -->
                <div class="return-item">
                    <div class="return-info">
                        <h4>The Age of Surveillance</h4>
                        <div class="return-meta">
                            <span><i class="fas fa-calendar"></i> due 2025-05-05</span>
                            <span><i class="fas fa-exclamation-triangle" style="color:#b95b0d;"></i> due tomorrow</span>
                        </div>
                    </div>
                    <div>
                        <span class="return-status status-warning"><i class="fas fa-clock"></i> return soon</span>
                    </div>
                </div>

                <!-- quick return action -->
                <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 2rem;">
                    <button style="flex: 1;"><i class="fas fa-qrcode"></i> scan to return all</button>
                    <button style="flex: 1; background: white; color: #103a6b; border: 2px solid #103a6b;"><i class="fas fa-location-dot"></i> find return box</button>
                </div>
            </div>

            <!-- drop-off options / smart lockers -->
            <div class="return-dropoff">
                <div>
                    <i class="fas fa-robot" style="font-size: 2rem; color:#103a6b;"></i>
                    <strong style="font-size: 1.2rem; margin-left: 10px;">smart return lockers</strong>
                    <p style="margin-top: 0.3rem;">available 24/7 at all branches</p>
                </div>
                <div class="qr-placeholder">
                    <i class="fas fa-qrcode"></i> scan for locker access
                </div>
            </div>

            <!-- additional info: mail return -->
            <div style="background:#e3efff; border-radius:40px; padding:1.2rem 2rem; display:flex; flex-wrap:wrap; gap:1rem; align-items:center;">
                <i class="fas fa-envelope" style="color:#103a6b; font-size:1.5rem;"></i>
                <span>free mail returns · prepaid label inside any book</span>
                <span class="badge"><i class="fas fa-clock"></i> 2‑3 days</span>
            </div>
        </section>

        <?php elseif ($page == 'feedback'): ?>
        <!-- FEEDBACK PAGE -->
        <section id="feedback" class="page">
            <h2><i class="fas fa-comment"></i> your voice matters</h2>
            <div class="white-card">
                <div class="feedback-tip" style="margin-top:0;">⭐ 4.8 average rating</div>
                <textarea name="message" rows="3" placeholder="share your experience..."></textarea>
                <button style="margin-top:1rem;">submit feedback</button>
            </div>
        </section>

        <?php elseif ($page == 'about'): ?>
        <!-- ABOUT US PAGE -->
        <section id="about" class="page">
            <h2><i class="fas fa-users"></i> about smart library</h2>
            <div class="white-card">
                <div style="display:flex; flex-wrap:wrap; gap:2rem;">
                    <div><h3>our mission</h3><p>Knowledge for all through AI.</p></div>
                    <div class="team-grid" style="margin-top:0;">
                        <div class="team-card"><i class="fas fa-user-circle"></i> <h4>Dr. Maya Chen</h4></div>
                    </div>
                </div>
                <div class="branch-info">
                    <div class="branch-card"><i class="fas fa-city"></i> central branch</div>
                </div>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <footer class="container footer-note">
        <p><i class="fas fa-robot" style="color: #1e4a8b;"></i> smart library · unified white/black/blue · <?php echo htmlspecialchars($page); ?> page</p>
    </footer>

    <!-- No JavaScript needed for page switching in PHP version -->
    <!-- floating identifier -->
    <div style="position:fixed; bottom:10px; right:10px; background: #0b2b5c; color:white; padding:0.3rem 1.2rem; border-radius:60px; font-size:0.8rem; z-index:99;">
        ↩️ <?php echo $page == 'returns' ? 'returns page · white/blue/black' : htmlspecialchars($page) . ' page'; ?>
    </div>
</body>
</html>