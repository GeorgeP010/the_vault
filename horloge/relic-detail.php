<?php require_once '../assets/includes/config.php'; ?>
<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- Database Connection & Data Fetching ---
$horloge_id = 1; // Uniek ID voor Relic, pas aan per detailpagina
$bids = [];
$hoogste_bod = 0;
$error_message = '';
$success_message = '';

try {
    // Connectie voor biedingen
    $pdo = new PDO('sqlite:' . __DIR__ . '/../database/horloge_biedingen.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->prepare("SELECT MAX(bedrag) as hoogste_bod FROM horloge_biedingen WHERE horloge_id = ?");
    $stmt->execute([$horloge_id]);
    $hoogste_bod = $stmt->fetchColumn() ?: 1000;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bidAmount'])) {
        if (!isLoggedIn()) {
            $error_message = "U moet ingelogd zijn om een bod te kunnen plaatsen. <a href='../login.php'>Log hier in</a>.";
        } else {
            $bid = filter_input(INPUT_POST, 'bidAmount', FILTER_VALIDATE_FLOAT);
            $min_bid = $hoogste_bod + 50;
            if ($bid && $bid >= $min_bid) {
                $insert = $pdo->prepare("INSERT INTO horloge_biedingen (horloge_id, user_id, bedrag, datum) VALUES (?, ?, ?, datetime('now'))");
                $insert->execute([$horloge_id, $_SESSION['user_id'], $bid]);
                $success_message = "Bod succesvol geplaatst!";
                header("Location: " . $_SERVER['REQUEST_URI']);
                exit;
            } else {
                $error_message = "Uw bod moet minimaal &euro;" . number_format($min_bid, 0, ',', '.') . " zijn.";
            }
        }
    }
    $stmt = $pdo->prepare("SELECT b.bedrag, b.datum, b.user_id FROM horloge_biedingen b WHERE b.horloge_id = ? ORDER BY b.datum DESC LIMIT 5");
    $stmt->execute([$horloge_id]);
    $bids = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Tweede connectie voor gebruikersnamen
    if (!empty($bids)) {
        $pdo_users = new PDO('sqlite:' . __DIR__ . '/../database/vault_users.db');
        $pdo_users->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        foreach ($bids as &$bid) {
            $stmt_user = $pdo_users->prepare('SELECT naam FROM users WHERE id = ?');
            $stmt_user->execute([$bid['user_id']]);
            $bid['naam'] = $stmt_user->fetchColumn() ?: 'Onbekend';
        }
        unset($bid);
    }
} catch (PDOException $e) {
    $error_message = "Databasefout: " . htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>The Vault - Relic Details</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    /* Copied from horloges.html - CSS custom properties */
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
    html {
      height: 100%;
      scroll-behavior: smooth;
    }
    body {
      font-family: 'Montserrat', sans-serif;
      background-color: var(--bg-color);
      color: var(--text-color);
      margin: 0;
      padding: 0;
      transition: background-color 0.5s ease, color 0.5s ease;
      display: flex; 
      flex-direction: column; 
      min-height: 100vh;
    }

    main.content-wrapper {
      flex-grow: 1;
      padding-top: 2rem; /* Add some space below sticky header */
    }

    header { /* Copied from horloges.html */
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1.5rem 4rem;
      background-color: var(--header-bg);
      border-bottom: 1px solid var(--header-border);
      position: sticky;
      top: 0;
      z-index: 1000;
      transition: background-color 0.5s ease, border-color 0.5s ease;
    }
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
    }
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
    nav a.logo, .logo {
      /* Specifiek voor logo: geen underline, geen hoverkleur */
      font-weight: 700;
      margin-left: 0;
      pointer-events: auto;
      text-decoration: none;
      position: static;
      /* geen ::after, geen hoverkleur */
    }
    /* Link hover underline, maar niet voor logo */
    nav a:not(.logo)::after {
      content: '';
      position: absolute;
      width: 0%;
      height: 2px;
      bottom: -4px;
      left: 0;
      background-color: var(--accent-light);
      transition: width 0.3s ease;
    }
    nav a:not(.logo):hover::after {
      width: 100%;
    }
    body.dark nav a:not(.logo)::after {
      background-color: var(--accent-dark);
    }
    /* Hover kleur link, maar niet voor logo */
    nav a:not(.logo):hover {
      color: var(--accent-light);
    }
    body.dark nav a:not(.logo):hover {
      color: var(--accent-dark);
    }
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
      background-color: var(--accent-light);
      color: var(--bg-light);
      border-color: var(--accent-light);
    }
    body.dark #theme-toggle:hover {
      background-color: var(--accent-dark);
      color: var(--bg-dark);
      border-color: var(--accent-dark);
    }
    .nav-toggle {
        display: none; 
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 0.5rem;
        z-index: 1001;
    }
    .hamburger {
        display: block;
        position: relative;
        width: 25px;
        height: 3px;
        background-color: var(--text-color);
        transition: all 0.3s ease-in-out;
    }
    .hamburger::before,
    .hamburger::after {
        content: '';
        position: absolute;
        left: 0;
        width: 100%;
        height: 3px;
        background-color: var(--text-color);
        transition: all 0.3s ease-in-out;
    }
    .hamburger::before {
        top: -8px;
    }
    .hamburger::after {
        bottom: -8px;
    }
    .nav-toggle.active .hamburger {
        background-color: transparent;
    }
    .nav-toggle.active .hamburger::before {
        transform: translateY(8px) rotate(45deg);
    }
    .nav-toggle.active .hamburger::after {
        transform: translateY(-8px) rotate(-45deg);
    }
    .nav-links-container {
        display: flex;
        align-items: center;
    }

    /* Watch Detail Page Specific Styles */
    .watch-detail-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 2rem;
        background-color: var(--card-bg);
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    body.dark .watch-detail-container {
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .watch-detail-grid {
        display: grid;
        grid-template-columns: 1fr; /* Single column for mobile */
        gap: 2rem;
    }

    .watch-name-hero {
        font-family: 'Didot', serif;
        font-size: 3.5rem;
        color: var(--text-color);
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .watch-primary-image-container {
        text-align: center;
        margin-bottom: 1rem;
    }
    .watch-primary-image {
        max-width: 100%;
        max-height: 500px;
        height: auto;
        object-fit: contain;
        border-radius: 8px;
        border: 1px solid var(--card-border);
    }

    .watch-description {
        font-size: 1.1rem;
        line-height: 1.7;
        margin-bottom: 2rem;
        color: var(--text-color);
        opacity: 0.9;
    }

    .watch-specs-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 2rem;
    }
    .watch-specs-table th, .watch-specs-table td {
        padding: 0.75rem 1rem;
        text-align: left;
        border-bottom: 1px solid var(--card-border);
    }
    .watch-specs-table th {
        font-weight: 700;
        width: 30%;
        color: var(--text-color);
    }
    .watch-specs-table td {
        color: var(--text-color);
        opacity: 0.85;
    }
    body.dark .watch-specs-table td {
        opacity: 1;
    }

    .watch-price {
        font-family: 'Montserrat', sans-serif;
        font-size: 2rem;
        font-weight: bold;
        color: var(--accent-color);
        margin-bottom: 1.5rem;
        text-align: right;
    }

    .btn-discover-more {
      font-size: 1.3rem;
      font-weight: bold;
      color: var(--accent-color) !important;
      background: none;
      border: none;
      text-decoration: underline;
      padding: 0.5rem 0;
      transition: color 0.3s ease;
    }
    .btn-discover-more:hover {
      color: var(--accent-hover) !important;
      text-decoration: underline;
    }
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
      display: block; /* Make it full width in its container */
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

    footer { /* Copied from horloges.html */
      background-color: var(--footer-bg);
      color: var(--footer-text);
      text-align: center;
      padding: 2rem 1rem;
      font-size: 0.9rem;
      letter-spacing: 0.05em;
      user-select: none;
      transition: background-color 0.5s ease, color 0.5s ease;
      border-top: 1px solid transparent; 
    }
    body.dark footer {
        border-top: 1px solid var(--header-border); 
    }

    /* Responsive adjustments */
    @media (min-width: 768px) {
        .watch-detail-grid {
             /* Two columns for larger screens: image/thumbs on left, info/specs on right */
            grid-template-columns: repeat(2, 1fr);
            align-items: flex-start; /* Align items to the top of their grid cells */
        }
        .watch-image-column {
            position: sticky; /* Make image column sticky */
            top: calc(1.5rem + 70px); /* header padding + approx header height + some space */
            max-height: calc(100vh - 100px); /* Prevent it from overlapping footer */
        }
        .watch-name-hero {
            grid-column: 1 / -1; /* Span full width */
            text-align: left;
        }
        .watch-info-column {
            /* Stays in flow */
        }
    }

    @media (max-width: 1024px) { /* Tablet and smaller - already in horloges.html */
        header { padding: 1rem 2rem; }
        .logo { font-size: 2rem; }
        .nav-links-container a { margin-left: 1.5rem; font-size: 0.9rem; }
        .nav-links-container #theme-toggle { margin-left: 1.5rem; font-size: 0.9rem; }
        .watch-name-hero { font-size: 2.8rem; }
    }

    @media (max-width: 768px) {
        .nav-toggle { display: block; }
        header { justify-content: space-between; align-items: center; }
        .nav-links-container { position: absolute; top: 100%; left: 0; right: 0; background-color: var(--header-bg); flex-direction: column; transform: translateY(-150%); transition: transform 0.3s ease-in-out; }
        .nav-links-container.active { transform: translateY(0); }
        .nav-links-container a { margin: 1rem 0; font-size: 1.1rem; }
        .nav-links-container #theme-toggle { margin: 1rem 0; }
        .watch-name-hero { font-size: 2.2rem; text-align: center; }
        .watch-price { text-align: center; }
    }

    @media (max-width: 480px) { /* Mobile phones */
        header { padding: 1rem 1rem; flex-direction: row; }
        .logo { margin-bottom: 0; font-size: 1.8rem; }
        .watch-detail-container { padding: 1rem; margin: 1rem auto; }
        .watch-name-hero { font-size: 2rem; }
        .watch-specs-table th, .watch-specs-table td { padding: 0.5rem; }
    }

    /* Breadcrumbs */
    .breadcrumb-nav {
        padding: 1rem 1.5rem;
        margin-bottom: 0;
        font-size: 0.9rem;
        background-color: var(--card-bg);
        border-bottom: 1px solid var(--card-border);
    }
    body.dark .breadcrumb-nav {
        background-color: var(--header-bg-dark);
    }
    .breadcrumb-nav .breadcrumb {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
    }
    .breadcrumb-nav .breadcrumb-item a {
        color: var(--accent-color);
        text-decoration: none;
    }
    .breadcrumb-nav .breadcrumb-item.active {
        color: var(--text-color);
        opacity: 0.7;
    }
    .breadcrumb-nav .breadcrumb-item + .breadcrumb-item::before {
        content: "/";
        padding: 0 0.5rem;
        color: var(--text-color);
        opacity: 0.5;
    }
    @media (max-width: 767px) {
        .breadcrumb-nav {
            padding: 0.75rem 1rem;
        }
    }

    /* Movement Section Styles (Copied from Breitling) */
    .movement-section {
        max-width: 1200px;
        margin: 3rem auto;
        padding: 2rem;
        background-color: var(--card-bg);
        border-radius: 8px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        align-items: center;
    }
    .movement-info {
        padding-right: 2rem;
    }
    .movement-info .section-subtitle {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.9rem;
        color: var(--text-color);
        opacity: 0.7;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 0.5rem;
    }
    .movement-info .calibre-name {
        font-family: 'Didot', serif;
        font-size: 3rem;
        color: var(--accent-color);
        margin-bottom: 1rem;
        line-height: 1.2;
    }
    .movement-info .movement-description {
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        color: var(--text-color);
        opacity: 0.85;
    }
    .movement-specs {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .movement-specs li {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.9rem;
        color: var(--text-color);
        margin-bottom: 0.8rem;
        display: flex;
        align-items: center;
    }
    .movement-specs li .spec-icon {
        margin-right: 0.75rem;
        font-size: 1.2rem;
        color: var(--accent-color);
        width: 20px;
        text-align: center;
    }
    .movement-image-container {
        text-align: center;
    }
    .movement-image {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        object-fit: contain;
    }

    /* You Might Also Like Section - Carousel Styles (Copied from Breitling) */
    .related-products-section {
        max-width: 1200px;
        margin: 3rem auto;
        padding: 0 2rem;
    }
    .related-products-heading {
        font-family: 'Didot', serif;
        font-size: 2.5rem;
        color: var(--text-color);
        text-align: center;
        margin-bottom: 2rem;
    }
    .related-products-grid { /* This is the track for the carousel */
        display: flex;
        overflow-x: hidden;
        padding-bottom: 1rem;
        position: relative;
        justify-content: center; /* Added to center cards when not overflowing */
    }
    .related-products-carousel-wrapper {
        position: relative;
    }
    .related-product-card {
        background-color: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 8px;
        overflow: hidden;
        text-decoration: none;
        color: var(--text-color);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        min-width: 280px;
        margin-right: 1.5rem;
        position: relative;
    }
    .related-product-card:last-child {
        margin-right: 0;
    }
    .related-product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
    body.dark .related-product-card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.4);
    }
    .related-product-image-container {
        width: 100%;
        padding-top: 65%;
        position: relative;
        overflow: hidden;
        background-color: #f0f0f0;
    }
    .related-product-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    body.dark .related-product-image-container {
        background-color: #2a2a2a;
    }
    .related-product-tag {
        position: absolute;
        top: 10px;
        left: 10px;
        background-color: var(--accent-color);
        color: var(--bg-dark);
        font-family: 'Montserrat', sans-serif;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.25rem 0.5rem;
        border-radius: 3px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        z-index: 1;
    }
    body.dark .related-product-tag {
        color: var(--bg-light);
    }
    .related-product-info {
        padding: 0.5rem;
        text-align: center;
        flex-grow: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
    }
    .related-product-name {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 0.1rem;
        color: var(--text-color);
        line-height: 1.1;
    }
    .related-product-price { /* Description line */
        font-family: 'Montserrat', sans-serif;
        font-size: 0.7rem;
        color: var(--text-color);
        opacity: 0.7;
        font-weight: normal;
        line-height: 1.1;
    }
    .carousel-nav {
        text-align: center;
        margin-top: 1.5rem;
    }
    .carousel-nav button {
        background-color: transparent;
        border: 1px solid var(--accent-color);
        color: var(--accent-color);
        padding: 0.5rem 0.8rem;
        margin: 0 0.5rem;
        cursor: pointer;
        border-radius: 50%;
        font-size: 1.2rem;
        line-height: 1;
        width: 40px;
        height: 40px;
        transition: background-color 0.3s ease, color 0.3s ease;
    }
    .carousel-nav button:hover {
        background-color: var(--accent-color);
        color: var(--button-primary-text);
    }
    body.dark .carousel-nav button {
        border-color: var(--accent-dark);
        color: var(--accent-dark);
    }
    body.dark .carousel-nav button:hover {
        background-color: var(--accent-dark);
        color: var(--bg-dark);
    }

    /* Responsive adjustments for Movement Section (Copied from Breitling) */
    @media (max-width: 992px) {
        .movement-section {
            grid-template-columns: 1fr;
            gap: 2rem;
            padding: 1.5rem;
        }
        .movement-info {
            padding-right: 0;
            text-align: center;
        }
        .movement-specs li {
            justify-content: center;
        }
        .movement-image-container {
            order: -1;
            margin-bottom: 1.5rem;
        }
        .movement-info .calibre-name {
            font-size: 2.5rem;
        }
    }
    @media (max-width: 768px) {
        .movement-info .calibre-name {
            font-size: 2rem;
        }
        .related-product-card { /* Copied from Breitling */
            min-width: 250px;
        }
    }

    .bidding-card-luxury {
      background: #f5f2e6 !important;
      border: 1.5px solid #bfa14a !important;
      color: #222 !important;
      box-shadow: 0 6px 32px rgba(191,161,74,0.08), 0 1.5px 8px rgba(0,0,0,0.06) !important;
      position: relative;
    }
    body.dark .bidding-card-luxury {
      background: linear-gradient(135deg, var(--card-bg) 80%, var(--accent-color) 120%) !important;
      color: var(--text-color) !important;
      box-shadow: 0 6px 32px rgba(191,161,74,0.10), 0 1.5px 8px rgba(0,0,0,0.08) !important;
    }
    .bidding-card-luxury .card-body {
      color: inherit !important;
    }
    /* Overlay alleen in dark mode */
    body.dark .bidding-card-luxury::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.32);
      border-radius: 18px;
      pointer-events: none;
      z-index: 0;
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
        <?php if (isLoggedIn()): ?>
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
        <li class="breadcrumb-item active" aria-current="page">Relic</li>
    </ol>
