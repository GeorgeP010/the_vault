<?php
// tissot-detail.php
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>The Vault - Tissot PRX</title>
  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    :root {
      --bg-light: #f8f9fa; --bg-dark: #121212; --text-light: #111; --text-dark: #eee;
      --accent-light: #bfa14a; --accent-dark: #d4af37; --accent-hover-light: #9a7f36; --accent-hover-dark: #a5820a;
      --card-bg-light: #fff; --card-bg-dark: #1f1f1f; --border-light: #e9ecef; --border-dark: #333;
      --header-bg-light: #fff; --header-bg-dark: #1c1c1c; --header-border-light: #e0e0e0; --header-border-dark: #333;
      --footer-bg-light: #111; --footer-bg-dark: #1c1c1c; --footer-text-light: #ccc; --footer-text-dark: #ccc;
    }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Montserrat', sans-serif; background-color: var(--bg-color); color: var(--text-color);
      margin: 0; padding: 0; transition: background-color 0.5s ease, color 0.5s ease;
      display: flex; flex-direction: column; min-height: 100vh;
    }
    body:not(.dark) {
      --bg-color: var(--bg-light); --text-color: var(--text-light); --accent-color: var(--accent-light);
      --accent-hover: var(--accent-hover-light); --header-bg: var(--header-bg-light); --header-border: var(--header-border-light);
      --footer-bg: var(--footer-bg-light); --footer-text: var(--footer-text-light); --card-bg: var(--card-bg-light);
      --card-border: var(--border-light); --button-primary-bg: var(--accent-light); --button-primary-text: #fff;
      --button-primary-hover-bg: var(--accent-hover-light);
    }
    body.dark {
      --bg-color: #121212;
      --text-color: #eee;
      --accent-color: #d4af37;
      --accent-hover: #a5820a;
      --header-bg: #1c1c1c;
      --header-border: #333;
      --footer-bg: #1c1c1c;
      --footer-text: #ccc;
      --card-bg: #1f1f1f;
      --card-border: #333;
      --button-primary-bg: var(--accent-color);
      --button-primary-text: #121212;
      --button-primary-hover-bg: var(--accent-hover);
    }
    main.content-wrapper { flex-grow: 1; padding-top: 2rem; }
    header {
      display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 4rem;
      background-color: var(--header-bg); border-bottom: 1px solid var(--header-border);
      position: sticky; top: 0; z-index: 1000; transition: background-color 0.5s ease, border-color 0.5s ease;
    }
    .logo, a.logo {
      font-family: 'Didot', serif; font-size: 2.5rem; font-weight: 700; letter-spacing: 0.2em;
      color: inherit; user-select: none; text-transform: uppercase; text-decoration: none;
    }
    nav a {
      color: inherit; text-decoration: none; font-weight: 500; margin-left: 3rem; font-size: 1rem;
      text-transform: uppercase; letter-spacing: 0.1em; position: relative; transition: color 0.3s ease;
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
    #theme-toggle:hover { background-color: var(--accent-color); color: var(--button-primary-text); border-color: var(--accent-color); }
    .nav-toggle { display: none; }
    .hamburger { display: block; position: relative; width: 25px; height: 3px; background-color: var(--text-color); }
    .nav-links-container { display: flex; align-items: center; }
    .watch-detail-container { max-width: 1200px; margin: 2rem auto; padding: 2rem; background-color: var(--card-bg); border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
    .watch-detail-grid { display: grid; grid-template-columns: 1fr; gap: 2rem; }
    .watch-name-hero { font-family: 'Didot', serif; font-size: 3.5rem; color: var(--text-color); text-align: center; margin-bottom: 2rem; }
    .watch-primary-image { max-width: 100%; max-height: 500px; height: auto; object-fit: contain; border-radius: 8px; border: 1px solid var(--card-border); }
    .watch-description { font-size: 1.1rem; line-height: 1.7; margin-bottom: 2rem; }
    .watch-specs-table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
    .watch-specs-table th, .watch-specs-table td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid var(--card-border); }
    .watch-price { font-family: 'Montserrat', sans-serif; font-size: 2rem; font-weight: bold; color: var(--accent-color); margin-bottom: 1.5rem; text-align: right; }
    @media (min-width: 768px) {
      .watch-detail-grid { grid-template-columns: repeat(2, 1fr); align-items: flex-start; }
      .watch-image-column { position: sticky; top: calc(1.5rem + 70px); }
      .watch-name-hero { text-align: left; }
    }
    @media (max-width: 768px) {
      .nav-toggle { display: block; }
      .nav-links-container { position: absolute; top: 100%; left: 0; right: 0; background-color: var(--header-bg); flex-direction: column; transform: translateY(-150%); transition: transform 0.3s ease-in-out; }
      .nav-links-container.active { transform: translateY(0); }
      .nav-links-container a { margin: 1rem 0; font-size: 1.1rem; }
      .nav-links-container #theme-toggle { margin: 1rem 0; }
      .watch-name-hero { font-size: 2.2rem; text-align: center; }
      .watch-price { text-align: center; }
    }
    @media (max-width: 480px) {
      header { padding: 1rem 1rem; flex-direction: row; }
      .logo { margin-bottom: 0; font-size: 1.8rem; }
      .watch-detail-container { padding: 1rem; margin: 1rem auto; }
      .watch-name-hero { font-size: 2rem; }
      .watch-specs-table th, .watch-specs-table td { padding: 0.5rem; }
    }
    .breadcrumb-nav {
      padding: 1rem 1.5rem; margin-bottom: 0; font-size: 0.9rem; background-color: var(--card-bg); border-bottom: 1px solid var(--card-border);
    }
    body.dark .breadcrumb-nav { background-color: var(--header-bg-dark); }
    .breadcrumb-nav .breadcrumb { list-style: none; padding: 0; margin: 0; display: flex; }
    .breadcrumb-nav .breadcrumb-item a { color: var(--accent-color); text-decoration: none; }
    .breadcrumb-nav .breadcrumb-item.active { color: var(--text-color); opacity: 0.7; }
    .breadcrumb-nav .breadcrumb-item + .breadcrumb-item::before { content: "/"; padding: 0 0.5rem; color: var(--text-color); opacity: 0.5; }
    @media (max-width: 767px) { .breadcrumb-nav { padding: 0.75rem 1rem; } }
    .btn-add-to-cart-detail {
      font-family: 'Montserrat', sans-serif;
      background-color: var(--button-primary-bg);
      color: var(--button-primary-text);
      border: none;
      padding: 1rem 2rem;
      font-size: 1rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
      text-decoration: none;
      display: block;
      width: 100%;
      text-align: center;
    }
    .btn-add-to-cart-detail:hover {
      background-color: var(--button-primary-hover-bg);
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
    body.dark .btn-add-to-cart-detail {
      color: #121212;
    }
    .btn-bid {
      font-family: 'Montserrat', sans-serif;
      background-color: var(--button-primary-bg);
      color: var(--button-primary-text);
      border: none;
      padding: 1rem 2rem;
      font-size: 1rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
      text-decoration: none;
      display: block;
      width: 100%;
      text-align: center;
    }
    .btn-bid:hover {
      background-color: var(--accent-hover);
      transform: translateY(-2px);
    }
  </style>
</head>
<body>

<header>
  <a href="../Rest/index.php" class="logo">THE VAULT</a>
  <nav>
      <a href="../Rest/index.php">Home</a>
      <a href="../Rest/categorieen.php">Categorieën</a>
      <a href="../over-ons/over-ons.php">Over ons</a>
      <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
          <a href="../auth/dashboard.php">Account</a> | <a href="../auth/mijn_biedingen.php">Mijn Biedingen</a> | <a href="../auth/logout.php">Logout</a>
      <?php else: ?>
          <a href="../auth/login.php">Login</a> | <a href="../auth/register.php">Register</a>
      <?php endif; ?>
      <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
  </nav>
</header>

<nav aria-label="breadcrumb" class="breadcrumb-nav">
  <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="../Rest/index.php">Home</a></li>
      <li class="breadcrumb-item"><a href="./horloges.php">Horloges</a></li>
      <li class="breadcrumb-item active" aria-current="page">Tissot PRX</li>
  </ol>
</nav>

<main class="content-wrapper">
  <div class="watch-detail-container">
      <h1 class="watch-name-hero">Tissot PRX</h1>
      <div class="watch-detail-grid">
          <div class="watch-image-column">
              <img src="../images/horloge1.jpg" alt="Tissot PRX" class="watch-primary-image">
          </div>
          <div class="watch-info-column">
              <p class="watch-description">
                  De Tissot PRX is een moderne klassieker met een retro jaren '70 design, een geïntegreerde stalen band en een slank profiel. Perfect voor wie houdt van tijdloze elegantie en Zwitserse precisie.
              </p>
              <h3>Specificaties</h3>
              <table class="watch-specs-table">
                  <tbody>
                      <tr><th>Model:</th><td>PRX Powermatic 80</td></tr>
                      <tr><th>Referentie:</th><td>T137.407.11.041.00</td></tr>
                      <tr><th>Uurwerk:</th><td>Automatisch, Powermatic 80</td></tr>
                      <tr><th>Materiaal:</th><td>Edelstaal</td></tr>
                      <tr><th>Diameter:</th><td>40 mm</td></tr>
                      <tr><th>Waterdichtheid:</th><td>100 meter</td></tr>
                      <tr><th>Gangreserve:</th><td>80 uur</td></tr>
                      <tr><th>Band:</th><td>Geïntegreerde stalen band</td></tr>
                  </tbody>
              </table>
              <p class="watch-price">Vanaf: <strong>&euro; 750,-</strong></p>
              <a href="#bieden" class="btn-add-to-cart-detail">Bieding doen</a>
          </div>
      </div>
  </div>

  <!-- Biedsectie: Bootstrap Card-stijl, gelijk aan relic-detail.php -->
  <section id="bieden" class="watch-bidding-section-v5" style="max-width:1200px;margin:2.5rem auto 2.5rem auto;">
    <div class="card bidding-card-luxury">
      <div class="card-body" style="padding:0;">
        <h3 class="card-title" style="font-family:'Didot',serif;font-size:2.2rem;margin-bottom:1.2rem;letter-spacing:0.04em;">Plaats een Bod</h3>
        <!-- Alerts -->
        <?php if (!empty($error_message)): ?>
          <div class="alert alert-danger" style="font-size:1.1rem;border-radius:8px;"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <?php if (!empty($success_message)): ?>
          <div class="alert alert-success" style="font-size:1.1rem;border-radius:8px;"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <!-- Biedinfo -->
        <div class="row mb-4" style="gap:0.5rem;">
          <div class="col-6">
            <span class="fw-semibold" style="font-size:1.1rem;">Huidig Hoogste Bod</span><br>
            <span class="fs-4" id="currentHighestBidV5" style="color:var(--accent-color);font-weight:700;">&euro;<?php echo number_format($hoogste_bod, 0, ',', '.'); ?></span>
          </div>
          <div class="col-6">
            <span class="fw-semibold" style="font-size:1.1rem;">Minimale Bodverhoging</span><br>
            <span class="fs-4" style="color:var(--accent-color);font-weight:700;">&euro;50</span>
          </div>
        </div>
        <!-- Biedhistorie -->
        <div class="mb-4">
          <h5 style="font-size:1.15rem;font-weight:600;margin-bottom:0.7rem;">Recente Biedingen</h5>
          <?php if (count($bids) > 0): ?>
            <ul class="list-group mb-2" style="border-radius:10px;overflow:hidden;">
              <?php foreach ($bids as $bid): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center" style="background:rgba(255,255,255,0.07);color:var(--text-color);font-size:1.08rem;padding:0.7rem 1.1rem;">
                  <span><strong><?php echo htmlspecialchars($bid['naam']); ?></strong> — &euro;<?php echo number_format($bid['bedrag'], 0, ',', '.'); ?></span>
                  <span style="font-size:0.97em;opacity:0.7;">
                    <?php echo date('d-m-Y H:i', strtotime($bid['datum'])); ?>
                  </span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <div style="background:rgba(255,255,255,0.08);color:var(--text-color);padding:1rem 1.2rem;border-radius:10px;font-size:1.08rem;max-width:400px;">
              Er zijn nog geen biedingen geplaatst. Wees de eerste!
            </div>
          <?php endif; ?>
        </div>
        <!-- Biedformulier -->
        <?php if (isLoggedIn()): ?>
          <form class="bidding-form-v5" id="placeBidFormV5" method="POST" action="" style="margin-bottom:0;">
            <div class="mb-3">
              <label for="bidAmountV5" class="form-label" style="font-size:1.08rem;font-weight:500;">Uw bod (&euro;):</label>
              <input type="number" id="bidAmountV5" name="bidAmount" class="form-control" placeholder="Voer uw bod in" required min="<?php echo $hoogste_bod + 50; ?>" style="font-size:1.2rem;padding:0.8rem 1.1rem;border-radius:10px;border:1.5px solid var(--accent-color);color:var(--text-color);background:var(--card-bg);">
            </div>
            <button type="submit" class="btn-bid">Doe een bod</button>
          </form>
        <?php else: ?>
          <div style="background:rgba(255,255,255,0.08);color:var(--text-color);padding:1rem 1.2rem;border-radius:10px;font-size:1.08rem;max-width:400px;margin-top:1rem;">
            U moet ingelogd zijn om een bod te kunnen plaatsen. <a href="../login.php" style="color:var(--accent-color);text-decoration:underline;">Log hier in</a> of <a href="../register.php" style="color:var(--accent-color);text-decoration:underline;">maak een account aan</a>.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<footer>
  &copy; 2025 The Vault — Alle rechten voorbehouden.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Dark Mode Toggle Script (copied from horloges.html)
  const themeToggle = document.getElementById('theme-toggle');
  const currentTheme = localStorage.getItem('theme');

  if (currentTheme) {
    document.body.classList.add(currentTheme);
    if (currentTheme === 'dark') {
        themeToggle.textContent = '☀️'; 
    } else {
        themeToggle.textContent = '🌙';
    }
  } else {
    themeToggle.textContent = '🌙';
  }

  themeToggle.addEventListener('click', () => {
    document.body.classList.toggle('dark');
    let theme = 'light';
    if (document.body.classList.contains('dark')) {
      theme = 'dark';
      themeToggle.textContent = '☀️'; 
    } else {
      themeToggle.textContent = '🌙'; 
    }
    localStorage.setItem('theme', theme);
  });

  // Hamburger Menu Toggle Script (copied from horloges.html)
  const navToggle = document.querySelector('.nav-toggle');
  const navLinksContainer = document.querySelector('.nav-links-container');

  if (navToggle && navLinksContainer) {
    navToggle.addEventListener('click', () => {
      navToggle.classList.toggle('active');
      navLinksContainer.classList.toggle('active');
    });
  }
</script>

</body>
</html> 