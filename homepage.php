<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Library · white/black/blue theme</title>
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
            background-color: #f0f4fa; /* soft light background for entire site */
            color: #111;
            line-height: 1.5;
        }

        /* ========== GLOBAL COLOR PALETTE ========== */
        :root {
            --pure-white: #ffffff;
            --soft-gray-bg: #f8fcff;
            --black: #000000;
            --dark-blue: #0b2b5c;       /* deep blue for headings */
            --accent-blue: #1e4a8b;      
            --bright-blue: #2b6ef0;
            --light-blue-mist: #d9e9ff;
            --border-light: #cdddec;
        }

        /* navigation — still dark for contrast, but refined */
        .navbar {
            background-color: #0a1929;   /* dark navy-blue, almost black */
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
        h1, h2, h3 {
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--dark-blue);        /* deep blue headings */
        }

        h1 {
            font-size: 3rem;
            margin-bottom: 0.25rem;
            color: #0b2b5c;                 /* dark blue */
        }

        h2 {
            font-size: 2.2rem;
            border-left: 8px solid var(--bright-blue);
            padding-left: 1.3rem;
            margin: 2rem 0 1.5rem 0;
            color: #103a6b;
        }

        p, li, .text-content {
            color: #1f2a3f;                  /* deep black-blue */
        }

        /* ========== HOME PAGE SPECIFIC (white background, black/blue) ========== */
        .home-white-card {
            background-color: var(--pure-white);
            border-radius: 48px;
            padding: 2.5rem 2.8rem;
            box-shadow: 0 25px 45px -18px rgba(0, 40, 80, 0.25);
            border: 1px solid var(--border-light);
            margin-bottom: 2rem;
        }

        .home-showcase {
            display: flex;
            flex-wrap: wrap;
            gap: 1.8rem;
            justify-content: center;
            margin: 2.8rem 0 1.8rem;
        }

        .home-img-card {
            background: #f1f9ff;             /* very light blue */
            border-radius: 36px;
            padding: 1.8rem 1.5rem;
            width: 240px;
            text-align: center;
            border: 1px solid #c1d9f0;
            box-shadow: 0 12px 20px -16px #022b4e;
            transition: transform 0.2s;
        }

        .home-img-card i {
            font-size: 3.8rem;
            color: var(--bright-blue);
            filter: drop-shadow(0 4px 6px #a0c4ff);
        }

        .home-img-card span {
            display: block;
            margin-top: 1rem;
            font-weight: 600;
            color: #0f3b70;
            background: #e5f0ff;
            padding: 0.5rem 1rem;
            border-radius: 60px;
            font-size: 1rem;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            margin: 2.5rem 0;
        }

        .feature-item {
            background: #f2f9ff;
            border-radius: 32px;
            padding: 1.8rem 1.4rem;
            border: 1px solid #c1d6f0;
            color: #001d3d;
            font-weight: 500;
            box-shadow: 0 6px 14px #d3e3fd;
        }

        .feature-item i {
            color: var(--bright-blue);
            font-size: 2rem;
            margin-bottom: 0.6rem;
        }

        .stat-badge {
            background: #e3efff;
            color: #103a6b;
            padding: 0.4rem 1.8rem;
            border-radius: 60px;
            display: inline-block;
            font-weight: 600;
            border: 1px solid #abc0df;
        }

        /* other pages – we keep consistent white/card style but with personality */
        .glass-panel {
            background: white;
            border-radius: 40px;
            padding: 2rem;
            border: 1px solid #d2e0f0;
            box-shadow: 0 20px 35px -12px rgba(0, 35, 70, 0.12);
        }

        .register-white-card {
            background: white;
            border-radius: 48px;
            padding: 2.5rem;
            box-shadow: 0 25px 40px -18px #02213b;
            border: 1px solid #c5d9f2;
            max-width: 700px;
            margin: 1rem auto;
        }

        .register-white-card h2 {
            color: #103a6b;
            border-left-color: #2b6ef0;
        }

        label {
            color: #0b2b5c;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 1rem 1.4rem;
            background: #f6fcff;
            border: 1.5px solid #b8ceec;
            border-radius: 60px;
            font-size: 1rem;
            color: #001a33;
        }

        input:focus {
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

        /* search bar */
        .search-bar {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 60px;
            border: 1.5px solid #b3cfee;
            padding: 0.3rem 0.3rem 0.3rem 1.8rem;
            margin: 2rem 0;
            box-shadow: 0 4px 12px #dae6f8;
        }

        .search-bar i {
            color: #2b6ef0;
            font-size: 1.3rem;
        }

        .search-bar input {
            border: none;
            background: transparent;
            padding: 0.9rem 0.8rem;
            width: 100%;
            color: black;
        }

        .search-bar button {
            padding: 0.7rem 2rem;
            background: #103a6b;
        }

        .due-row {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            background: white;
            border-radius: 40px;
            padding: 1.8rem 2.2rem;
            border: 1px solid #c5d6f0;
            color: #001e42;
            margin-top: 1rem;
        }

        .badge {
            background: #e1efff;
            color: #0b2b5c;
            padding: 0.2rem 1.5rem;
            border-radius: 40px;
            border: 1px solid #98b9e9;
        }

        footer {
            text-align: center;
            color: #2f4858;
            padding: 2.5rem 0 1.5rem;
            border-top: 1px solid #bdd0e8;
        }
    </style>
</head>
<body>
    <!-- navigation (multipage) -->
    <nav class="navbar">
        <div class="container">
            <ul class="nav-links">
                <li><a href="#" class="nav-link active" data-page="home"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="#" class="nav-link" data-page="login"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <li><a href="#" class="nav-link" data-page="register"><i class="fas fa-user-plus"></i> Register</a></li>
                <li><a href="#" class="nav-link" data-page="search"><i class="fas fa-search"></i> Search</a></li>
                <li><a href="#" class="nav-link" data-page="services"><i class="fas fa-book-open"></i> Services</a></li>
                <li><a href="#" class="nav-link" data-page="duedate"><i class="fas fa-calendar-alt"></i> Due/Return</a></li>
                <li><a href="#" class="nav-link" data-page="feedback"><i class="fas fa-comment"></i> Feedback</a></li>
                <li><a href="#" class="nav-link" data-page="about"><i class="fas fa-info-circle"></i> About</a></li>
            </ul>
        </div>
    </nav>

    <main class="container pages">
        <!-- ********** HOME page – white background, black & blue, innovative ********** -->
        <section id="home" class="page active-page">
            <div class="home-white-card">
                <h1><i class="fas fa-robot" style="color: #1e4a8b; margin-right: 12px;"></i> smart library</h1>
                <p style="font-size: 1.3rem; color: #1f4172; margin-bottom: 1rem;">where knowledge meets intelligence · white · black · blue</p>
                
                <!-- realistic image cards (icon based, fresh) -->
                <div class="home-showcase">
                    <div class="home-img-card">
                        <i class="fas fa-book-open"></i>
                        <span>AI recommendations</span>
                    </div>
                    <div class="home-img-card">
                        <i class="fas fa-people-group"></i>
                        <span>quiet pods</span>
                    </div>
                    <div class="home-img-card">
                        <i class="fas fa-microchip"></i>
                        <span>smart shelf</span>
                    </div>
                    <div class="home-img-card">
                        <i class="fas fa-globe"></i>
                        <span>50+ languages</span>
                    </div>
                </div>

                <!-- innovative stats / features grid (black/blue) -->
                <div class="feature-grid">
                    <div class="feature-item"><i class="fas fa-clock"></i> 24/7 self-service lockers</div>
                    <div class="feature-item"><i class="fas fa-wifi"></i> free 5G · AI study rooms</div>
                    <div class="feature-item"><i class="fas fa-head-side-vr"></i> VR reading experience</div>
                    <div class="feature-item"><i class="fas fa-qrcode"></i> instant digital checkout</div>
                </div>

                <!-- additional "realistic photo" representation (icon based but modern) -->
                <div style="display: flex; flex-wrap: wrap; gap: 1.2rem; justify-content: space-between; background: #ecf5ff; border-radius: 38px; padding: 1.8rem; margin: 1.8rem 0;">
                    <span><i class="fas fa-camera" style="color: #103a6b;"></i>  smart inventory cameras</span>
                    <span><i class="fas fa-robot" style="color: #103a6b;"></i>  chatbot librarian 24/7</span>
                    <span><i class="fas fa-barcode" style="color: #103a6b;"></i>  self-checkout kiosks</span>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                    <div class="stat-badge"><i class="far fa-smile"></i> 24k+ active members</div>
                    <div class="stat-badge"><i class="fas fa-book"></i> 15k digital items</div>
                    <div class="stat-badge"><i class="fas fa-building"></i> 4 smart branches</div>
                </div>

                <!-- tiny footer note inside home -->
                <p style="margin-top: 2rem; color: #1f4870; font-style: italic;"><i class="fas fa-leaf"></i> sustainable · AI powered · inclusive</p>
            </div>
        </section>

        <!-- ********** LOGIN (consistent white card) ********** -->
        <section id="login" class="page">
            <h2><i class="fas fa-sign-in-alt" style="color:#103a6b;"></i> login</h2>
            <div class="glass-panel" style="max-width:500px; margin:0 auto;">
                <form>
                    <div class="form-group"><label>Library ID / email</label><input type="text"></div>
                    <div class="form-group"><label>Password</label><input type="password"></div>
                    <button class="btn" style="width:100%;"><i class="fas fa-arrow-right-to-bracket"></i> secure login</button>
                </form>
            </div>
        </section>

        <!-- ********** REGISTER (white card) ********** -->
        <section id="register" class="page">
            <div class="register-white-card">
                <h2><i class="fas fa-user-plus" style="color:#103a6b;"></i> create smart account</h2>
                <form>
                    <div class="form-group"><label>full name</label><input type="text" placeholder="Alex Rivera"></div>
                    <div class="form-group"><label>email</label><input type="email" placeholder="alex@smartlib.com"></div>
                    <div class="form-group"><label>languages</label><input type="text" placeholder="English, Spanish ..."></div>
                    <div class="form-group"><label>password</label><input type="password"></div>
                    <button type="submit"><i class="fas fa-arrow-right"></i> register</button>
                </form>
            </div>
        </section>

        <!-- ********** SEARCH (with icon) ********** -->
        <section id="search" class="page">
            <h2><i class="fas fa-search"></i> search catalog</h2>
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="title, author, isbn ...">
                <button><i class="fas fa-arrow-right"></i> search</button>
            </div>
            <div class="badge"><i class="fa-regular fa-bookmark"></i> trending: AI, space, linguistics</div>
        </section>

        <!-- ********** SERVICES ********** -->
        <section id="services" class="page">
            <h2><i class="fas fa-concierge-bell"></i> services</h2>
            <div class="feature-grid" style="grid-template-columns:repeat(3,1fr);">
                <div class="feature-item"><i class="fas fa-language"></i> 55+ languages</div>
                <div class="feature-item"><i class="fas fa-circle-check"></i> real‑time availability</div>
                <div class="feature-item"><i class="fas fa-ear-listen"></i> assistive tech</div>
            </div>
        </section>

        <!-- ********** DUE DATE & RETURN ********** -->
        <section id="duedate" class="page">
            <h2><i class="fas fa-calendar-alt"></i> due & return</h2>
            <div class="due-row">
                <div><i class="fas fa-book" style="color:#103a6b;"></i> <strong>The Age of AI</strong> <br> due: 2025-05-04</div>
                <div><i class="fas fa-book" style="color:#103a6b;"></i> <strong>Deep Learning</strong> <br> due: 2025-05-12</div>
                <div><i class="fas fa-rotate-left" style="color:#103a6b;"></i> return at any kiosk</div>
            </div>
        </section>

        <!-- ********** FEEDBACK ********** -->
        <section id="feedback" class="page">
            <h2><i class="fas fa-star"></i> feedback</h2>
            <div class="glass-panel"><textarea rows="4" placeholder="suggestions..."></textarea><button>send feedback</button></div>
        </section>

        <!-- ********** ABOUT US ********** -->
        <section id="about" class="page">
            <h2><i class="fas fa-users"></i> about us</h2>
            <div class="glass-panel" style="background:white;">
                <p style="font-size:1.2rem;">Smart library combines AI, inclusive design, and a physical/digital hub. 50k+ members. </p>
                <p style="margin-top:1rem;">📍 245 knowledge ave · contact@smartlib.io</p>
            </div>
        </section>
    </main>

    <footer class="container">
        <p><i class="fas fa-robot" style="color: #1e4a8b;"></i> smart library · white/black/blue theme · innovation for all</p>
    </footer>

    <!-- simple multipage navigation -->
    <script>
        (function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const pages = document.querySelectorAll('.page');

            function activatePage(pageId) {
                pages.forEach(p => p.classList.remove('active-page'));
                const target = document.getElementById(pageId);
                if (target) target.classList.add('active-page');

                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('data-page') === pageId) {
                        link.classList.add('active');
                    }
                });
                history.pushState({page: pageId}, '', `#${pageId}`);
            }

            navLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const pageId = link.getAttribute('data-page');
                    if (pageId) activatePage(pageId);
                });
            });

            const hash = window.location.hash.substring(1);
            if (hash && ['home','login','register','search','services','duedate','feedback','about'].includes(hash)) {
                activatePage(hash);
            } else {
                activatePage('home');
            }

            window.addEventListener('popstate', (e) => {
                if (e.state && e.state.page) activatePage(e.state.page);
                else {
                    const h = window.location.hash.substring(1);
                    if (h) activatePage(h); else activatePage('home');
                }
            });
        })();
    </script>
    <!-- note -->
    <div style="position:fixed; bottom:10px; right:10px; background: #0b2b5c; color:white; padding:0.3rem 1.2rem; border-radius:60px; font-size:0.8rem;">
        📘 Home & Register: white background · black/blue fonts
    </div>
