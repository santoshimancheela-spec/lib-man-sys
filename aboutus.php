<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Library · complete + about us page</title>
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

        /* pages container */
        .pages {
            margin-top: 2.5rem;
            margin-bottom: 4rem;
        }

        .page {
            display: none;
            animation: fade 0.25s ease;
        }

        .page.active-page {
            display: block;
        }

        @keyframes fade {
            0% { opacity: 0.3; }
            100% { opacity: 1; }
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

        /* ========== ABOUT US PAGE SPECIAL ========== */
        .about-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .mission-tag {
            background: #dbeafe;
            color: #103a6b;
            border-radius: 60px;
            padding: 0.5rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            border: 1px solid #7aa5f0;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 2rem;
            margin: 2.5rem 0;
        }

        .team-card {
            background: #f6fbff;
            border-radius: 36px;
            padding: 2rem 1.5rem;
            text-align: center;
            border: 1px solid #c1d6f5;
            transition: 0.2s;
        }

        .team-card:hover {
            transform: translateY(-5px);
            border-color: #2b6ef0;
        }

        .team-avatar {
            font-size: 4rem;
            color: #1e4a8b;
            margin-bottom: 0.8rem;
        }

        .team-name {
            font-size: 1.5rem;
            color: #0b2b5c;
            margin-bottom: 0.2rem;
        }

        .team-role {
            color: #2b5ca3;
            font-weight: 500;
            margin-bottom: 1rem;
            background: #e1efff;
            display: inline-block;
            padding: 0.2rem 1.4rem;
            border-radius: 40px;
        }

        .team-bio {
            color: #1f4172;
            font-size: 0.95rem;
        }

        .branch-info {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin: 2rem 0;
        }

        .branch-card {
            background: #ecf5ff;
            border-radius: 32px;
            padding: 1.5rem 2rem;
            flex: 1 1 200px;
            border: 1px solid #bad2f5;
        }

        .branch-card i {
            color: #1e4a8b;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .stats-about {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: space-around;
            background: #e3efff;
            border-radius: 60px;
            padding: 2rem;
            margin: 2.5rem 0;
        }

        .stat-item {
            text-align: center;
        }

        .stat-item .number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #0b2b5c;
        }

        .timeline-item {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            align-items: center;
        }

        .timeline-year {
            background: #1e4a8b;
            color: white;
            padding: 0.4rem 1.4rem;
            border-radius: 60px;
            font-weight: 700;
            min-width: 100px;
            text-align: center;
        }

        /* shared components (from other pages) */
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
    </style>
