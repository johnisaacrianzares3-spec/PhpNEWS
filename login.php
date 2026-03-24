<?php $pageId = 'login'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>UrbanPulse | UrbanPulse Login</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
      (function () {
        try {
          if (localStorage.getItem('up_theme') === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
          }
        } catch (error) {}
      })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="navfooter.css">
    <link rel="stylesheet" href="burgermenu.css">
    <link rel="stylesheet" href="theme.css">
    <link rel="stylesheet" href="pulse-features.css">
    <link rel="stylesheet" href="page-shell.css">
    <link rel="icon" type="image/x-icon" href="IMAGES/UrbanPulse.png">
    <style>
      .active {
        color: #c8102e;
        text-decoration-color: #c8102e;
        text-decoration: underline;
        text-decoration-thickness: 1.5px;
      }
    </style>
</head>
<body data-page="<?php echo htmlspecialchars($pageId, ENT_QUOTES, 'UTF-8'); ?>">
    <div class="BreakingNews">
      <span class="BreakingNewsLabel">Breaking News</span>
      <div class="BreakingNewsContent">
        <span class="BreakingNewsItem">UrbanPulse AI Studio is now live with alerts and transcript lenses</span>
        <span class="BreakingNewsItem">Theme switch now has a stronger outline for better visibility</span>
        <span class="BreakingNewsItem">Your PHP-ready pages are linked for XAMPP use</span>
        <span class="BreakingNewsItem">UrbanPulse AI Studio is now live with alerts and transcript lenses</span>
      </div>
    </div>

    <header class="header-main">
      <div class="header-container">
        <div class="header-left">
          <button type="button" class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-controls="burgerMenu" aria-expanded="false">
            <span class="burger-icon" aria-hidden="true"><span></span><span></span><span></span></span>
          </button>
          <span class="header-logo">
            <h1>UrbanPulse</h1>
            <p class="header-logo-tagline">Feel the Ripple!</p>
          </span>
        </div>

        <nav class="main-nav">
          <a href="home.php"> Home </a><a href="technology.php"> Technology </a><a href="sports.php"> Sports </a><a href="entertainment.php"> Entertainment </a><a href="worldnews.php"> World News </a>
        </nav>

        <div class="header-right">
          <button class="pulse-alert-trigger" id="pulseAlertToggle" type="button" aria-label="Open UrbanPulse alerts">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5"></path>
              <path d="M10 21a2 2 0 0 0 4 0"></path>
            </svg>
            <span class="pulse-alert-badge" id="pulseAlertBadge" hidden>0</span>
          </button>
          <button class="theme-toggle" id="themeToggle" type="button" aria-label="Switch to dark mode" aria-pressed="false" title="Toggle light and dark mode">
            <span class="theme-toggle-track" aria-hidden="true">
              <span class="theme-toggle-icon theme-toggle-sun">☀</span>
              <span class="theme-toggle-thumb"></span>
              <span class="theme-toggle-icon theme-toggle-moon">☾</span>
            </span>
          </button>
          <span class="header-right-divider"></span>
          <div class="header-login"><a href="login.php"><strong>Log In</strong></a></div>
          <span class="header-right-divider"></span>
          <div class="header-subscription"><a href="subscription.php"><strong>Subscribe</strong></a></div>
        </div>
      </div>
    </header>

    <?php include __DIR__ . '/includes/pulse-widgets.php'; ?>

    <main class="page-shell">
      <section class="placeholder-hero">
        <span class="placeholder-eyebrow">Login Page</span>
        <h2 class="placeholder-title">UrbanPulse Login</h2>
        <p class="placeholder-text">This page is ready for your future login form. Since no backend auth files were inside the ZIP, I kept it as a clean PHP placeholder instead of faking a broken sign-in.</p>
        <div class="placeholder-actions">
          <a class="placeholder-btn" href="home.php">Back to Home</a>
          <a class="placeholder-btn placeholder-btn--ghost" href="subscription.php">Open Subscription</a>
        </div>
        <div class="placeholder-grid">
          <article class="placeholder-card">
            <h3>Why this page exists</h3>
            <p>This placeholder keeps your PHP navigation functional on XAMPP, so visitors do not hit broken links while you continue building the rest of the site.</p>
          </article>
          <article class="placeholder-card">
            <h3>Ready for your next step</h3>
            <p>You can now add your own content here and keep the same UrbanPulse header, footer, burger menu, alerts, transcripts, and dark mode behavior.</p>
          </article>
        </div>
        <p class="placeholder-note">Tip: duplicate this page later and replace the content blocks with your final article or form layout.</p>
      </section>
    </main>

    <footer class="footer">
      <div class="footer-container">
        <div class="footer-content">
          <div class="footer-section">
            <h4>UrbanPulse</h4>
            <p>Independent journalism you can trust. Delivering truth in every story since 2020.</p>
          </div>
          <div class="footer-section">
            <h4>Navigate</h4>
            <ul>
              <li><a href="home.php">Home</a></li>
              <li><a href="technology.php">Technology</a></li>
              <li><a href="sports.php">Sports</a></li>
            </ul>
          </div>
          <div class="footer-section">
            <h4>Company</h4>
            <ul>
              <li><a href="about.php">About Us</a></li>
              <li><a href="contact.php">Contact</a></li>
            </ul>
          </div>
          <div class="footer-section">
            <h4>Pledge</h4>
            <p>We, the UrbanPulse team, pledge to deliver news that keeps people informed, aware, and always updated.</p>
          </div>
        </div>
        <div class="footer-bottom"><p>&copy; 2026 UrbanPulse News. All rights reserved.</p></div>
      </div>
    </footer>

    <div class="menu-overlay" id="menuOverlay" hidden></div>
    <aside class="burger-menu" id="burgerMenu" aria-hidden="true" aria-label="Site menu" inert>
      <div class="burger-top">
        <button type="button" class="menu-close" id="menuClose" aria-label="Close menu">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 6 6 18"></path>
            <path d="M6 6l12 12"></path>
          </svg>
        </button>
        <div class="burger-brand">
          <div class="burger-logo">UrbanPulse</div>
          <div class="burger-tagline">Feel the Ripple!</div>
        </div>
      </div>
      <div class="burger-body">
        <div class="burger-section">
          <div class="burger-section-title">Browse</div>
          <nav class="burger-links" aria-label="Primary">
            <a class="burger-link" data-nav href="home.php">Home</a>
<a class="burger-link" data-nav href="technology.php">Technology</a>
<a class="burger-link" data-nav href="sports.php">Sports</a>
<a class="burger-link" data-nav href="entertainment.php">Entertainment</a>
<a class="burger-link" data-nav href="worldnews.php">World News</a>
          </nav>
        </div>
        <div class="burger-divider"></div>
        <div class="burger-section">
          <div class="burger-section-title">Company</div>
          <nav class="burger-links" aria-label="Company">
            <a class="burger-link" data-nav href="about.php">About</a>
            <a class="burger-link" data-nav href="contact.php">Contact</a>
          </nav>
        </div>
      </div>
    </aside>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="burger.js"></script>
    <script src="theme.js"></script>
    <script src="pulse-features.js"></script>
</body>
</html>
