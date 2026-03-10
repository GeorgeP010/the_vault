<?php
require_once '../assets/includes/config.php';

$autos = [];
$error_message = '';

try {
    $pdo = getDBConnection();

    // Controleer of de 'autos' tabel bestaat
    $table_check = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='autos'");
    if ($table_check->fetchColumn() === false) {
        $error_message = "De 'autos' tabel is niet gevonden. Voer alstublieft het <code>setup_autos.php</code> script uit om de database correct in te stellen.";
    } else {
        // Fetch car data from the database
        $stmt = $pdo->query("SELECT id, naam, tagline, afbeelding, detail_url, startprijs FROM autos ORDER BY id");
        $autos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($autos)) {
            $error_message = "De 'autos' tabel is leeg. Voer alstublieft het <code>setup_autos.php</code> script uit om de voorbeelddata te laden.";
        }
    }
} catch (PDOException $e) {
    // Vang alle database-gerelateerde fouten op
    $error_message = "Databasefout: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>The Vault - Auto's</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Custom Styles (copied from horloges.php for consistency) -->
  <style>
    :root {
      --bg-light: #f8f9fa; --bg-dark: #121212; --text-light: #111; --text-dark: #eee;
      --accent-light: #bfa14a; --accent-dark: #d4af37; --accent-hover-light: #9a7f36; --accent-hover-dark: #a5820a;
      --card-bg-light: #fff; --card-bg-dark: #1f1f1f; --border-light: #e9ecef; --border-dark: #333;
      --header-bg-light: #fff; --header-bg-dark: #1c1c1c; --header-border-light: #e0e0e0; --header-border-dark: #333;
      --footer-bg-light: #111; --footer-bg-dark: #1c1c1c; --footer-text-light: #ccc; --footer-text-dark: #ccc;
    }
    body {
      font-family: 'Montserrat', sans-serif; background-color: var(--bg-color); color: var(--text-color);
      display: flex; flex-direction: column; min-height: 100vh;
      transition: background-color 0.5s ease, color 0.5s ease;
    }
    body:not(.dark) {
        --bg-color: var(--bg-light); --text-color: var(--text-light); --accent-color: var(--accent-light);
        --accent-hover: var(--accent-hover-light); --header-bg: var(--header-bg-light); --header-border: var(--header-border-light);
        --card-bg: var(--card-bg-light); --card-border: var(--border-light);
    }
    body.dark {
        --bg-color: var(--bg-dark); --text-color: var(--text-dark); --accent-color: var(--accent-dark);
        --accent-hover: var(--accent-hover-dark); --header-bg: var(--header-bg-dark); --header-border: var(--header-border-dark);
        --card-bg: var(--card-bg-dark); --card-border: var(--border-dark);
    }
    main { flex-grow: 1; }
    header {
      display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 4rem;
      background-color: var(--header-bg); border-bottom: 1px solid var(--header-border);
      position: sticky; top: 0; z-index: 1000;
    }
    nav#mainNav {
      display: flex;
      align-items: center;
    }
    .logo, a.logo {
      font-family: 'Didot', serif; font-size: 2.5rem; font-weight: 700; letter-spacing: 0.2em;
      color: inherit; text-decoration: none; text-transform: uppercase;
    }
    nav#mainNav a {
      color: inherit; text-decoration: none; font-weight: 500; margin-left: 3rem; font-size: 1rem;
      text-transform: uppercase; letter-spacing: 0.1em; position: relative;
      margin-top: 0; margin-bottom: 0; line-height: 1.5; display: inline-block;
    }
    nav a:not(.logo)::after {
      content: ''; position: absolute; width: 0%; height: 2px; bottom: -4px; left: 0;
      background-color: var(--accent-color); transition: width 0.3s ease;
    }
    nav a:not(.logo):hover::after { width: 100%; }
    nav a:not(.logo):hover { color: var(--accent-color); }
    #theme-toggle {
      background: none; border: 1px solid currentColor; color: inherit; padding: 0.5rem 0.8rem;
      margin-left: 3rem; font-size: 1rem; cursor: pointer; border-radius: 5px;
    }
    footer { background-color: var(--footer-bg-dark); color: var(--footer-text-dark); text-align: center; padding: 2rem 1rem; margin-top: auto; }
    body:not(.dark) footer { background-color: var(--footer-bg-light); color: var(--footer-text-light); border-top: 1px solid var(--border-light); }
    
    .video-hero-section {
        position: relative; height: 70vh; width: 100%;
        overflow: hidden; display: flex; align-items: center; justify-content: center; text-align: center; color: #fff;
    }
    .video-hero-section video {
        position: absolute; top: 50%; left: 50%; min-width: 100%; min-height: 100%;
        width: auto; height: auto; z-index: -1; transform: translateX(-50%) translateY(-50%); object-fit: cover;
    }
    .video-hero-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.45); z-index: 1;
    }
    .hero-content {
        position: relative; z-index: 2; padding: 20px;
    }
    .hero-content .subtitle {
        font-family: 'Montserrat', sans-serif; font-size: 1rem; font-weight: 500;
        letter-spacing: 0.2em; text-transform: uppercase; color: rgba(255, 255, 255, 0.8); margin-bottom: 0.5rem;
    }
    .hero-content h1 {
        font-family: 'Didot', serif; font-size: 4.5rem; font-weight: bold;
        margin-bottom: 1.5rem; line-height: 1.1;
    }
    .hero-content .btn-discover {
        font-family: 'Montserrat', sans-serif; background-color: rgba(255, 255, 255, 0.2); color: #fff;
        padding: 0.8rem 2rem; border-radius: 30px; text-decoration: none; font-size: 0.9rem;
        font-weight: 500; text-transform: uppercase; letter-spacing: 0.1em;
        border: 1px solid rgba(255, 255, 255, 0.5);
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }
    .hero-content .btn-discover:hover {
        background-color: rgba(255, 255, 255, 0.9); color: #000; border-color: #fff;
    }
    .full-screen-item-display {
      min-height: 90vh; display: flex; align-items: center; padding: 2rem; box-sizing: border-box; position: relative;
      border-bottom: 1px solid var(--card-border);
      transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
                  box-shadow 0.4s ease;
      border-radius: 15px;
      margin-bottom: 2rem;
    }

    .full-screen-item-display:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .full-screen-item-display:last-child { border-bottom: none; }
    .full-screen-item-display:nth-child(odd) .item-display-content { order: 2; }
    .item-display-content {
      flex: 1 1 45%; padding: 2rem 4rem; text-align: left;
    }
    .item-display-name {
      font-family: 'Didot', serif; font-size: 4rem; font-weight: 700; line-height: 1.1; margin-bottom: 1rem;
    }
    .item-display-tagline {
      font-size: 1.3rem; opacity: 0.85; margin-bottom: 2.5rem; max-width: 500px;
    }
    .btn-discover-more {
      font-family: 'Montserrat', sans-serif; color: var(--text-color);
      text-decoration: none; font-size: 1rem; font-weight: 500;
      letter-spacing: 0.05em; display: inline-block;
      border-bottom: 1px solid transparent; transition: color 0.3s ease, border-color 0.3s ease;
      align-self: flex-start;
    }
    .btn-discover-more:hover {
      color: var(--accent-color); border-bottom-color: var(--accent-color);
    }
    .btn-discover-more .arrow {
        margin-left: 0.5em; transition: transform 0.3s ease;
    }
    .btn-discover-more:hover .arrow { transform: translateX(5px); }
    .btn-bid-now {
      font-family: 'Montserrat', sans-serif; background-color: var(--accent-color);
      color: #fff; border: none; padding: 0.8rem 2rem;
      font-size: 0.9rem; font-weight: 700; text-transform: uppercase;
      letter-spacing: 0.1em; border-radius: 5px; cursor: pointer;
      transition: background-color 0.3s ease, transform 0.3s ease;
      text-decoration: none; display: inline-block; text-align: center;
    }
    .btn-bid-now:hover {
      background-color: var(--accent-hover); transform: translateY(-2px);
    }
    .buttons-container {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-top: 1.5rem;
    }

    /* Price styling */
    .price-display {
        background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
        color: #fff;
        padding: 1.2rem 2rem;
        border-radius: 30px;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 1.3rem;
        text-align: center;
        margin-bottom: 2rem;
        display: inline-block;
        box-shadow: 0 8px 25px rgba(191, 161, 74, 0.4);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        min-width: 200px;
    }

    .price-display::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s ease;
    }

    .price-display:hover::before {
        left: 100%;
    }

    .price-display:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 12px 35px rgba(191, 161, 74, 0.5);
    }

    .price-label {
        font-size: 1rem;
        opacity: 0.95;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        margin-bottom: 0.3rem;
        font-weight: 600;
    }

    .price-amount {
        font-size: 1.8rem;
        font-weight: 900;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .item-display-image {
      flex: 1 1 55%; height: 100%; max-height: 70vh; display: flex; align-items: center; justify-content: center;
      transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .item-img { 
      max-width: 100%; max-height: 100%; height: auto; object-fit: contain;
      transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .full-screen-item-display:hover .item-img {
      transform: scale(1.05);
    }
    .intro-text-section {
        padding: 4rem 2rem;
        text-align: center;
        background-color: var(--bg-color);
        transition: background-color 0.5s ease;
    }
    .intro-text-section .intro-heading {
        font-family: 'Didot', serif;
        font-size: 2.8rem;
        color: var(--text-color);
        margin-bottom: 1rem;
        font-weight: 700;
    }
    .intro-text-section .intro-paragraph {
        font-family: 'Montserrat', sans-serif;
        font-size: 1.1rem;
        color: var(--text-color);
        opacity: 0.85;
        max-width: 750px;
        margin: 0 auto;
        line-height: 1.8;
    }
    /* Responsive design */
    @media (max-width: 1024px) {
      header { padding: 1rem 2rem; }
      .logo { font-size: 2rem; }
      nav a { margin-left: 1.5rem; font-size: 0.9rem; }
      #theme-toggle { margin-left: 1.5rem; font-size: 0.9rem; }
      .item-display-name { font-size: 3rem; }
      .item-display-tagline { font-size: 1.1rem; }
      .item-display-content { padding: 2rem; }
    }
    @media (max-width: 768px) {
      header { padding: 1rem 1rem; }
      .logo { font-size: 1.5rem; }
      nav { display: none; }
      .nav-toggle { display: block; position: absolute; right: 1.5rem; top: 1.5rem; background: none; border: none; font-size: 2rem; color: var(--text-color); z-index: 1100; }
      .mobile-nav { display: flex; flex-direction: column; position: absolute; top: 100%; left: 0; right: 0; background: var(--header-bg); border-top: 1px solid var(--header-border); z-index: 1001; padding: 1rem 0; }
      .mobile-nav a { margin: 1rem 0; font-size: 1.1rem; text-align: center; }
      .mobile-nav #theme-toggle { margin: 1rem auto; display: block; }
      .full-screen-item-display { flex-direction: column; min-height: auto; padding: 1.5rem 0.5rem; }
      .item-display-content, .item-display-image { flex: 1 1 100%; padding: 1rem 0.5rem; text-align: center; }
      .item-display-content { order: 2 !important; }
      .item-display-image { max-height: 40vh; }
      .item-img { width: 100%; height: auto; max-height: 200px; object-fit: contain; }
      .buttons-container { flex-direction: column; gap: 0.8rem; margin-top: 1rem; }
      .btn-bid-now, .btn-discover-more { width: 100%; font-size: 1rem; padding: 1rem 0; }
      .price-display { 
        padding: 0.8rem 1.5rem; 
        font-size: 1.1rem; 
        margin: 1rem auto; 
        min-width: 160px;
      }
      .price-amount { font-size: 1.3rem; }
      .price-label { font-size: 0.8rem; }
      .hero-content h1 { font-size: 2.2rem; }
      .hero-content .subtitle { font-size: 0.9rem; }
      .intro-text-section { padding: 2rem 0.5rem; }
      .intro-heading { font-size: 1.5rem; }
      .intro-paragraph { font-size: 1rem; }
    }
    @media (max-width: 480px) {
      header { padding: 0.5rem 0.5rem; }
      .logo { font-size: 1.1rem; }
      .item-display-name { font-size: 1.3rem; }
      .item-display-tagline { font-size: 0.95rem; }
      .item-img { max-height: 120px; }
      .btn-bid-now, .btn-discover-more { font-size: 0.95rem; padding: 0.7rem 0; }
      .price-display { 
        padding: 0.5rem 1rem; 
        font-size: 0.9rem; 
        margin: 0.8rem auto; 
      }
      .price-amount { font-size: 1rem; }
      .price-label { font-size: 0.7rem; }
      .hero-content h1 { font-size: 1.3rem; }
      .intro-heading { font-size: 1.1rem; }
    }
  </style>
</head>
<body class="dark"> <!-- Force dark mode for this page as per the aesthetic of horloges.php -->

  <header>
    <a href="../Rest/index.php" class="logo">THE VAULT</a>
    <button class="nav-toggle" id="navToggle" aria-label="Menu" style="display:none;">☰</button>
    <nav id="mainNav">
      <a href="../Rest/index.php">Home</a>
      <a href="../Rest/categorieen.php">Categorieën</a>
      <a href="../over-ons/over-ons.php">Over ons</a>
      <?php if (isLoggedIn()): ?>
          <a href="../auth/dashboard.php">Account</a> | <a href="../auth/mijn_biedingen.php">Mijn Biedingen</a> | <a href="../auth/logout.php">Logout</a>
      <?php else: ?>
          <a href="../auth/login.php">Login</a> | <a href="../auth/register.php">Register</a>
      <?php endif; ?>
      <button id="theme-toggle" aria-label="Toggle dark mode">☀️</button>
    </nav>
    <div class="mobile-nav" id="mobileNav" style="display:none;">
      <a href="../Rest/index.php">Home</a>
      <a href="../Rest/categorieen.php">Categorieën</a>
      <a href="../over-ons/over-ons.php">Over ons</a>
      <?php if (isLoggedIn()): ?>
          <div style="text-align:center;">
            <a href="../auth/dashboard.php">Account</a> |
            <a href="../auth/mijn_biedingen.php">Mijn Biedingen</a> |
            <a href="../auth/logout.php">Logout</a>
          </div>
      <?php else: ?>
          <div style="text-align:center;">
            <a href="../auth/login.php">Login</a> |
            <a href="../auth/register.php">Register</a>
          </div>
      <?php endif; ?>
      <button id="theme-toggle-mobile" aria-label="Toggle dark mode">☀️</button>
    </div>
  </header>

  <main class="content-wrapper">
    <section class="video-hero-section">
      <div class="video-hero-overlay"></div>
      <video autoplay muted loop playsinline poster="../images/auto's/carbc.jpg">
          <source src="../Videos/auto video.mp4" type="video/mp4">
      Your browser does not support the video tag.
      </video>
      <div class="hero-content">
        <p class="subtitle">DE COLLECTIE</p>
        <h1>Auto's</h1>
        <a href="#collection-start" class="btn-discover">ONTDEK DE MODELLEN</a>
      </div>
    </section>

    <!-- Intro Text Section -->
    <section id="collection-start" class="intro-text-section">
        <h2 class="intro-heading">De Kunst van Snelheid en Luxe</h2>
        <p class="intro-paragraph">
            Stap in de wereld van pure kracht en ongeëvenaard design. Onze collectie auto's vertegenwoordigt het summum van engineering en esthetiek, zorgvuldig geselecteerd voor de ware liefhebber. Ontdek de iconen van de weg.
        </p>
    </section>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger text-center" role="alert"><?php echo $error_message; ?></div>
    <?php else: ?>
        <!-- Loop through cars and display them -->
        <?php foreach ($autos as $index => $auto): ?>
          <section class="full-screen-item-display">
            <div class="item-display-content <?php if($index % 2 == 0) echo 'order-2'; ?>">
              <h2 class="item-display-name"><?php echo htmlspecialchars($auto['naam']); ?></h2>
              <p class="item-display-tagline"><?php echo htmlspecialchars($auto['tagline']); ?></p>
              
              <?php if (!empty($auto['startprijs'])): ?>
                <div class="price-display">
                  <div class="price-label">Startprijs</div>
                  <div class="price-amount">€<?php echo number_format($auto['startprijs'], 0, ',', '.'); ?></div>
                </div>
              <?php endif; ?>
              
              <div class="buttons-container">
                  <a href="<?php echo htmlspecialchars($auto['detail_url']); ?>" class="btn-discover-more">
                      Ontdek meer <span class="arrow">→</span>
                  </a>
                  <a href="<?php echo htmlspecialchars($auto['detail_url']); ?>" class="btn-bid-now">Nu bieden</a>
              </div>
            </div>
            <div class="item-display-image">
                <a href="<?php echo htmlspecialchars($auto['detail_url']); ?>">
                    <img src="../images/<?php echo htmlspecialchars($auto['afbeelding']); ?>" alt="Afbeelding van <?php echo htmlspecialchars($auto['naam']); ?>" class="item-img">
                </a>
            </div>
          </section>
        <?php endforeach; ?>
    <?php endif; ?>
  </main>

  <footer>
    <p>&copy; 2025 The Vault — Alle rechten voorbehouden.</p>
  </footer>

  <script>
    // Theme toggle functionality
    const themeToggle = document.getElementById('theme-toggle');
    const body = document.body;
    
    // Check for saved theme preference or system preference
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        body.classList.add('dark');
        themeToggle.textContent = '☀️';
    } else {
        body.classList.remove('dark');
        themeToggle.textContent = '🌙';
    }
  
    themeToggle.addEventListener('click', () => {
      body.classList.toggle('dark');
      const theme = body.classList.contains('dark') ? 'dark' : 'light';
      localStorage.setItem('theme', theme);
      themeToggle.textContent = theme === 'dark' ? '☀️' : '🌙';
    });

    // Smooth scroll for discover button
    document.querySelector('.btn-discover').addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });

    // Hamburger menu voor mobiel
    const navToggle = document.getElementById('navToggle');
    const mainNav = document.getElementById('mainNav');
    const mobileNav = document.getElementById('mobileNav');
    function checkNav() {
      if (window.innerWidth <= 768) {
        navToggle.style.display = 'block';
        mainNav.style.display = 'none';
      } else {
        navToggle.style.display = 'none';
        mainNav.style.display = 'flex';
        mobileNav.style.display = 'none';
      }
    }
    navToggle.addEventListener('click', function() {
      if (mobileNav.style.display === 'flex') {
        mobileNav.style.display = 'none';
      } else {
        mobileNav.style.display = 'flex';
      }
    });
    window.addEventListener('resize', checkNav);
    window.addEventListener('DOMContentLoaded', checkNav);
    // Theme toggle voor mobiel menu
    document.getElementById('theme-toggle-mobile').addEventListener('click', function() {
      body.classList.toggle('dark');
      const theme = body.classList.contains('dark') ? 'dark' : 'light';
      localStorage.setItem('theme', theme);
      this.textContent = theme === 'dark' ? '☀️' : '🌙';
      themeToggle.textContent = this.textContent;
    });
  </script>

</body>
</html> 