</head>
<body>
    <?php
    // Define valid pages array for PHP validation
    $valid_pages = ['home', 'login', 'register', 'search', 'availability', 'features', 'services', 'duedate', 'feedback', 'about'];
    
    // Get the requested page from URL parameter, default to 'home'
    $current_page = isset($_GET['page']) && in_array($_GET['page'], $valid_pages) ? $_GET['page'] : 'home';
    ?>
    
    <!-- navigation (multipage) including ABOUT US -->
    <nav class="navbar">
        <div class="container">
            <ul class="nav-links">
                <?php
                $nav_items = [
                    'home' => ['Home', 'fa-home'],
                    'login' => ['Login', 'fa-sign-in-alt'],
                    'register' => ['Register', 'fa-user-plus'],
                    'search' => ['Search', 'fa-search'],
                    'availability' => ['Availability', 'fa-chart-line'],
                    'features' => ['Features', 'fa-star'],
                    'services' => ['Services', 'fa-book-open'],
                    'duedate' => ['Due/Return', 'fa-calendar-alt'],
                    'feedback' => ['Feedback', 'fa-comment'],
                    'about' => ['About', 'fa-info-circle']
                ];
                
                foreach ($nav_items as $page => $item) {
                    $active_class = ($current_page === $page) ? 'active' : '';
                    echo '<li><a href="?page=' . $page . '" class="nav-link ' . $active_class . '" data-page="' . $page . '"><i class="fas ' . $item[1] . '"></i> ' . $item[0] . '</a></li>';
                }
                ?>
            </ul>
        </div>
    </nav>

    <main class="container pages">
        <!-- ********** HOME ********** -->
        <section id="home" class="page <?php echo ($current_page == 'home') ? 'active-page' : ''; ?>">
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

        <!-- ********** LOGIN ********** -->
        <section id="login" class="page <?php echo ($current_page == 'login') ? 'active-page' : ''; ?>">
            <h2><i class="fas fa-sign-in-alt"></i> login</h2>
            <div class="white-card" style="max-width:500px; margin:0 auto;">
                <form method="POST" action="">
                    <div class="form-group"><label>Library ID</label><input type="text" name="library_id" required></div>
                    <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                    <button type="submit" style="width:100%;">login</button>
                </form>
                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['library_id']) && isset($_POST['password'])) {
                    echo '<div style="margin-top:1rem; padding:1rem; background:#e3efff; border-radius:40px; text-align:center;">Login processing (demo)</div>';
                }
                ?>
            </div>
        </section>

        <!-- ********** REGISTER ********** -->
        <section id="register" class="page <?php echo ($current_page == 'register') ? 'active-page' : ''; ?>">
            <h2><i class="fas fa-user-plus"></i> register</h2>
            <div class="white-card" style="max-width:700px; margin:0 auto;">
                <form method="POST" action="">
                    <div class="form-group"><label>full name</label><input type="text" name="fullname" required></div>
                    <div class="form-group"><label>email</label><input type="email" name="email" required></div>
                    <div class="form-group"><label>languages</label><input type="text" name="languages"></div>
                    <button type="submit">register</button>
                </form>
                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['fullname']) && isset($_POST['email'])) {
                    echo '<div style="margin-top:1rem; padding:1rem; background:#e3efff; border-radius:40px; text-align:center;">Registration successful (demo)</div>';
                }
                ?>
            </div>
        </section>

        <!-- ********** SEARCH ********** -->
        <section id="search" class="page <?php echo ($current_page == 'search') ? 'active-page' : ''; ?>">
            <div style="display:flex; gap:1rem; align-items:center;">
                <h2><i class="fas fa-search"></i> smart catalog</h2>
                <span class="badge"><i class="fas fa-robot"></i> AI‑powered</span>
            </div>
            <form method="GET" action="">
                <div class="modern-search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search by title, author, topic, ISBN...">
                    <button type="submit"><i class="fas fa-arrow-right"></i> discover</button>
                </div>
            </form>
            <div class="filter-pills">
                <span class="pill"><i class="fas fa-book"></i> all</span>
                <span class="pill"><i class="fas fa-microchip"></i> AI & data</span>
                <span class="pill"><i class="fas fa-language"></i> languages</span>
            </div>
            <div class="result-item" style="background:#f6fbff; border-radius:40px; padding:1.4rem 2rem; margin-bottom:1rem; display:flex; justify-content:space-between;">
                <div><h4>Architects of Intelligence</h4><p>Martin Ford</p></div>
                <div class="status-badge" style="background:#d4f0d4; color:#0b5e0b; padding:0.4rem 1.4rem; border-radius:30px;">available</div>
            </div>
            <?php
            if (isset($_GET['search']) && !empty($_GET['search'])) {
                echo '<div style="margin-top:1rem; padding:1rem; background:#e3efff; border-radius:40px;">Search results for: ' . htmlspecialchars($_GET['search']) . ' (demo)</div>';
            }
            ?>
        </section>

        <!-- ********** AVAILABILITY ********** -->
        <section id="availability" class="page <?php echo ($current_page == 'availability') ? 'active-page' : ''; ?>">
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

        <!-- ********** FEATURES ********** -->
        <section id="features" class="page <?php echo ($current_page == 'features') ? 'active-page' : ''; ?>">
            <h2><i class="fas fa-star"></i> core features</h2>
            <div class="white-card">
                <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:2rem;">
                    <div><i class="fas fa-brain" style="color:#1e4a8b; font-size:2rem;"></i><h3>AI recommendations</h3></div>
                    <div><i class="fas fa-robot" style="color:#1e4a8b; font-size:2rem;"></i><h3>24/7 librarian</h3></div>
                </div>
            </div>
        </section>

        <!-- ********** SERVICES ********** -->
        <section id="services" class="page <?php echo ($current_page == 'services') ? 'active-page' : ''; ?>">
            <h2><i class="fas fa-concierge-bell"></i> services</h2>
            <div class="white-card">
                <p>55+ languages · real‑time availability · assistive tech</p>
            </div>
        </section>

        <!-- ********** DUE DATE & RETURN ********** -->
        <section id="duedate" class="page <?php echo ($current_page == 'duedate') ? 'active-page' : ''; ?>">
            <h2><i class="fas fa-calendar-alt"></i> due / return</h2>
            <div class="white-card">
                <div>AI ethics – due 2025-05-12</div>
                <div>Deep learning – due 2025-05-18</div>
            </div>
        </section>

        <!-- ********** FEEDBACK ********** -->
        <section id="feedback" class="page <?php echo ($current_page == 'feedback') ? 'active-page' : ''; ?>">
            <h2><i class="fas fa-comment"></i> your voice matters</h2>
            <div class="white-card">
                <div class="feedback-tip" style="margin-top:0;">⭐ 4.8 average rating</div>
                <form method="POST" action="">
                    <textarea rows="3" name="feedback" placeholder="share your experience..."></textarea>
                    <button type="submit" style="margin-top:1rem;">submit feedback</button>
                </form>
                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['feedback'])) {
                    echo '<div style="margin-top:1rem; padding:1rem; background:#e3efff; border-radius:40px;">Thank you for your feedback! (demo)</div>';
                }
                ?>
            </div>
        </section>

        <!-- ********** ABOUT US PAGE — INNOVATIVE, WHITE/BLUE/BLACK ********** -->
        <section id="about" class="page <?php echo ($current_page == 'about') ? 'active-page' : ''; ?>">
            <div class="about-header">
                <h2><i class="fas fa-users" style="margin-right:10px;"></i> about smart library</h2>
                <span class="mission-tag"><i class="fas fa-bullseye"></i> knowledge for all</span>
            </div>

            <!-- main about card (white background) -->
            <div class="white-card">
                <!-- our story / mission -->
                <div style="display: flex; flex-wrap: wrap; gap: 2rem; margin-bottom: 2rem;">
                    <div style="flex: 2; min-width: 280px;">
                        <h3 style="color:#103a6b;">our mission</h3>
                        <p style="font-size: 1.2rem; color:#1f4172;">To make knowledge accessible, engaging, and intelligent through AI-driven services while preserving the warmth of a community library.</p>
                        <div style="margin-top: 1.5rem;">
                            <span class="badge"><i class="fas fa-check-circle"></i> 50k+ members</span>
                            <span class="badge"><i class="fas fa-globe"></i> 55 languages</span>
                        </div>
                    </div>
                    <div style="flex: 1; background: #ecf5ff; border-radius: 40px; padding: 1.5rem; text-align: center;">
                        <i class="fas fa-building" style="font-size: 3rem; color:#1e4a8b;"></i>
                        <h4 style="margin: 0.5rem 0;">est. 2022</h4>
                        <p>4 branches · 245 staff</p>
                    </div>
                </div>

                <!-- team section (meet the innovators) -->
                <h3 style="margin-top: 2rem;"><i class="fas fa-user-tie"></i> core team</h3>
                <div class="team-grid">
                    <?php
                    $team_members = [
                        ['Dr. Maya Chen', 'founder & AI director', 'Former ML researcher, passionate about equitable access.'],
                        ['James Okafor', 'head of innovation', 'Leads VR study and smart shelf projects.'],
                        ['Elena Voss', 'community & languages', 'Multilingual access and inclusive design.'],
                        ['Dr. Raj Patel', 'data science lead', 'AI recommendations & predictive due dates.']
                    ];
                    
                    foreach ($team_members as $member) {
                        echo '<div class="team-card">';
                        echo '<div class="team-avatar"><i class="fas fa-user-circle"></i></div>';
                        echo '<div class="team-name">' . $member[0] . '</div>';
                        echo '<div class="team-role">' . $member[1] . '</div>';
                        echo '<div class="team-bio">' . $member[2] . '</div>';
                        echo '</div>';
                    }
                    ?>
                </div>

                <!-- branch locations -->
                <h3><i class="fas fa-map-pin"></i> our branches</h3>
                <div class="branch-info">
                    <?php
                    $branches = [
                        ['central', 'fa-city', '245 knowledge ave<br>open 8am–10pm'],
                        ['innovation hub', 'fa-flask', '12 robot street<br>24/7 smart lockers'],
                        ['eastside', 'fa-leaf', '78 green lane<br>family & VR zone'],
                        ['tech square', 'fa-microchip', '99 data drive<br>AI lab & e‑resources']
                    ];
                    
                    foreach ($branches as $branch) {
                        echo '<div class="branch-card">';
                        echo '<i class="fas ' . $branch[1] . '"></i>';
                        echo '<h4>' . $branch[0] . '</h4>';
                        echo '<p>' . $branch[2] . '</p>';
                        echo '</div>';
                    }
                    ?>
                </div>

                <!-- stats and timeline -->
                <div class="stats-about">
                    <div class="stat-item"><span class="number">52k</span><br>members</div>
                    <div class="stat-item"><span class="number">18k</span><br>digital items</div>
                    <div class="stat-item"><span class="number">4</span><br>branches</div>
                    <div class="stat-item"><span class="number">55</span><br>languages</div>
                </div>

                <!-- brief history timeline -->
                <h3><i class="fas fa-timeline"></i> journey</h3>
                <div style="margin: 1.5rem 0;">
                    <?php
                    $timeline = [
                        '2022' => 'founded as pilot with AI shelf',
                        '2023' => 'opened 3 more branches · 10k members',
                        '2024' => 'launched VR study & 55 languages',
                        '2025' => 'predictive AI due dates · 50k+ members'
                    ];
                    
                    foreach ($timeline as $year => $event) {
                        echo '<div class="timeline-item"><span class="timeline-year">' . $year . '</span> <span>' . $event . '</span></div>';
                    }
                    ?>
                </div>

                <!-- contact / social -->
                <div style="background:#e3efff; border-radius:40px; padding:1.5rem; margin-top:2rem; display:flex; flex-wrap:wrap; gap:2rem; align-items:center;">
                    <span><i class="fas fa-envelope" style="color:#103a6b;"></i> hello@smartlibrary.io</span>
                    <span><i class="fas fa-phone" style="color:#103a6b;"></i> +1 (800) 555-0123</span>
                    <span><i class="fab fa-twitter" style="color:#103a6b;"></i> @smart_library</span>
                </div>
            </div>
        </section>
    </main>

    <footer class="container footer-note">
        <p><i class="fas fa-robot" style="color: #1e4a8b;"></i> smart library · unified white/black/blue · about us page complete</p>
    </footer>

    <!-- floating identifier -->
    <div style="position:fixed; bottom:10px; right:10px; background: #0b2b5c; color:white; padding:0.3rem 1.2rem; border-radius:60px; font-size:0.8rem; z-index:99;">
        ℹ️ about us page · white/blue/black
    </div>
</body>
</html>