</nav>

<main class="content-wrapper">
  <div class="watch-detail-container">
    <h1 class="watch-name-hero">Relic</h1>
    <div class="watch-detail-grid">
      <div class="watch-image-column">
        <div class="watch-primary-image-container">
          <img src="../images/horloge1.jpg" alt="Relic Horloge - Hoofdafbeelding" class="watch-primary-image" id="mainWatchImage">
        </div>
      </div>

      <div class="watch-info-column">
        <p class="watch-description">
          Dit is een placeholder beschrijving voor het Relic horloge. Met de wereld als tijdzone. Een meesterwerk van techniek en design, ontworpen voor de avontuurlijke geest. Dit horloge combineert robuuste functionaliteit met verfijnde esthetiek.
        </p>
        
        <h3>Specificaties</h3>
        <table class="watch-specs-table">
          <tbody>
            <tr>
              <th>Model:</th>
              <td>Relic Explorer Mark II</td>
            </tr>
            <tr>
              <th>Referentienummer:</th>
              <td>RLC001-EX</td>
            </tr>
            <tr>
              <th>Uurwerk:</th>
              <td>Automatisch, Zwitsers Sellita SW200-1</td>
            </tr>
            <tr>
              <th>Gangreserve:</th>
              <td>Ca. 38 uur</td>
            </tr>
            <tr>
              <th>Materiaal Kast:</th>
              <td>Geborsteld Edelstaal 316L</td>
            </tr>
            <tr>
              <th>Diameter Kast:</th>
              <td>41 mm</td>
            </tr>
            <tr>
              <th>Dikte Kast:</th>
              <td>12.5 mm</td>
            </tr>
            <tr>
              <th>Waterdichtheid:</th>
              <td>100 meter / 330 voet</td>
            </tr>
            <tr>
              <th>Glas:</th>
              <td>Saffierkristal, dubbel AR-gecoat</td>
            </tr>
            <tr>
              <th>Wijzerplaat:</th>
              <td>Mat Zwart, Super-LumiNova&reg; indexen</td>
            </tr>
            <tr>
              <th>Band:</th>
              <td>Vintage lederen band met quick-release</td>
            </tr>
            <tr>
              <th>Functies:</th>
              <td>Uren, minuten, seconden, datumvenster op 3 uur</td>
            </tr>
          </tbody>
        </table>

        <p class="watch-price"><strong>&euro; 5.250,-</strong></p>
        <a href="#bieden" class="btn-add-to-cart-detail">Bieding doen</a>
      </div>
    </div>
  </div>

  <!-- Biedsectie: Bootstrap Card-stijl, gelijk aan jachtenpagina, nu bovenaan -->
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
            <button type="submit" class="btn btn-primary w-100" style="font-size:1.15rem;padding:0.85rem 0;border-radius:10px;background:var(--accent-color);color:var(--button-primary-text);font-weight:700;letter-spacing:0.04em;box-shadow:0 2px 8px rgba(191,161,74,0.10);">Plaats Bod</button>
          </form>
        <?php else: ?>
          <div style="background:rgba(255,255,255,0.08);color:var(--text-color);padding:1rem 1.2rem;border-radius:10px;font-size:1.08rem;max-width:400px;margin-top:1rem;">
            U moet ingelogd zijn om een bod te kunnen plaatsen. <a href="../login.php" style="color:var(--accent-color);text-decoration:underline;">Log hier in</a> of <a href="../register.php" style="color:var(--accent-color);text-decoration:underline;">maak een account aan</a>.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <!-- EINDE Biedsectie -->

  <!-- Movement Section (Adapted for Relic) -->
  <section class="movement-section">
    <div class="movement-info">
      <p class="section-subtitle">Movement</p>
      <h2 class="calibre-name">CALIBRE SELLITA SW200-1</h2>
      <p class="movement-description">
        A robust and reliable self-winding Swiss movement, known for its precision and durability. The Sellita SW200-1 is a popular choice for quality timepieces, offering excellent performance.
      </p>
      <ul class="movement-specs">
        <li><span class="spec-icon">&#9881;</span> Self Winding</li>
        <li><span class="spec-icon">&#9203;</span> Approx. 38 Hours Power Reserve</li>
        <li><span class="spec-icon">&#128276;</span> Frequency 4 Hz (28,800 vph)</li>
      </ul>
    </div>
    <div class="movement-image-container">
      <img src="../images/movementrelic.png" alt="Sellita SW200-1 Calibre Movement" class="movement-image">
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