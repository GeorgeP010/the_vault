<?php require_once '../assets/includes/config.php'; ?>

<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>The Vault - Categorieën</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    /* Root kleuren voor licht en donker */
    :root {
      --bg-light: #f8f9fa;
      --bg-dark: #121212;
      --text-light: #111;
      --text-dark: #eee;
      --accent-light: #bfa14a;
      --accent-dark: #d4af37;
      --accent-hover-light: #9a7f36;
      --accent-hover-dark: #a5820a;
      --card-bg-light: #fff;
      --card-bg-dark: #1f1f1f;
      --border-light: #e9ecef;
      --border-dark: #333;
      --header-bg-light: #fff;
      --header-bg-dark: #1c1c1c;
      --header-border-light: #e0e0e0;
      --header-border-dark: #333;
      --footer-bg-light: #111;
      --footer-bg-dark: #1c1c1c;
      --footer-text-light: #ccc;
      --footer-text-dark: #ccc;
    }

    /* Algemene reset en body styling */
    html, body {
      margin: 0; padding: 0;
      height: 100%;
      font-family: 'Montserrat', sans-serif;
      background-color: var(--bg-color);
      color: var(--text-color);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      transition: background-color 0.4s ease, color 0.4s ease;
    }

    body:not(.dark) {
      --bg-color: var(--bg-light);
      --text-color: var(--text-light);
      --accent-color: var(--accent-light);
      --accent-hover: var(--accent-hover-light);
      --card-bg: var(--card-bg-light);
      --header-bg: var(--header-bg-light);
      --header-border: var(--header-border-light);
      --footer-bg: var(--footer-bg-light);
      --footer-text: var(--footer-text-light);
    }

    body.dark {
      --bg-color: var(--bg-dark);
      --text-color: var(--text-dark);
      --accent-color: var(--accent-dark);
      --accent-hover: var(--accent-hover-dark);
      --card-bg: var(--card-bg-dark);
      --header-bg: var(--header-bg-dark);
      --header-border: var(--header-border-dark);
      --footer-bg: var(--footer-bg-dark);
      --footer-text: var(--footer-text-dark);
    }

    /* Header navbar */
    header {
      position: sticky;
      top: 0;
      z-index: 9999;
      background-color: var(--header-bg);
      border-bottom: 1px solid var(--header-border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1.5rem 4rem;
      transition: background-color 0.4s ease, border-color 0.4s ease;
    }

    /* Logo styling */
    .logo {
      font-family: 'Didot', serif;
      font-size: 2.5rem;
      font-weight: 700;
      letter-spacing: 0.2em;
      color: inherit;
      user-select: none;
      text-transform: uppercase;
      cursor: default;
      transition: color 0.4s ease;
      text-decoration: none;
    }

    /* Navbar links */
    nav a {
      color: inherit;
      text-decoration: none;
      font-weight: 500;
      margin-left: 3rem;
      font-size: 1rem;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      position: relative;
      transition: color 0.3s ease;
    }

    /* Link hover underline */
    nav a::after {
      content: '';
      position: absolute;
      width: 0%;
      height: 2px;
      bottom: -4px;
      left: 0;
      background-color: var(--accent-color);
      transition: width 0.3s ease;
    }
    nav a:hover::after {
      width: 100%;
    }

    /* Hover kleur link */
    nav a:hover {
      color: var(--accent-hover);
    }

    /* Dark mode toggle knop */
    #theme-toggle {
      background: none;
      border: 1px solid currentColor;
      color: inherit;
      padding: 0.5rem 0.8rem;
      margin-left: 3rem;
      font-size: 1rem;
      cursor: pointer;
      border-radius: 5px;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      transition: background-color 0.3s ease, color 0.3s ease;
      user-select: none;
    }
    #theme-toggle:hover {
      background-color: var(--accent-color);
      color: var(--bg-color);
      border-color: var(--accent-color);
    }

    /* Main content wrapper: flex-grow zodat footer onderaan blijft */
    main.content-wrapper {
      flex-grow: 1;
      max-width: 1200px;
      width: 100%;
      margin: 5rem auto 7rem;
      padding: 0 2rem;
      display: flex;
      flex-direction: column;
    }

    /* Header sectie binnen main */
    .category-header {
      text-align: center;
      margin-bottom: 4rem;
      padding: 3rem 0;
      background: linear-gradient(135deg, var(--bg-color) 0%, rgba(191, 161, 74, 0.05) 100%);
      border-radius: 20px;
      position: relative;
      overflow: hidden;
    }

    .category-header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, transparent 30%, rgba(191, 161, 74, 0.03) 50%, transparent 70%);
      animation: shimmer 3s ease-in-out infinite;
    }

    @keyframes shimmer {
      0%, 100% { transform: translateX(-100%); }
      50% { transform: translateX(100%); }
    }

    .category-heading {
      font-family: 'Didot', serif;
      font-size: 3.5rem;
      font-weight: 700;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--accent-color);
      margin-bottom: 1rem;
      position: relative;
      z-index: 1;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 1s ease forwards 0.3s;
    }

    .category-subtitle {
      font-size: 1.2rem;
      color: var(--text-color);
      opacity: 0.8;
      position: relative;
      z-index: 1;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 1s ease forwards 0.5s;
    }

    /* Grid voor categorieën */
    .categories {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 3rem;
      margin-top: 2rem;
    }

    /* Category card styling */
    .category-card {
      background: linear-gradient(135deg, var(--card-bg) 0%, rgba(191, 161, 74, 0.02) 100%);
      border: 2px solid transparent;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      cursor: pointer;
      display: flex;
      flex-direction: column;
      color: inherit;
      text-decoration: none;
      transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      opacity: 0;
      transform: translateY(40px);
      animation: fadeInUp 0.8s ease forwards;
    }

    .category-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
      opacity: 0;
      transition: opacity 0.3s ease;
      z-index: -1;
    }

    .category-card:hover {
      transform: translateY(-15px) scale(1.03);
      box-shadow: 0 25px 50px rgba(0,0,0,0.2), 0 15px 30px rgba(191, 161, 74, 0.15);
      border-color: var(--accent-color);
      text-decoration: none;
      color: inherit;
    }

    .category-card:hover::before {
      opacity: 0.05;
    }

    /* Category image container */
    .category-image-container {
      position: relative;
      overflow: hidden;
      height: 220px;
    }

    /* Category image */
    .category-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .category-card:hover .category-image {
      transform: scale(1.1);
    }

    /* Category overlay */
    .category-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.3) 100%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .category-card:hover .category-overlay {
      opacity: 1;
    }

    /* Category icon */
    .category-icon {
      position: absolute;
      top: 1rem;
      right: 1rem;
      font-size: 2rem;
      color: var(--accent-color);
      background: rgba(255,255,255,0.9);
      border-radius: 50%;
      width: 50px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      z-index: 2;
    }

    .category-card:hover .category-icon {
      transform: scale(1.1) rotate(5deg);
      background: var(--accent-color);
      color: white;
    }

    /* Category content */
    .category-content {
      padding: 2rem;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      position: relative;
    }

    .category-title {
      font-family: 'Didot', serif;
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 1rem;
      color: var(--accent-color);
      transition: all 0.3s ease;
      position: relative;
    }

    .category-title::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--accent-color);
      transition: width 0.3s ease;
    }

    .category-card:hover .category-title::after {
      width: 100%;
    }

    .category-description {
      color: var(--text-color);
      line-height: 1.7;
      margin-bottom: 1.5rem;
      flex-grow: 1;
      transition: all 0.3s ease;
      opacity: 0.8;
    }

    .category-card:hover .category-description {
      opacity: 1;
    }

    .category-link {
      color: var(--accent-color);
      text-decoration: none;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      position: relative;
    }

    .category-link::after {
      content: '→';
      transition: transform 0.3s ease;
    }

    .category-card:hover .category-link::after {
      transform: translateX(5px);
    }

    .category-link:hover {
      color: var(--accent-hover);
      text-decoration: none;
    }

    /* Category stats */
    .category-stats {
      display: flex;
      justify-content: space-between;
      margin-top: 1rem;
      padding-top: 1rem;
      border-top: 1px solid rgba(191, 161, 74, 0.2);
      font-size: 0.85rem;
      color: var(--text-color);
      opacity: 0.7;
    }

    .stat-item {
      display: flex;
      align-items: center;
      gap: 0.3rem;
    }

    .stat-icon {
      font-size: 0.8rem;
      color: var(--accent-color);
    }

    /* Footer */
    footer {
      background-color: var(--footer-bg);
      color: var(--footer-text);
      text-align: center;
      padding: 2rem 1rem;
      margin-top: auto;
    }

    /* Responsive design */
    @media (max-width: 768px) {
      header {
        padding: 1rem 2rem;
      }
      .logo {
        font-size: 2rem;
      }
      nav a {
        margin-left: 1.5rem;
        font-size: 0.9rem;
      }
      #theme-toggle {
        margin-left: 1.5rem;
        font-size: 0.9rem;
        padding: 0.4rem 0.6rem;
      }
      .category-heading {
        font-size: 2.5rem;
      }
      .category-subtitle {
        font-size: 1rem;
      }
      .categories {
        grid-template-columns: 1fr;
        gap: 2rem;
      }
      .category-image-container {
        height: 180px;
      }
      .category-content {
        padding: 1.5rem;
      }
      .category-title {
        font-size: 1.5rem;
      }
      .category-stats {
        flex-direction: column;
        gap: 0.5rem;
      }
      main.content-wrapper {
        margin: 3rem auto 5rem;
        padding: 0 1rem;
      }
      .category-header {
        padding: 2rem 1rem;
        margin-bottom: 2rem;
      }
    }

    @media (max-width: 480px) {
      .category-heading {
        font-size: 2rem;
      }
      .category-subtitle {
        font-size: 0.9rem;
      }
      .category-image-container {
        height: 150px;
      }
      .category-content {
        padding: 1rem;
      }
      .category-title {
        font-size: 1.3rem;
      }
      .category-description {
        font-size: 0.9rem;
      }
      .category-icon {
        width: 40px;
        height: 40px;
        font-size: 1.5rem;
      }
    }

    /* Enhanced animations */
    .category-card:nth-child(1) { animation-delay: 0.2s; }
    .category-card:nth-child(2) { animation-delay: 0.4s; }
    .category-card:nth-child(3) { animation-delay: 0.6s; }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Hover effects for better interactivity */
    .category-card:active {
      transform: translateY(-10px) scale(1.02);
    }

    /* Smooth scrolling */
    html {
      scroll-behavior: smooth;
    }

    /* Focus states for accessibility */
    .category-card:focus {
      outline: 2px solid var(--accent-color);
      outline-offset: 2px;
    }

    /* Loading animation for images */
    .category-image {
      opacity: 0;
      animation: imageLoad 0.5s ease forwards;
    }

    @keyframes imageLoad {
      to {
        opacity: 1;
      }
    }
  </style>
