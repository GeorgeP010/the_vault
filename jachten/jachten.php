<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../assets/includes/config.php';

$db_file = dirname(__DIR__) . '/database/vault_users.db';
$jachten = [];
try {
    $pdo = new PDO("sqlite:$db_file");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM jachten ORDER BY id");
    $jachten = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>The Vault - Jachten</title>
  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    :root {
      --bg-light: #f8f9fa; --bg-dark: #121212; --text-light: #111;
      --text-dark: #eee; --accent-light: #bfa14a; --accent-dark: #d4af37;
      --accent-hover-light: #9a7f36; --accent-hover-dark: #a5820a;
      --card-bg-light: #fff; --card-bg-dark: #1f1f1f; --border-light: #e9ecef;
      --border-dark: #333; --header-bg-light: #fff; --header-bg-dark: #1c1c1c;
      --header-border-light: #e0e0e0; --header-border-dark: #333;
      --footer-bg-light: #111; --footer-bg-dark: #1c1c1c;
      --footer-text-light: #ccc; --footer-text-dark: #ccc;
    }
    body.dark {
      --bg-color: #121212; --text-color: #eee; --accent-color: #d4af37;
      --accent-hover: #a5820a; --header-bg: #1c1c1c; --header-border: #333;
      --footer-bg: #1c1c1c; --footer-text: #ccc; --card-bg: #1f1f1f;
      --card-border: #333; --button-primary-bg: var(--accent-color);
      --button-primary-text: #121212; --button-primary-hover-bg: var(--accent-hover);
    }
    html { height: 100%; }
    body {
      --bg-color: var(--bg-light); --text-color: var(--text-light);
      --accent-color: var(--accent-light); --accent-hover: var(--accent-hover-light);
      --header-bg: var(--header-bg-light); --header-border: var(--header-border-light);
      --footer-bg: var(--footer-bg-light); --footer-text: var(--footer-text-light);
      --card-bg: var(--card-bg-light); --card-border: var(--border-light);
      --button-primary-bg: var(--accent-color); --button-primary-text: #FFFFFF;
      --button-primary-hover-bg: var(--accent-hover);
      font-family: 'Montserrat', sans-serif; background-color: var(--bg-color);
      color: var(--text-color); margin: 0; padding: 0;
      transition: background-color 0.5s ease, color 0.5s ease;
      display: flex; flex-direction: column; min-height: 100vh;
    }
    main.content-wrapper { flex-grow: 1; }
    header {
      display: flex; justify-content: space-between; align-items: center;
      padding: 1.5rem 4rem; background-color: var(--header-bg);
      border-bottom: 1px solid var(--header-border); position: sticky;
      top: 0; z-index: 1000;
      transition: background-color 0.5s ease, border-color 0.5s ease;
    }
    .logo {
      font-family: 'Didot', serif; font-size: 2.5rem; font-weight: 700;
      letter-spacing: 0.2em; color: inherit; user-select: none;
      text-transform: uppercase; text-decoration: none;
    }
    nav a {
      color: inherit; text-decoration: none; font-weight: 500;
      margin-left: 3rem; font-size: 1rem; text-transform: uppercase;
      letter-spacing: 0.1em; position: relative; transition: color 0.3s ease;
    }
    nav a::after {
      content: ''; position: absolute; width: 0%; height: 2px;
      bottom: -4px; left: 0; background-color: var(--accent-color);
      transition: width 0.3s ease;
    }
    nav a:hover::after { width: 100%; }
    nav a:hover { color: var(--accent-color); }
    #theme-toggle {
      background: none; border: 1px solid currentColor; color: inherit;
      padding: 0.5rem 0.8rem; margin-left: 3rem; font-size: 1rem;
      cursor: pointer; border-radius: 5px; text-transform: uppercase;
      letter-spacing: 0.1em; transition: background-color 0.3s ease, color 0.3s ease;
      user-select: none;
    }
    #theme-toggle:hover {
      background-color: var(--accent-color); color: var(--bg-color);
      border-color: var(--accent-color);
    }
    .full-screen-watch-display {
      min-height: 90vh; display: flex; align-items: center;
      justify-content: center; padding: 2rem; box-sizing: border-box;
      position: relative; overflow: hidden;
      transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
                  box-shadow 0.4s ease;
      border-radius: 15px;
      margin-bottom: 2rem;
    }

    .full-screen-watch-display:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .full-screen-watch-display:not(:last-child)::after {
        content: ''; position: absolute; bottom: 0; left: 50%;
        transform: translateX(-50%); width: 60%; height: 1px;
        background-color: var(--card-border);
        transition: width 0.3s ease;
    }

    .full-screen-watch-display:hover::after {
        width: 80%;
    }

    .full-screen-watch-display:not(:last-child)::before {
        content: '\25C6'; position: absolute; bottom: -8px;
        left: 50%; transform: translateX(-50%) rotate(45deg);
        font-size: 10px; color: var(--accent-color);
        background-color: var(--bg-color); padding: 0 5px; z-index: 1;
        transition: transform 0.3s ease;
    }

    .full-screen-watch-display:hover::before {
        transform: translateX(-50%) rotate(45deg) scale(1.2);
    }

    .full-screen-watch-display:nth-child(even) .watch-display-content { order: 2; }
    .full-screen-watch-display:nth-child(even) .watch-display-image { order: 1; }
    .watch-display-content {
      flex: 1 1 40%; padding: 2rem 3rem; display: flex;
      flex-direction: column; justify-content: center; text-align: left;
      min-height: 500px; max-height: 90vh;
    }
    .watch-display-content .watch-display-name {
      font-family: 'Didot', serif; font-size: 4rem; font-weight: 700;
      color: var(--text-color); margin-bottom: 1rem; line-height: 1.1;
    }
    .watch-display-content .watch-display-tagline {
      font-family: 'Montserrat', sans-serif; font-size: 1.3rem;
      color: var(--text-color); opacity: 0.85; margin-bottom: 2rem; max-width: 450px;
    }
    .watch-display-content .btn-discover-more {
      font-family: 'Montserrat', sans-serif; color: var(--text-color);
      text-decoration: none; font-size: 1rem; font-weight: 500;
      letter-spacing: 0.05em; display: inline-block;
      border-bottom: 1px solid transparent; transition: color 0.3s ease, border-color 0.3s ease;
      align-self: flex-start;
    }
    .watch-display-content .btn-discover-more:hover {
      color: var(--accent-color); border-bottom-color: var(--accent-color);
    }
    .watch-display-content .btn-discover-more .arrow {
        margin-left: 0.5em; transition: transform 0.3s ease;
    }
    .watch-display-content .btn-discover-more:hover .arrow { transform: translateX(5px); }
    .watch-display-image {
      flex: 1 1 60%; height: 90vh; display: flex;
      align-items: stretch; justify-content: stretch; overflow: hidden;
      min-height: 500px; max-height: 90vh;
      transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .watch-display-image img { 
      width: 100%; height: 100%; object-fit: cover; display: block; 
      object-position: center center;
      transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .watch-display-content .btn-add-to-cart-fs {
      font-family: 'Montserrat', sans-serif; background-color: var(--button-primary-bg);
      color: var(--button-primary-text); border: none; padding: 0.8rem 2rem;
      font-size: 0.9rem; font-weight: 700; text-transform: uppercase;
      letter-spacing: 0.1em; border-radius: 5px; cursor: pointer;
      transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
      text-decoration: none; display: inline-block; margin-top: 1.5rem; text-align: center;
    }
    .watch-display-content .btn-add-to-cart-fs:hover {
      background-color: var(--button-primary-hover-bg); transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    body.dark .watch-display-content .btn-add-to-cart-fs { color: #121212; }
    footer {
      background-color: var(--footer-bg); color: var(--footer-text);
      text-align: center; padding: 2rem 1rem; font-size: 0.9rem;
      letter-spacing: 0.05em; user-select: none;
      transition: background-color 0.5s ease, color 0.5s ease;
      border-top: 1px solid transparent; 
    }
    body.dark footer { border-top: 1px solid var(--header-border); }
    .nav-toggle {
        display: none; background: transparent; border: none;
        cursor: pointer; padding: 0.5rem; z-index: 1001;
    }
    .hamburger {
        display: block; position: relative; width: 25px; height: 3px;
        background-color: var(--text-color); transition: all 0.3s ease-in-out;
    }
    .hamburger::before, .hamburger::after {
        content: ''; position: absolute; left: 0; width: 100%;
        height: 3px; background-color: var(--text-color);
        transition: all 0.3s ease-in-out;
    }
    .hamburger::before { top: -8px; }
    .hamburger::after { bottom: -8px; }
    .nav-toggle.active .hamburger { background-color: transparent; }
    .nav-toggle.active .hamburger::before { transform: translateY(8px) rotate(45deg); }
    .nav-toggle.active .hamburger::after { transform: translateY(-8px) rotate(-45deg); }
    .nav-links-container { display: flex; align-items: center; }
    .video-hero-section-jachten {
      position: relative; height: 90vh; width: 100%;
      overflow: hidden; display: flex; align-items: center;
      justify-content: center; text-align: center; color: #fff;
    }
    .video-hero-section-jachten video {
      position: absolute; top: 50%; left: 50%; min-width: 100%;
      min-height: 100%; width: auto; height: auto; z-index: -100;
      transform: translateX(-50%) translateY(-50%); object-fit: cover;
    }
    .video-hero-overlay-jachten {
      position: absolute; top: 0; left: 0; width: 100%;
      height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 1;
    }
    .hero-content-jachten { position: relative; z-index: 2; padding: 20px; }
    .hero-content-jachten .subtitle-jachten {
      font-family: 'Montserrat', sans-serif; font-size: 1rem;
      font-weight: 500; letter-spacing: 0.2em; text-transform: uppercase;
      color: rgba(255, 255, 255, 0.8); margin-bottom: 0.5rem;
    }
    .hero-content-jachten h1 {
      font-family: 'Didot', serif; font-size: 4.5rem;
      font-weight: bold; margin-bottom: 1.5rem; line-height: 1.1;
    }
    .hero-content-jachten .btn-discover-jachten {
      font-family: 'Montserrat', sans-serif; background-color: rgba(255, 255, 255, 0.2);
      color: #fff; padding: 0.8rem 2rem; border-radius: 30px;
      text-decoration: none; font-size: 0.9rem; font-weight: 500;
      text-transform: uppercase; letter-spacing: 0.1em;
      border: 1px solid rgba(255, 255, 255, 0.5);
      transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }
    .hero-content-jachten .btn-discover-jachten:hover {
      background-color: rgba(255, 255, 255, 0.9); color: #000; border-color: #fff;
    }
    .intro-text-section {
        padding: 3rem 2rem; text-align: center; margin-bottom: 2rem;
        background-color: var(--bg-color);
    }
    .intro-text-section .intro-heading {
        font-family: 'Didot', serif; font-size: 2.8rem;
        color: var(--text-color); margin-bottom: 1rem; font-weight: 700;
    }
    .intro-text-section .intro-paragraph {
        font-family: 'Montserrat', sans-serif; font-size: 1.1rem;
        color: var(--text-color); opacity: 0.85; max-width: 700px;
        margin: 0 auto 1.5rem auto; line-height: 1.7;
    }
    @media (max-width: 1024px) {
        header { padding: 1rem 2rem; }
        .logo { font-size: 2rem; }
        .nav-links-container a { margin-left: 1.5rem; font-size: 0.9rem; }
        .nav-links-container #theme-toggle { margin-left: 1.5rem; font-size: 0.9rem; }
        .watch-display-content .watch-display-name { font-size: 3rem; }
        .watch-display-content .watch-display-tagline { font-size: 1.1rem; }
        .full-screen-watch-display { padding: 1.5rem; }
    }
    @media (max-width: 768px) {
        .nav-toggle { display: block; }
        header { justify-content: space-between; align-items: center; }
        .nav-links-container {
            position: absolute; top: 100%; left: 0; right: 0;
            background-color: var(--header-bg); flex-direction: column;
            align-items: center; padding: 1rem 0;
            border-top: 1px solid var(--header-border);
            transform: translateY(-150%);
            transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out;
            opacity: 0; pointer-events: none; z-index: 1000;
        }
        .nav-links-container.active { transform: translateY(0); opacity: 1; pointer-events: auto; }
        .nav-links-container a { margin: 1rem 0; font-size: 1.1rem; }
        .nav-links-container #theme-toggle { margin: 1rem 0; }
        .full-screen-watch-display {
            flex-direction: column; min-height: auto; padding: 2rem 1rem; 
        }
        .watch-display-content, .watch-display-image {
            flex: 1 1 100%; text-align: center; padding: 1rem;
        }
        .watch-display-content .btn-discover-more, .watch-display-content .btn-add-to-cart-fs { align-self: center; }
        .watch-display-image {
            height: 60vh; min-height: 300px; max-height: 70vh; margin-top: 1rem; width: 100%;
            display: flex; align-items: stretch; justify-content: stretch; 
        }
         .watch-display-image img {
            width: 100%; height: 100%; object-fit: cover; object-position: center center; 
        }
    }
    @media (max-width: 480px) {
        header { padding: 1rem 1rem; flex-direction: row; }
        .logo { margin-bottom: 0; font-size: 1.8rem; }
        .watch-display-content .watch-display-name { font-size: 2.2rem; }
        .watch-display-content .watch-display-tagline { font-size: 1rem; }
        .watch-display-content .btn-discover-more, .watch-display-content .btn-add-to-cart-fs {
            font-size: 0.8rem; padding: 0.7rem 1.2rem;
        }
    }
    .animate-on-scroll {
        opacity: 0; transform: translateY(30px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }
    .animate-on-scroll.is-visible { opacity: 1; transform: translateY(0); }
    .full-screen-watch-display:hover .watch-display-image img {
      transform: scale(1.05);
    }
    /* Price styling */
    .price-display {
        background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
        color: #fff;
        padding: 0.6rem 1.2rem;
        border-radius: 18px;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 1rem;
        text-align: center;
        margin-bottom: 1.2rem;
        display: inline-block;
        box-shadow: 0 2px 8px rgba(191, 161, 74, 0.18);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        min-width: 110px;
    }
    .price-display::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
        transition: left 0.5s ease;
    }
    .price-display:hover::before {
        left: 100%;
    }
    .price-display:hover {
        transform: translateY(-2px) scale(1.01);
        box-shadow: 0 4px 16px rgba(191, 161, 74, 0.22);
    }
    .price-label {
        font-size: 0.8rem;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        margin-bottom: 0.1rem;
        font-weight: 500;
    }
    .price-amount {
        font-size: 1.2rem;
        font-weight: 700;
        text-shadow: 0 1px 2px rgba(0,0,0,0.08);
    }
  </style>
</head>
<body class="<?php echo isset($_COOKIE['theme']) ? $_COOKIE['theme'] : ''; ?>">

  <header>
    <a href="../Rest/index.php" class="logo">THE VAULT</a>
    <nav>
        <a href="../Rest/index.php">Home</a>
        <a href="../Rest/categorieen.php">Categorieën</a>
        <a href="../over-ons/over-ons.php">Over ons</a>
        <?php if (isLoggedIn()): ?>
            <a href="../auth/dashboard.php">Account</a> | <a href="../auth/mijn_biedingen.php">Mijn Biedingen</a> | <a href="../auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="../auth/login.php">Login</a> | <a href="../auth/register.php">Register</a>
        <?php endif; ?>
        <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
    </nav>
  </header>

  <section class="video-hero-section-jachten">
    <video autoplay loop muted playsinline>
      <source src="../Videos/yacht video.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
    <div class="video-hero-overlay-jachten"></div>
    <div class="hero-content-jachten">
      <p class="subtitle-jachten">DE COLLECTIE</p>
      <h1>Onze Jachten</h1>
      <a href="#jacht-collectie" class="btn-discover-jachten">ONTDEK DE COLLECTIE VAN 2025 ›</a>
    </div>
  </section>

  <section class="intro-text-section">
    <h2 class="intro-heading">Exclusieve Elegantie, Ongeëvenaarde Vrijheid</h2>
    <p class="intro-paragraph">
      Ontdek een zorgvuldig samengestelde selectie van 's werelds meest verfijnde jachten. 
      Bij The Vault verenigen we traditie met innovatie, en bieden we iconische modellen 
      die de essentie van luxe en prestaties op het water belichamen.
    </p>
  </section>

  <main class="content-wrapper" id="jacht-collectie" style="padding: 0; max-width: none;">
    <?php foreach ($jachten as $jacht): ?>
        <?php
          // Specific detail page for each yacht
          switch($jacht['id']) {
              case 1:
                  $detail_page = 'jacht-detail-sunseeker-manhattan-84.php';
                  break;
              case 2:
                  $detail_page = 'jacht-detail-tecnomar-lamborghini-63.php';
                  break;
              case 3:
                  $detail_page = 'jacht-detail-sunseeker-116-yacht.php';
                  break;
              case 4:
                  $detail_page = 'jacht-detail-mangusta-108.php';
                  break;
              case 5:
                  $detail_page = 'jacht-detail-ada-yacht-50z.php';
                  break;
              case 6:
                  $detail_page = 'jacht-detail-benetti-60.php';
                  break;
              default:
                  $detail_page = 'jacht-detail.php?id=' . $jacht['id'];
                  break;
          }
        ?>
        <section class="full-screen-watch-display animate-on-scroll">
            <div class="watch-display-content">
                <h2 class="watch-display-name"><?php echo htmlspecialchars(trim(explode('|', $jacht['naam'])[0])); ?></h2>
                <p class="watch-display-tagline"><?php echo htmlspecialchars(strlen($jacht['beschrijving']) > 120 ? substr($jacht['beschrijving'], 0, 120) . '...' : $jacht['beschrijving']); ?></p>
                <?php if (!empty($jacht['startprijs'])): ?>
                  <div class="price-display">
                    <div class="price-label">Prijs</div>
                    <div class="price-amount">€<?php echo number_format($jacht['startprijs'], 0, ',', '.'); ?></div>
                  </div>
                <?php endif; ?>
                <a href="<?php echo $detail_page; ?>" class="btn-discover-more">
                    Ontdek Meer <span class="arrow">&rarr;</span>
                </a>
                <a href="<?php echo $detail_page; ?>" class="btn-add-to-cart-fs">Nu Bieden</a>
            </div>
            <div class="watch-display-image">
                <img src="../<?php echo htmlspecialchars($jacht['afbeelding']); ?>" alt="<?php echo htmlspecialchars($jacht['naam']); ?>" />
            </div>
        </section>
    <?php endforeach; ?>
  </main>
  
  <footer>
    &copy; <?php echo date('Y'); ?> The Vault — Alle rechten voorbehouden.
  </footer>

  <script>
      const themeToggle = document.getElementById('theme-toggle');
      if (localStorage.getItem('theme') === 'dark') {
          document.body.classList.add('dark');
          themeToggle.textContent = '☀️';
      }
      themeToggle.addEventListener('click', () => {
          document.body.classList.toggle('dark');
          let theme = document.body.classList.contains('dark') ? 'dark' : 'light';
          localStorage.setItem('theme', theme);
          themeToggle.textContent = theme === 'dark' ? '☀️' : '🌙';
      });

      const navToggle = document.querySelector('.nav-toggle');
      const navLinksContainer = document.querySelector('.nav-links-container');
      if (navToggle) {
          navToggle.addEventListener('click', () => {
              navToggle.classList.toggle('active');
              navLinksContainer.classList.toggle('active');
          });
      }

      const scrollElements = document.querySelectorAll('.animate-on-scroll');
      const elementInView = (el, dividend = 1) => {
          const elementTop = el.getBoundingClientRect().top;
          return (elementTop <= (window.innerHeight || document.documentElement.clientHeight) / dividend);
      };
      const displayScrollElement = (element) => element.classList.add('is-visible');
      const handleScrollAnimation = () => {
          scrollElements.forEach((el) => {
              if (elementInView(el, 1.25)) { displayScrollElement(el); }
          })
      };
      if (scrollElements.length > 0) {
          window.addEventListener('scroll', handleScrollAnimation);
          handleScrollAnimation(); // Run on page load
      }
  </script>

</body>
</html>