</body>
</html>
<?php
require_once 'config.php';

// Get current page from URL parameter
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Allowed pages
$allowed_pages = ['home', 'login', 'register', 'search', 'services', 'duedate', 'feedback', 'about', 'dashboard'];

if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// Handle logout message
$logout_message = '';
if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
    $logout_message = "You have been successfully logged out.";
}

// Handle registration success
$reg_success = '';
if (isset($_GET['registration']) && $_GET['registration'] == 'success') {
    $reg_success = "Registration successful! Please login.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Library · white/black/blue theme</title>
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
            background-color: #f0f4fa;
            color: #111;
            line-height: 1.5;
        }

        :root {
            --pure-white: #ffffff;
            --soft-gray-bg: #f8fcff;
            --black: #000000;
            --dark-blue: #0b2b5c;
            --accent-blue: #1e4a8b;      
            --bright-blue: #2b6ef0;
            --light-blue-mist: #d9e9ff;
            --border-light: #cdddec;
        }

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

        .user-info {
            color: white;
            margin-left: 20px;
            padding: 0.5rem 1rem;
            background: #1e3f6b;
            border-radius: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info i {
            color: #7aa9ff;
        }

        .logout-btn {
            color: #ff6b6b !important;
        }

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

        p, li, .text-content {
            color: #1f2a3f;
        }

        .home-white-card {
            background-color: var(--pure-white);
            border-radius: 48px;
            padding: 2.5rem 2.8rem;
            box-shadow: 0 25px 45px -18px rgba(0, 40, 80, 0.25);
            border: 1px solid var(--border-light);
            margin-bottom: 2rem;
        }

        .home-showcase {
            display: flex;
            flex-wrap: wrap;
            gap: 1.8rem;
            justify-content: center;
            margin: 2.8rem 0 1.8rem;
        }

        .home-img-card {
            background: #f1f9ff;
            border-radius: 36px;
            padding: 1.8rem 1.5rem;
            width: 240px;
            text-align: center;
            border: 1px solid #c1d9f0;
            box-shadow: 0 12px 20px -16px #022b4e;
            transition: transform 0.2s;
        }

        .home-img-card i {
            font-size: 3.8rem;
            color: var(--bright-blue);
            filter: drop-shadow(0 4px 6px #a0c4ff);
        }

        .home-img-card span {
            display: block;
            margin-top: 1rem;
            font-weight: 600;
            color: #0f3b70;
            background: #e5f0ff;
            padding: 0.5rem 1rem;
            border-radius: 60px;
            font-size: 1rem;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            margin: 2.5rem 0;
        }

        .feature-item {
            background: #f2f9ff;
            border-radius: 32px;
            padding: 1.8rem 1.4rem;
            border: 1px solid #c1d6f0;
            color: #001d3d;
            font-weight: 500;
            box-shadow: 0 6px 14px #d3e3fd;
        }

        .feature-item i {
            color: var(--bright-blue);
            font-size: 2rem;
            margin-bottom: 0.6rem;
        }

        .stat-badge {
            background: #e3efff;
            color: #103a6b;
            padding: 0.4rem 1.8rem;
            border-radius: 60px;
            display: inline-block;
            font-weight: 600;
            border: 1px solid #abc0df;
        }

        .glass-panel {
            background: white;
            border-radius: 40px;
            padding: 2rem;
            border: 1px solid #d2e0f0;
            box-shadow: 0 20px 35px -12px rgba(0, 35, 70, 0.12);
        }

        .register-white-card {
            background: white;
            border-radius: 48px;
            padding: 2.5rem;
            box-shadow: 0 25px 40px -18px #02213b;
            border: 1px solid #c5d9f2;
            max-width: 700px;
            margin: 1rem auto;
        }

        .register-white-card h2 {
            color: #103a6b;
            border-left-color: #2b6ef0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            color: #0b2b5c;
            font-weight: 600;
            display: block;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 1rem 1.4rem;
            background: #f6fcff;
            border: 1.5px solid #b8ceec;
            border-radius: 60px;
            font-size: 1rem;
            color: #001a33;
        }

        input:focus, textarea:focus {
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

        .search-bar {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 60px;
            border: 1.5px solid #b3cfee;
            padding: 0.3rem 0.3rem 0.3rem 1.8rem;
            margin: 2rem 0;
            box-shadow: 0 4px 12px #dae6f8;
        }

        .search-bar i {
            color: #2b6ef0;
            font-size: 1.3rem;
        }

        .search-bar input {
            border: none;
            background: transparent;
            padding: 0.9rem 0.8rem;
            width: 100%;
            color: black;
        }

        .search-bar button {
            padding: 0.7rem 2rem;
            background: #103a6b;
        }

        .due-row {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            background: white;
            border-radius: 40px;
            padding: 1.8rem 2.2rem;
            border: 1px solid #c5d6f0;
            color: #001e42;
            margin-top: 1rem;
        }

        .badge {
            background: #e1efff;
            color: #0b2b5c;
            padding: 0.2rem 1.5rem;
            border-radius: 40px;
            border: 1px solid #98b9e9;
            display: inline-block;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 60px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        footer {
            text-align: center;
            color: #2f4858;
            padding: 2.5rem 0 1.5rem;
            border-top: 1px solid #bdd0e8;
        }
    </style>
</head>
<body>
    <!-- navigation -->
    <nav class="navbar">
        <div class="container">
            <ul class="nav-links">
                <li><a href="index.php?page=home" class="<?php echo $page == 'home' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Home</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="index.php?page=dashboard" class="<?php echo $page == 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    <li class="user-info"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></li>
                <?php else: ?>
                    <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
                
                <li><a href="index.php?page=search" class="<?php echo $page == 'search' ? 'active' : ''; ?>"><i class="fas fa-search"></i> Search</a></li>
                <li><a href="index.php?page=services" class="<?php echo $page == 'services' ? 'active' : ''; ?>"><i class="fas fa-book-open"></i> Services</a></li>
                <li><a href="index.php?page=duedate" class="<?php echo $page == 'duedate' ? 'active' : ''; ?>"><i class="fas fa-calendar-alt"></i> Due/Return</a></li>
                <li><a href="index.php?page=feedback" class="<?php echo $page == 'feedback' ? 'active' : ''; ?>"><i class="fas fa-comment"></i> Feedback</a></li>
                <li><a href="index.php?page=about" class="<?php echo $page == 'about' ? 'active' : ''; ?>"><i class="fas fa-info-circle"></i> About</a></li>
            </ul>
        </div>
    </nav>

    <main class="container pages">
        <!-- Display messages -->
        <?php if ($logout_message): ?>
            <div class="alert alert-success"><?php echo $logout_message; ?></div>
        <?php endif; ?>
        
        <?php if ($reg_success): ?>
            <div class="alert alert-success"><?php echo $reg_success; ?></div>
        <?php endif; ?>

        <!-- HOME page -->
        <?php if ($page == 'home'): ?>
        <section id="home" class="page active-page">
            <div class="home-white-card">
                <h1><i class="fas fa-robot" style="color: #1e4a8b; margin-right: 12px;"></i> smart library</h1>
                <p style="font-size: 1.3rem; color: #1f4172; margin-bottom: 1rem;">where knowledge meets intelligence · white · black · blue</p>
                
                <div class="home-showcase">
                    <div class="home-img-card">
                        <i class="fas fa-book-open"></i>
                        <span>AI recommendations</span>
                    </div>
                    <div class="home-img-card">
                        <i class="fas fa-people-group"></i>
                        <span>quiet pods</span>
                    </div>
                    <div class="home-img-card">
                        <i class="fas fa-microchip"></i>
                        <span>smart shelf</span>
                    </div>
                    <div class="home-img-card">
                        <i class="fas fa-globe"></i>
                        <span>50+ languages</span>
                    </div>
                </div>

                <div class="feature-grid">
                    <div class="feature-item"><i class="fas fa-clock"></i> 24/7 self-service lockers</div>
                    <div class="feature-item"><i class="fas fa-wifi"></i> free 5G · AI study rooms</div>
                    <div class="feature-item"><i class="fas fa-head-side-vr"></i> VR reading experience</div>
                    <div class="feature-item"><i class="fas fa-qrcode"></i> instant digital checkout</div>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 1.2rem; justify-content: space-between; background: #ecf5ff; border-radius: 38px; padding: 1.8rem; margin: 1.8rem 0;">
                    <span><i class="fas fa-camera" style="color: #103a6b;"></i> smart inventory cameras</span>
                    <span><i class="fas fa-robot" style="color: #103a6b;"></i> chatbot librarian 24/7</span>
                    <span><i class="fas fa-barcode" style="color: #103a6b;"></i> self-checkout kiosks</span>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                    <div class="stat-badge"><i class="far fa-smile"></i> 24k+ active members</div>
                    <div class="stat-badge"><i class="fas fa-book"></i> 15k digital items</div>
                    <div class="stat-badge"><i class="fas fa-building"></i> 4 smart branches</div>
                </div>

                <p style="margin-top: 2rem; color: #1f4870; font-style: italic;"><i class="fas fa-leaf"></i> sustainable · AI powered · inclusive</p>
            </div>
        </section>
        <?php endif; ?>

        <!-- SEARCH page -->
        <?php if ($page == 'search'): ?>
        <section id="search" class="page active-page">
            <h2><i class="fas fa-search"></i> search catalog</h2>
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="title, author, isbn ...">
                <button><i class="fas fa-arrow-right"></i> search</button>
            </div>
            <div class="badge"><i class="fa-regular fa-bookmark"></i> trending: AI, space, linguistics</div>
        </section>
        <?php endif; ?>

        <!-- SERVICES page -->
        <?php if ($page == 'services'): ?>
        <section id="services" class="page active-page">
            <h2><i class="fas fa-concierge-bell"></i> services</h2>
            <div class="feature-grid" style="grid-template-columns:repeat(3,1fr);">
                <div class="feature-item"><i class="fas fa-language"></i> 55+ languages</div>
                <div class="feature-item"><i class="fas fa-circle-check"></i> real‑time availability</div>
                <div class="feature-item"><i class="fas fa-ear-listen"></i> assistive tech</div>
            </div>
        </section>
        <?php endif; ?>

        <!-- DUE DATE page -->
        <?php if ($page == 'duedate'): ?>
        <section id="duedate" class="page active-page">
            <h2><i class="fas fa-calendar-alt"></i> due & return</h2>
            <div class="due-row">
                <div><i class="fas fa-book" style="color:#103a6b;"></i> <strong>The Age of AI</strong> <br> due: 2025-05-04</div>
                <div><i class="fas fa-book" style="color:#103a6b;"></i> <strong>Deep Learning</strong> <br> due: 2025-05-12</div>
                <div><i class="fas fa-rotate-left" style="color:#103a6b;"></i> return at any kiosk</div>
            </div>
        </section>
        <?php endif; ?>

        <!-- FEEDBACK page -->
        <?php if ($page == 'feedback'): ?>
        <section id="feedback" class="page active-page">
            <h2><i class="fas fa-star"></i> feedback</h2>
            <div class="glass-panel">
                <?php if (isset($_SESSION['user_id'])): ?>
                <form action="submit_feedback.php" method="POST">
                    <textarea name="message" rows="4" placeholder="suggestions..." required></textarea>
                    <button type="submit" style="margin-top: 1rem;">send feedback</button>
                </form>
                <?php else: ?>
                    <p>Please <a href="login.php">login</a> to submit feedback.</p>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- ABOUT page -->
        <?php if ($page == 'about'): ?>
        <section id="about" class="page active-page">
            <h2><i class="fas fa-users"></i> about us</h2>
            <div class="glass-panel" style="background:white;">
                <p style="font-size:1.2rem;">Smart library combines AI, inclusive design, and a physical/digital hub. 50k+ members. </p>
                <p style="margin-top:1rem;">📍 245 knowledge ave · contact@smartlib.io</p>
            </div>
        </section>
        <?php endif; ?>

        <!-- DASHBOARD page (protected) -->
        <?php if ($page == 'dashboard'): ?>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <?php header("Location: login.php"); exit(); ?>
            <?php endif; ?>
        <section id="dashboard" class="page active-page">
            <h2><i class="fas fa-tachometer-alt"></i> dashboard</h2>
            <div class="home-white-card">
                <h3>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h3>
                <div class="feature-grid" style="grid-template-columns:repeat(2,1fr);">
                    <div class="feature-item">
                        <i class="fas fa-book"></i>
                        <h4>Books Borrowed</h4>
                        <p style="font-size: 2rem;">3</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-clock"></i>
                        <h4>Due Date</h4>
                        <p>May 4, 2025</p>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <footer class="container">
        <p><i class="fas fa-robot" style="color: #1e4a8b;"></i> smart library · white/black/blue theme · innovation for all</p>
    </footer>
</body>
</html>