</head>
<body>

<header>
  <a href="index.php" class="logo">THE VAULT</a>
  <nav>
    <a href="index.php">Home</a>
    <a href="categorieen.php">Categorieën</a>
    <a href="../over-ons/over-ons.php">Over ons</a>
    <?php if (isLoggedIn()): ?>
      <a href="../auth/dashboard.php">Account</a> | <a href="../auth/mijn_biedingen.php">Mijn Biedingen</a> | <a href="../auth/logout.php">Logout</a>
    <?php else: ?>
      <a href="../auth/login.php">Login</a> | <a href="../auth/register.php">Register</a>
    <?php endif; ?>
    <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
  </nav>
</header>

<main class="content-wrapper">
  <div class="category-header">
    <h1 class="category-heading">Onze Categorieën</h1>
    <p class="category-subtitle">Bekijk onze mooie collectie van luxe items</p>
  </div>

  <div class="categories">
    <!-- Jachten -->
    <a href="../jachten/jachten.php" class="category-card" id="jachten">
      <div class="category-image-container">
        <img src="../images1/yacht.jpg" alt="Jachten" class="category-image">
        <div class="category-overlay"></div>
        <div class="category-icon">⛵</div>
      </div>
      <div class="category-content">
        <h3 class="category-title">Jachten</h3>
        <p class="category-description">Mooie en luxueuze jachten van over de hele wereld. Van grote superyachten tot snelle speedboten.</p>
        <span class="category-link">Bekijk Jachten</span>
        <div class="category-stats">
          <div class="stat-item">
            <span class="stat-icon">🏆</span>
            <span>6 Items</span>
          </div>
          <div class="stat-item">
            <span class="stat-icon">💰</span>
            <span>Vanaf €2M</span>
          </div>
        </div>
      </div>
    </a>

    <!-- Horloges -->
    <a href="../horloge/horloges.php" class="category-card" id="horloges">
      <div class="category-image-container">
        <img src="../images/Watch4.jpg" alt="Horloges" class="category-image">
        <div class="category-overlay"></div>
        <div class="category-icon">⌚</div>
      </div>
      <div class="category-content">
        <h3 class="category-title">Horloges</h3>
        <p class="category-description">Elegante en dure horloges van bekende merken. Van klassieke stijl tot moderne design.</p>
        <span class="category-link">Bekijk Horloges</span>
        <div class="category-stats">
          <div class="stat-item">
            <span class="stat-icon">🏆</span>
            <span>5 Items</span>
          </div>
          <div class="stat-item">
            <span class="stat-icon">💰</span>
            <span>Vanaf €15K</span>
          </div>
        </div>
      </div>
    </a>

    <!-- Auto's -->
    <a href="../auto's/autos.php" class="category-card" id="autos">
      <div class="category-image-container">
        <img src="../images/auto's/Main.jpg" alt="Auto's" class="category-image">
        <div class="category-overlay"></div>
        <div class="category-icon">🚗</div>
      </div>
      <div class="category-content">
        <h3 class="category-title">Auto's</h3>
        <p class="category-description">Snelle en luxueuze auto's van topmerken. Van sportwagens tot hypercars.</p>
        <span class="category-link">Bekijk Auto's</span>
        <div class="category-stats">
          <div class="stat-item">
            <span class="stat-icon">🏆</span>
            <span>3 Items</span>
          </div>
          <div class="stat-item">
            <span class="stat-icon">💰</span>
            <span>Vanaf €200K</span>
          </div>
        </div>
      </div>
    </a>
  </div>
</main>

<footer>
  <p>&copy; 2025 The Vault — Alle rechten voorbehouden.</p>
</footer>

<script>
  // Theme toggle functionality
  const themeToggle = document.getElementById('theme-toggle');
  const body = document.body;
  
  // Check for saved theme preference
  if (localStorage.getItem('theme') === 'dark') {
    body.classList.add('dark');
    themeToggle.textContent = '☀️';
  }
  
  themeToggle.addEventListener('click', () => {
    body.classList.toggle('dark');
    const theme = body.classList.contains('dark') ? 'dark' : 'light';
    localStorage.setItem('theme', theme);
    themeToggle.textContent = theme === 'dark' ? '☀️' : '🌙';
  });
</script>

</body>
</html>
