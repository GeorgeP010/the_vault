<?php
require_once '../assets/includes/config.php';

try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT naam, tagline, afbeelding, detail_url FROM horloges ORDER BY id");
    $horloges = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Optional: handle database error gracefully
    $horloges = [];
    // Log error message, e.g., error_log($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>The Vault - Horloges</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    /* Copied from categorieen.php - CSS custom properties */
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
      --card-bg: #1f1f1f; /* For dark mode product cards */
      --card-border: #333;
      --button-primary-bg: var(--accent-color);
      --button-primary-text: #121212; /* Darker text on accent for dark mode button */
      --button-primary-hover-bg: var(--accent-hover);
    }
    html {
      height: 100%;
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

    /* Light mode gouden accenten */
    body:not(.dark) .btn-add-to-cart-fs {
      background-color: var(--accent-light);
      color: #fff;
      box-shadow: 0 4px 12px rgba(191, 161, 74, 0.10);
    }
    body:not(.dark) .btn-add-to-cart-fs:hover {
      background-color: var(--accent-hover-light);
      color: #fff;
      box-shadow: 0 6px 18px rgba(191, 161, 74, 0.18);
    }
    body:not(.dark) .watch-display-content .btn-discover-more:hover {
      color: var(--accent-light);
      border-bottom-color: var(--accent-light);
    }
    body:not(.dark) .full-screen-watch-display {
      border-radius: 18px;
      box-shadow: 0 2px 24px rgba(191, 161, 74, 0.07);
      border: 1px solid var(--accent-light);
      margin-bottom: 2.5rem;
    }
    body:not(.dark) .full-screen-watch-display:not(:last-child)::after {
      background-color: var(--accent-light);
    }
    body:not(.dark) .full-screen-watch-display:not(:last-child)::before {
      color: var(--accent-light);
    }
    body:not(.dark) .watch-display-name {
      color: var(--accent-light);
    }
    body:not(.dark) .logo {
      color: var(--accent-light);
    }

    main.content-wrapper {
      flex-grow: 1;
    }

    header {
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
      background-color: var(--accent-light);
      color: var(--bg-light);
      border-color: var(--accent-light);
    }
    body.dark #theme-toggle:hover {
      background-color: var(--accent-dark);
      color: var(--bg-dark);
      border-color: var(--accent-dark);
    }

    /* NEW Full-Screen Watch Display Styles */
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

    /* Style for alternating sections if desired, e.g., text left / image right, then image left / text right */
    .full-screen-watch-display:nth-child(even) .watch-display-content {
      order: 2; /* Text on the right for even sections */
    }
    .full-screen-watch-display:nth-child(even) .watch-display-image {
      order: 1; /* Image on the left for even sections */
    }

    .watch-display-content {
      flex: 1 1 45%; /* Takes about 45% of the width */
      padding: 2rem 3rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      text-align: left;
    }

    .watch-display-content .watch-display-name {
      font-family: 'Didot', serif;
      font-size: 4rem; /* Large, impactful name */
      font-weight: 700;
      color: var(--text-color);
      margin-bottom: 1rem;
      line-height: 1.1;
    }

    .watch-display-content .watch-display-tagline {
      font-family: 'Montserrat', sans-serif;
      font-size: 1.3rem;
      color: var(--text-color);
      opacity: 0.85;
      margin-bottom: 2rem;
      max-width: 450px; /* Limit width of tagline */
    }

    .watch-display-content .btn-discover-more {
      font-family: 'Montserrat', sans-serif;
      color: var(--text-color);
      text-decoration: none;
      font-size: 1rem;
      font-weight: 500;
      letter-spacing: 0.05em;
      display: inline-block;
      border-bottom: 1px solid transparent; /* For hover effect */
      transition: color 0.3s ease, border-color 0.3s ease;
      align-self: flex-start; /* Align button to the start of the flex container */
      margin-bottom: 1.2rem;
    }

    .watch-display-content .btn-discover-more:hover {
      color: var(--accent-color);
      border-bottom-color: var(--accent-color);
    }
    .watch-display-content .btn-discover-more .arrow {
        margin-left: 0.5em;
        transition: transform 0.3s ease;
    }
    .watch-display-content .btn-discover-more:hover .arrow {
        transform: translateX(5px);
    }
    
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

    .full-screen-watch-display:hover .watch-display-image img {
      transform: scale(1.05);
    }

    /* Specific background for each section for demo, can be image-based */
    .full-screen-watch-display.sky-dweller-bg {
      /* background: linear-gradient(rgba(0,0,0,0.05), rgba(0,0,0,0.05)), url('placeholder-bg.jpg'); */
      /* For now, just use body bg color */
       background-color: var(--bg-color);
    }
    .full-screen-watch-display.lady-datejust-bg {
       background-color: var(--bg-color); /* Or a different subtle shade if needed */
    }
    .full-screen-watch-display.land-dweller-bg {
       background-color: var(--bg-color);
    }
    /* Add similar bg classes for new watches if needed */
    .full-screen-watch-display.new-watch-1-bg {
       background-color: var(--bg-color);
    }
    .full-screen-watch-display.new-watch-2-bg {
       background-color: var(--bg-color);
    }
    .full-screen-watch-display.new-watch-3-bg {
       background-color: var(--bg-color);
    }

    /* New Add to Cart button style for full-screen display */
    .watch-display-content .btn-add-to-cart-fs {
      font-family: 'Montserrat', sans-serif;
      background-color: var(--button-primary-bg);
      color: var(--button-primary-text);
      border: none;
      padding: 0.8rem 2rem;
      font-size: 0.9rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s ease, color 0.3s ease;
      text-decoration: none; /* Ensure it looks like a button if it's an <a> tag */
      display: inline-block;
      margin-top: 1.5rem; /* Space above this button */
      text-align: center;
    }

    .watch-display-content .btn-add-to-cart-fs:hover {
      background-color: var(--button-primary-hover-bg);
      transform: translateY(-2px); /* Add slight lift */
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    body.dark .watch-display-content .btn-add-to-cart-fs {
        color: #121212; /* Consistent dark text on accent for dark mode button */
    }

    footer {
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

    /* Hamburger Menu Styles */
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
        background-color: var(--text-color); /* Changed from --text-light to --text-color for dynamic theme */
        transition: all 0.3s ease-in-out;
    }
    /* body.dark .hamburger { background-color: var(--text-dark); } */ /* No longer needed if using --text-color */
    .hamburger::before,
    .hamburger::after {
        content: '';
        position: absolute;
        left: 0;
        width: 100%;
        height: 3px;
        background-color: var(--text-color); /* Changed from --text-light to --text-color */
        transition: all 0.3s ease-in-out;
    }
    /* body.dark .hamburger::before, body.dark .hamburger::after { background-color: var(--text-dark); } */ /* No longer needed */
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

    /* New: Introductory Text Section Styles */
    .intro-text-section {
        padding: 3rem 2rem;
        text-align: center;
        margin-bottom: 2rem; /* Space before the first watch section */
        border-bottom: 1px solid var(--card-border); /* Optional: if you want a separator after intro */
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
        max-width: 700px; /* Limit width of paragraph */
        margin: 0 auto; /* Center the paragraph */
        line-height: 1.7;
    }

    /* Responsive adjustments */
    @media (max-width: 1024px) { /* Tablet and smaller */
        header {
            padding: 1rem 2rem;
        }
        .logo {
            font-size: 2rem;
        }
        .nav-links-container a {
            margin-left: 1.5rem;
            font-size: 0.9rem;
        }
        .nav-links-container #theme-toggle {
            margin-left: 1.5rem;
            font-size: 0.9rem;
        }
        .watch-display-content .watch-display-name {
            font-size: 3rem; /* Adjusted from item-display-name */
        }
        .watch-display-content .watch-display-tagline {
            font-size: 1.1rem; /* Adjusted from item-display-tagline */
        }
        .full-screen-watch-display {
            padding: 1.5rem; /* Adjusted from full-screen-item-display */
        }
    }

    @media (max-width: 768px) { /* Smaller tablets / Large phones - Hamburger appears */
        .nav-toggle {
            display: block;
        }
        header {
            justify-content: space-between;
            align-items: center;
        }
        .nav-links-container {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background-color: var(--header-bg); /* Use generic var(--header-bg) */
            flex-direction: column;
            align-items: center;
            padding: 1rem 0;
            border-top: 1px solid var(--header-border);
            transform: translateY(-150%);
            transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out;
            opacity: 0;
            pointer-events: none;
            z-index: 1000;
        }
        /* body.dark .nav-links-container removed as var(--header-bg) handles it */
        .nav-links-container.active {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }
        .nav-links-container a {
            margin: 1rem 0;
            font-size: 1.1rem;
        }
        .nav-links-container #theme-toggle {
            margin: 1rem 0;
        }
        .full-screen-watch-display {
            flex-direction: column;
            min-height: auto; 
            padding: 2rem 1rem; 
        }
        .watch-display-content,
        .watch-display-image {
            flex: 1 1 100%; 
            text-align: center; 
            padding: 1rem;
            /* max-height: 70vh; */ /* Replaced by fixed height */
            height: 50vh; /* New fixed height for mobile */
            margin-top: 1rem;
            width: 100%; 
            display: flex; 
            align-items: center; /* Added to help image fill/center */
            justify-content: center; /* Added to help image fill/center */
        }
         .watch-display-image img {
            width: 100%; 
            height: 100%; 
            object-fit: contain; /* Changed from cover to contain */
            object-position: center center; 
        }
    }

    @media (max-width: 480px) { /* Mobile phones */
        header {
            padding: 1rem 1rem;
            flex-direction: row;
        }
        .logo {
            margin-bottom: 0;
            font-size: 1.8rem; 
        }
        .watch-display-content .watch-display-name {
            font-size: 2.2rem;
        }
        .watch-display-content .watch-display-tagline {
            font-size: 1rem;
        }
        .watch-display-content .btn-discover-more,
        .watch-display-content .btn-add-to-cart-fs {
            font-size: 0.8rem;
            padding: 0.7rem 1.2rem;
        }
    }

    /* Scroll Animation Utilities */
    .animate-on-scroll {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }
    .animate-on-scroll.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* Video Hero Section Styles */
    .video-hero-section {
        position: relative;
        height: 85vh; /* Adjust height as needed */
        width: 100%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff; /* Default text color for hero */
    }
    .video-hero-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1; /* Behind content and overlay */
    }
    .video-hero-background video {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Cover the area, might crop */
    }
    .video-hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4); /* Dark overlay for text readability */
        z-index: 0;
    }
    .video-hero-content {
        position: relative;
        z-index: 1;
        padding: 2rem;
        max-width: 800px;
    }
    .video-hero-content .hero-subtitle {
        font-family: 'Montserrat', sans-serif;
        font-size: 1rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        margin-bottom: 0.75rem;
        opacity: 0.9;
    }
    .video-hero-content .hero-title {
        font-family: 'Didot', serif;
        font-size: 4.5rem; /* Large, impactful title */
        font-weight: 700;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
    }
    .video-hero-content .btn-discover-hero {
        font-family: 'Montserrat', sans-serif;
        background-color: rgba(255, 255, 255, 0.2);
        color: #fff;
        padding: 0.8rem 2rem;
        border-radius: 30px;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        border: 1px solid rgba(255, 255, 255, 0.5);
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        display: inline-block;
    }
    .video-hero-content .btn-discover-hero:hover {
        background-color: rgba(255, 255, 255, 0.9);
        color: #000;
        border-color: #fff;
    }

    /* Adjustments for hero on smaller screens */
    @media (max-width: 768px) {
        .video-hero-section {
            height: 70vh;
        }
        .video-hero-content .hero-title {
            font-size: 3rem;
        }
        .video-hero-content .hero-subtitle {
            font-size: 0.9rem;
        }
        .video-hero-content .btn-discover-hero {
            font-size: 0.9rem;
            padding: 0.8rem 1.8rem;
        }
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

  <main class="content-wrapper">
    <!-- Video Hero Section -->
    <section class="video-hero-section">
      <div class="video-hero-background">
        <video autoplay muted loop playsinline id="hero-video">
          <source src="../Videos/header.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      </div>
      <div class="video-hero-overlay"></div>
      <div class="video-hero-content">
        <p class="hero-subtitle">DE COLLECTIE</p>
        <h1 class="hero-title">Onze Horloges</h1>
        <a href="#horloge-section" class="btn-discover-hero">ONTDEK DE COLLECTIE VAN 2025 ›</a>
      </div>
    </section>

    <!-- Introductie tekst voor horloges -->
    <section class="intro-text-section">
      <h2 class="intro-heading">Tijdloze Luxe, Meesterlijk Vakmanschap</h2>
      <p class="intro-paragraph">
        Ontdek onze exclusieve collectie horloges, waar traditie en innovatie samenkomen. Elk horloge in onze selectie is een toonbeeld van precisie, elegantie en karakter. Of u nu op zoek bent naar een iconisch model of een modern meesterwerk, bij The Vault vindt u het horloge dat uw persoonlijkheid onderstreept.
      </p>
    </section>

    <!-- Watch Display Sections -->
    <section class="full-screen-watch-display" id="horloge-section">
            <div class="watch-display-content">
            <h2 class="watch-display-name">Relic</h2>
            <p class="watch-display-tagline">Een meesterwerk van techniek en design, ontworpen voor de avontuurlijke geest.</p>
            <div class="price-display">
              <div class="price-label">Prijs</div>
              <div class="price-amount">€12.500</div>
            </div>
            <a href="relic-detail.php" class="btn-discover-more">Ontdek meer <span class="arrow">&rsaquo;</span></a>
            <a href="relic-detail.php" class="btn-add-to-cart-fs">Nu Bieden</a>
            </div>
        <div class="watch-display-image">
            <img src="../images/horloge1.jpg" alt="Relic">
        </div>
    </section>

    <section class="full-screen-watch-display">
            <div class="watch-display-content">
            <h2 class="watch-display-name">Omega Seamaster</h2>
            <p class="watch-display-tagline">Een eerbetoon aan Omega's maritieme erfgoed en duikhorloge-expertise.</p>
            <div class="price-display">
              <div class="price-label">Prijs</div>
              <div class="price-amount">€15.000</div>
            </div>
            <a href="omega-seamaster-detail.php" class="btn-discover-more">Ontdek meer <span class="arrow">&rsaquo;</span></a>
            <a href="omega-seamaster-detail.php" class="btn-add-to-cart-fs">Nu Bieden</a>
            </div>
        <div class="watch-display-image">
            <img src="../images/horloge2.jpg" alt="Omega Seamaster">
        </div>
    </section>

    <section class="full-screen-watch-display">
            <div class="watch-display-content">
            <h2 class="watch-display-name">Breitling Navitimer</h2>
            <p class="watch-display-tagline">Het favoriete horloge van piloten, met de iconische circulaire rekenliniaal.</p>
            <div class="price-display">
              <div class="price-label">Prijs</div>
              <div class="price-amount">€8.900</div>
            </div>
            <a href="breitling-detail.php" class="btn-discover-more">Ontdek meer <span class="arrow">&rsaquo;</span></a>
            <a href="breitling-detail.php" class="btn-add-to-cart-fs">Nu Bieden</a>
            </div>
        <div class="watch-display-image">
            <img src="../images/Watch4.jpg" alt="Breitling Navitimer">
        </div>
    </section>

    <section class="full-screen-watch-display">
            <div class="watch-display-content">
            <h2 class="watch-display-name">Seiko Presage</h2>
            <p class="watch-display-tagline">Japanse esthetiek en vakmanschap, gecombineerd in een tijdloos elegant horloge.</p>
            <div class="price-display">
              <div class="price-label">Prijs</div>
              <div class="price-amount">€1.200</div>
            </div>
            <a href="seiko-detail.php" class="btn-discover-more">Ontdek meer <span class="arrow">&rsaquo;</span></a>
            <a href="seiko-detail.php" class="btn-add-to-cart-fs">Nu Bieden</a>
            </div>
        <div class="watch-display-image">
            <img src="../images/watch5.jpg" alt="Seiko Presage">
        </div>
    </section>

    <section class="full-screen-watch-display">
            <div class="watch-display-content">
            <h2 class="watch-display-name">Rolex Datejust</h2>
            <p class="watch-display-tagline">De klassieke belichaming van stijl en technische perfectie.</p>
            <div class="price-display">
              <div class="price-label">Prijs</div>
              <div class="price-amount">€19.500</div>
            </div>
            <a href="rolex-datejust-detail.php" class="btn-discover-more">Ontdek meer <span class="arrow">&rsaquo;</span></a>
            <a href="rolex-datejust-detail.php" class="btn-add-to-cart-fs">Nu Bieden</a>
            </div>
        <div class="watch-display-image">
            <img src="../images/Watch6.jpg" alt="Rolex Datejust">
        </div>
    </section>
     <section class="full-screen-watch-display">
            <div class="watch-display-content">
            <h2 class="watch-display-name">Tissot PRX</h2>
            <p class="watch-display-tagline">Een moderne herinterpretatie van een iconisch model uit de jaren '70.</p>
            <div class="price-display">
              <div class="price-label">Prijs</div>
              <div class="price-amount">€750</div>
            </div>
            <a href="tissot-detail.php" class="btn-discover-more">Ontdek meer <span class="arrow">&rsaquo;</span></a>
            <a href="tissot-detail.php" class="btn-add-to-cart-fs">Nu Bieden</a>
            </div>
        <div class="watch-display-image">
            <img src="../images/horloge1.jpg" alt="Tissot PRX">
        </div>
    </section>

  </main>

  <footer>
    &copy; 2025 The Vault — Alle rechten voorbehouden.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Dark Mode Toggle Script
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

    // Hamburger Menu Toggle Script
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
