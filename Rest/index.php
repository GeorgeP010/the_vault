<?php require_once '../assets/includes/config.php'; ?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>The Vault - Exclusieve Luxeproducten</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

  <style>
    /* CSS custom properties voor kleuren */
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

    /* Light mode kleuren */
    body {
      --bg-color: var(--bg-light);
      --text-color: var(--text-light);
      --accent-color: var(--accent-light);
      --accent-hover: var(--accent-hover-light);
      --nav-link-color: var(--text-light);
      --nav-link-hover: var(--accent-light);
      --card-bg: var(--card-bg-light);
      --card-text: #666;
      --footer-bg: var(--footer-bg-light);
      --footer-text: var(--footer-text-light);
      --hero-overlay: rgba(0,0,0,0.3);
      --header-bg: var(--header-bg-light);
      --header-border: var(--header-border-light);
    }

    /* Dark mode kleuren */
    body.dark {
      --bg-color: var(--bg-dark);
      --text-color: var(--text-dark);
      --accent-color: var(--accent-dark);
      --accent-hover: var(--accent-hover-dark);
      --nav-link-color: #ddd;
      --nav-link-hover: var(--accent-dark);
      --card-bg: var(--card-bg-dark);
      --card-text: #bbb;
      --footer-bg: var(--footer-bg-dark);
      --footer-text: var(--footer-text-dark);
      --hero-overlay: rgba(0,0,0,0.4);
      --header-bg: var(--header-bg-dark);
      --header-border: var(--header-border-dark);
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

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1.5rem 4rem;
      background-color: var(--header-bg); /* Use variable */
      border-bottom: 1px solid var(--header-border); /* Use variable */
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
      cursor: pointer;
      transition: color 0.4s ease;
      text-decoration: none;
    }

    /* Navbar links */
    nav a {
      color: var(--nav-link-color);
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
      color: var(--nav-link-hover);
    }

    /* Dark mode toggle knop */
    #theme-toggle {
      background: none;
      border: 1px solid var(--accent-color);
      color: var(--accent-color);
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

    /* Hero */
    .hero {
      position: relative;
      height: 80vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: var(--text-color);
      overflow: hidden;
    }
    .hero-video-container {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 1;
    }
    .hero-video {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: var(--hero-overlay);
      mix-blend-mode: lighten;
      z-index: 2;
      transition: background 0.5s ease;
    }
    body.dark .hero::after {
      mix-blend-mode: normal;
    }
    .hero-content {
      position: relative;
      z-index: 3;
      max-width: 800px;
      padding: 0 2rem;
    }
    .hero-content h1 {
      font-family: 'Didot', serif;
      font-weight: 700;
      font-size: 4.5rem;
      line-height: 1.1;
      margin-bottom: 1rem;
      color: var(--text-color);
      transition: color 0.5s ease;
    }
    .hero-content p {
      font-size: 1.3rem;
      letter-spacing: 0.15em;
      color: #fff;
      margin-bottom: 3rem;
      font-weight: 400;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
      transition: color 0.5s ease;
    }
    .btn-primary {
      background-color: var(--accent-color);
      border: none;
      padding: 0.9rem 3rem;
      font-weight: 700;
      font-size: 1rem;
      text-transform: uppercase;
      letter-spacing: 0.15em;
      color: #fff;
      transition: background-color 0.3s ease;
      border-radius: 0;
    }
    .btn-primary:hover {
      background-color: var(--accent-hover);
      color: #fff;
    }

    /* Product grid */
    section.products {
      max-width: 1200px;
      margin: 5rem auto 7rem;
      padding: 0 2rem;
    }
    section.products h2 {
      font-family: 'Didot', serif;
      font-weight: 700;
      font-size: 2.8rem;
      margin-bottom: 3rem;
      text-align: center;
      letter-spacing: 0.15em;
      color: var(--text-color);
      transition: color 0.5s ease;
    }
    .product-card {
      border: none;
      overflow: hidden;
      cursor: pointer;
      transition: transform 0.3s ease, background-color 0.5s ease;
      border-radius: 8px;
      background-color: var(--card-bg);
    }
    .product-card:hover {
      transform: scale(1.03);
      box-shadow: 0 20px 30px rgba(0,0,0,0.12);
    }
    .product-card img {
      width: 100%;
      height: 320px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    .product-card:hover img {
      transform: scale(1.05);
    }
    .card-body {
      padding: 1rem 1rem 1.5rem;
      background-color: var(--card-bg);
      transition: background-color 0.5s ease;
    }
    .card-title {
      font-family: 'Didot', serif;
      font-weight: 700;
      font-size: 1.3rem;
      margin-bottom: 0.5rem;
      color: var(--text-color);
      transition: color 0.5s ease;
    }
    .card-text {
      font-size: 0.9rem;
      color: var(--card-text);
      margin-bottom: 1.2rem;
      transition: color 0.5s ease;
    }
    .btn-outline-primary {
      border: 1.5px solid var(--accent-color);
      color: var(--accent-color);
      padding: 0.5rem 1.5rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      border-radius: 0;
      transition: background-color 0.3s ease, color 0.3s ease;
      text-transform: uppercase;
    }
    .btn-outline-primary:hover {
      background-color: var(--accent-color);
      color: #fff;
    }

    /* Footer */
    footer {
      background-color: var(--footer-bg);
      color: var(--footer-text);
      padding: 4rem 0 2rem;
    }
    footer h3, footer h4 {
      font-family: 'Didot', serif;
      margin-bottom: 1.5rem;
      color: var(--text-color);
    }
    footer ul li {
      margin-bottom: 0.8rem;
    }
    footer ul li a {
      color: var(--footer-text);
      text-decoration: none;
      transition: color 0.3s ease;
    }
    footer ul li a:hover {
      color: var(--accent-color);
    }
    footer ul li i {
      color: var(--accent-color);
      margin-right: 0.5rem;
      width: 20px;
    }
    .footer-bottom {
      margin-top: 3rem;
      padding-top: 2rem;
      border-top: 1px solid var(--header-border);
    }

    /* Responsive tweaks */
    @media (max-width: 768px) {
      .hero-content h1 {
        font-size: 2.8rem;
      }
      .product-card img {
        height: 220px;
      }
      header {
        padding: 1rem 2rem;
      }
    }

    /* Toggle switch styling */
    .switch {
      position: relative;
      display: inline-block;
      width: 46px;
      height: 24px;
    }
    .switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }
    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      transition: 0.4s;
      border-radius: 34px;
    }
    .slider:before {
      position: absolute;
      content: "";
      height: 18px;
      width: 18px;
      left: 3px;
      bottom: 3px;
      background-color: white;
      transition: 0.4s;
      border-radius: 50%;
    }
    input:checked + .slider {
      background-color: var(--accent-color);
    }
    input:checked + .slider:before {
      transform: translateX(22px);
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
        background-color: var(--text-light);
        transition: all 0.3s ease-in-out;
    }
    body.dark .hamburger {
        background-color: var(--text-dark);
    }
    .hamburger::before,
    .hamburger::after {
        content: '';
        position: absolute;
        left: 0;
        width: 100%;
        height: 3px;
        background-color: var(--text-light);
        transition: all 0.3s ease-in-out;
    }
    body.dark .hamburger::before,
    body.dark .hamburger::after {
        background-color: var(--text-dark);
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

    /* Responsive tweaks - Combined and enhanced */
    @media (max-width: 1024px) { /* Tablet */
      header {
        padding: 1rem 2rem;
      }
      .logo {
            font-size: 2.2rem;
      }
        .nav-links-container a {
            margin-left: 2rem;
        font-size: 0.9rem;
      }
        .nav-links-container #theme-toggle {
            margin-left: 2rem;
        font-size: 0.9rem;
        }
        .hero {
            height: 70vh;
        }
        .hero-content h1 {
            font-size: 3.5rem;
        }
        .hero-content p {
            font-size: 1.1rem;
        }
        section.products h2 {
        font-size: 2.5rem;
      }
    }

    @media (max-width: 768px) { /* Smaller Tablets / Large Phones - Hamburger appears */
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
            background-color: var(--header-bg); /* Uses updated var */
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

        .hero-content h1 {
          font-size: 2.8rem; /* Already present, kept for clarity */
        }
        .hero-content p {
            font-size: 1rem;
            margin-bottom: 2rem;
        }
        .btn-primary {
            padding: 0.8rem 2.5rem;
            font-size: 0.9rem;
        }
        section.products {
            margin: 3rem auto 5rem;
            padding: 0 1rem;
        }
        section.products h2 {
            font-size: 2rem;
            margin-bottom: 2rem;
        }
        .product-card img {
          height: 220px; /* Already present, kept for clarity */
        }
        .col-md-4 {
            flex: 0 0 100%; /* Stack product cards */
            max-width: 100%;
        }
    }

    @media (max-width: 480px) { /* Mobile phones */
        header {
            padding: 1rem 1rem;
            /* flex-direction: row; is default and set by 768px for space-between */
        }
        .logo {
            font-size: 1.8rem; 
        }
        .hero {
            height: 60vh;
        }
        .hero-content h1 {
            font-size: 2.2rem;
        }
        .hero-content p {
            font-size: 0.9rem;
            letter-spacing: 0.1em;
        }
        section.products {
            margin: 2rem auto 4rem;
        }
        section.products h2 {
            font-size: 1.8rem;
        }
        .product-card img {
            height: 200px;
        }
        .card-title {
            font-size: 1.1rem;
        }
        .card-text {
            font-size: 0.85rem;
        }
        .btn-outline-primary {
            padding: 0.4rem 1.2rem;
            font-size: 0.9rem;
        }
    }

    /* Chatbot Styles */
    #chatbot-toggle {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background-color: var(--accent-color);
      color: white;
      border: none;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      font-size: 24px;
      display: flex;
      justify-content: center;
      align-items: center;
      cursor: pointer;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      z-index: 1001;
      transition: background-color 0.3s ease;
    }
    #chatbot-toggle:hover {
      background-color: var(--accent-hover);
    }
    #chatbot-container {
      position: fixed;
      bottom: 90px;
      right: 20px;
      width: 320px;
      max-height: 450px;
      background-color: var(--card-bg);
      border: 1px solid var(--header-border);
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.15);
      display: none; /* Hidden by default */
      flex-direction: column;
      z-index: 1000;
      overflow: hidden;
    }
    #chatbot-container.active {
      display: flex;
    }
    .chatbot-header {
      background-color: var(--header-bg);
      color: var(--text-color);
      padding: 10px 15px;
      border-bottom: 1px solid var(--header-border);
      font-weight: bold;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    #close-chatbot {
        background: none;
        border: none;
        color: var(--text-color);
        font-size: 20px;
        cursor: pointer;
    }
    .chatbot-messages {
      flex-grow: 1;
      padding: 15px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .chat-message {
      padding: 8px 12px;
      border-radius: 15px;
      max-width: 80%;
      word-wrap: break-word;
      font-size: 0.9rem;
    }
    .chat-message.user {
      background-color: var(--accent-color);
      color: white;
      align-self: flex-end;
      border-bottom-right-radius: 5px;
    }
    .chat-message.bot {
      background-color: var(--bg-color);
      color: var(--text-color);
      border: 1px solid var(--header-border);
      align-self: flex-start;
      border-bottom-left-radius: 5px;
      display: flex;
      align-items: flex-start;
      gap: 8px;
    }
    .chat-message.bot .bot-icon {
        font-size: 1.2rem;
        line-height: 1.3;
    }
    .chatbot-input {
      display: flex;
      border-top: 1px solid var(--header-border);
      padding: 10px;
    }
    .chatbot-input input {
      flex-grow: 1;
      border: 1px solid var(--header-border);
      padding: 8px 10px;
      border-radius: 20px;
      margin-right: 8px;
      background-color: var(--bg-color);
      color: var(--text-color);
    }
    .chatbot-input button {
      background-color: var(--accent-color);
      color: white;
      border: none;
      border-radius: 20px;
      padding: 8px 15px;
      cursor: pointer;
      font-weight: bold;
    }
    .chatbot-input button:hover {
      background-color: var(--accent-hover);
    }

    /* Featured Categories Styles */
    .category-card {
      position: relative;
      overflow: hidden;
      border-radius: 8px;
      height: 300px;
      cursor: pointer;
    }
    .category-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    .category-card:hover img {
      transform: scale(1.1);
    }
    .category-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0.2));
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 2rem;
      color: white;
      transition: background 0.3s ease;
    }
    .category-overlay h3 {
      font-family: 'Didot', serif;
      font-size: 1.8rem;
      margin-bottom: 1rem;
    }
    .category-card:hover .category-overlay {
      background: linear-gradient(to top, rgba(0,0,0,0.9), rgba(0,0,0,0.3));
    }

    /* Why Choose Us Styles - Updated */
    .why-choose-us {
      background-color: var(--bg-color);
      position: relative;
      overflow: hidden;
    }
    .why-choose-content {
      padding: 2rem;
    }
    .why-choose-content h2 {
      font-family: 'Didot', serif;
      font-size: 2.8rem;
      margin-bottom: 1rem;
      color: var(--text-color);
    }
    .why-choose-content .lead {
      font-size: 1.2rem;
      color: var(--accent-color);
      margin-bottom: 2.5rem;
      font-weight: 500;
    }
    .feature-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .feature-list li {
      display: flex;
      align-items: flex-start;
      margin-bottom: 2rem;
    }
    .feature-list li:last-child {
      margin-bottom: 0;
    }
    .feature-list i {
      color: var(--accent-color);
      font-size: 1.5rem;
      margin-right: 1rem;
      margin-top: 0.2rem;
    }
    .feature-list h4 {
      font-family: 'Didot', serif;
      font-size: 1.3rem;
      margin-bottom: 0.5rem;
      color: var(--text-color);
    }
    .feature-list p {
      color: var(--card-text);
      margin: 0;
      line-height: 1.6;
    }
    .why-choose-image {
      position: relative;
      padding: 2rem;
    }
    .why-choose-image img {
      width: 100%;
      height: auto;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    .why-choose-image:hover img {
      transform: scale(1.02);
    }

    @media (max-width: 768px) {
      .why-choose-content {
        padding: 1rem;
        text-align: center;
      }
      .why-choose-content h2 {
        font-size: 2.2rem;
      }
      .feature-list li {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }
      .feature-list i {
        margin-right: 0;
        margin-bottom: 1rem;
      }
      .why-choose-image {
        padding: 1rem;
        margin-top: 2rem;
      }
    }

    /* Services Styles */
    .services {
      background-color: var(--card-bg);
    }
    
    /* Loading Screen Styles */
    #loading-screen {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: var(--bg-color);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      transition: all 0.8s ease-in-out;
    }

    .vault-container {
      text-align: center;
      position: relative;
      transition: all 0.8s ease-in-out;
    }

    .luxury-vault {
      position: relative;
      width: 250px;
      height: 300px;
      margin: 0 auto;
      perspective: 1000px;
      transition: all 0.8s ease-in-out;
    }

    .vault-door {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(145deg, #2c2c2c, #1a1a1a);
      border: 6px solid var(--accent-color);
      border-radius: 8px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      transform-style: preserve-3d;
      transform-origin: left;
      animation: openDoor 3s ease-in-out forwards;
    }

    .vault-dial {
      position: absolute;
      top: 35%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 100px;
      height: 100px;
      border: 4px solid var(--accent-color);
      border-radius: 50%;
      background: linear-gradient(145deg, #1a1a1a, #2c2c2c);
      animation: rotateDial 3s linear infinite;
    }

    .dial-marks {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
    }

    .dial-marks::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 90%;
      height: 90%;
      border: 2px solid var(--accent-color);
      border-radius: 50%;
      opacity: 0.5;
    }

    .dial-handle {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 15px;
      height: 15px;
      background: var(--accent-color);
      border-radius: 50%;
      box-shadow: 0 0 10px rgba(191, 161, 74, 0.5);
    }

    .vault-handle {
      position: absolute;
      bottom: 25%;
      left: 50%;
      transform: translateX(-50%);
      width: 40px;
      height: 15px;
      background: var(--accent-color);
      border-radius: 4px;
      box-shadow: 0 0 10px rgba(191, 161, 74, 0.5);
    }

    .vault-frame {
      position: absolute;
      top: -5px;
      left: -5px;
      width: calc(100% + 10px);
      height: calc(100% + 10px);
      border: 3px solid var(--accent-color);
      border-radius: 10px;
      opacity: 0.3;
    }

    .vault-logo {
      margin-top: 2rem;
      font-family: 'Didot', serif;
        font-size: 2rem;
      font-weight: 700;
      letter-spacing: 0.2em;
      color: var(--accent-color);
      text-shadow: 0 0 10px rgba(191, 161, 74, 0.5);
      opacity: 0;
      animation: fadeInLogo 3s ease-in-out forwards;
    }

    @keyframes openDoor {
      0% { transform: rotateY(0deg); }
      50% { transform: rotateY(0deg); }
      100% { transform: rotateY(-90deg); }
    }

    @keyframes rotateDial {
      0% { transform: translate(-50%, -50%) rotate(0deg); }
      100% { transform: translate(-50%, -50%) rotate(360deg); }
    }

    @keyframes fadeInLogo {
      0% { opacity: 0; }
      50% { opacity: 1; }
      100% { opacity: 0; }
    }

    /* Product Card Image Styles */
    .product-card a {
      display: block;
      overflow: hidden;
      border-radius: 0.375rem 0.375rem 0 0;
    }
    
    .product-card a img {
      transition: transform 0.3s ease;
      width: 100%;
      height: auto;
    }
    
    .product-card a:hover img {
      transform: scale(1.05);
    }

    /* Service Styles continue... */
  </style>
</head>
<body>
  <!-- Loading Screen -->
  <div id="loading-screen">
    <div class="vault-container">
      <div class="luxury-vault">
        <div class="vault-door">
          <div class="vault-dial">
            <div class="dial-marks"></div>
            <div class="dial-handle"></div>
          </div>
          <div class="vault-handle"></div>
        </div>
        <div class="vault-frame"></div>
      </div>
      <div class="vault-logo">THE VAULT</div>
    </div>
  </div>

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
  <section class="hero">
    <div class="hero-video-container">
      <video autoplay muted loop playsinline class="hero-video">
        <source src="../Videos/hero video.mp4" type="video/mp4">
      </video>
    </div>
    <div class="hero-content">
      <h1>Exclusieve Luxeproducten<br>voor de Elite</h1>
      <p>Ontdek de meest exclusieve horloges, auto's en jachten</p>
      <a href="categorieen.php" class="btn btn-primary">Bekijk aanbod</a>
    </div>
  </section>

  <section class="products container">
    <h2>Uitgelichte Producten</h2>
      <div class="row g-4">
        <div class="col-md-4">
        <div class="card product-card">
          <a href="../jachten/jacht-detail-benetti-60.html">
            <img src="../images1/benetti buiten.jpg" alt="Benetti 60" />
          </a>
          <div class="card-body">
            <h5 class="card-title">Benetti 60</h5>
            <p class="card-text">Een meesterwerk van Italiaans design en verfijning.</p>
          </div>
          <div class="card-footer bg-transparent border-top-0">
            <div class="d-flex justify-content-end">
              <a href="../jachten/jacht-detail-benetti-60.html" class="btn btn-outline-primary">Bekijk</a>
            </div>
          </div>
        </div>
        </div>
        <div class="col-md-4">
        <div class="card product-card">
          <a href="../horloge/rolex-datejust-detail.php">
            <img src="../images/rolex.jpeg" alt="Rolex Datejust" />
          </a>
          <div class="card-body">
            <h5 class="card-title">Rolex Datejust</h5>
            <p class="card-text">Tijdloos design met perfecte precisie en elegantie.</p>
            <div class="card-footer bg-transparent border-top-0">
              <div class="d-flex justify-content-end">
                <a href="../horloge/rolex-datejust-detail.php" class="btn btn-outline-primary">Bekijk</a>
            </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card product-card">
          <a href="../auto's/bugatti-chiron-detail.php">
            <img src="../images/auto's/bugatticar1.jpg" alt="Bugatti Chiron" />
          </a>
          <div class="card-body">
            <h5 class="card-title">Bugatti Chiron</h5>
            <p class="card-text">Ultieme superwagen met ongekende kracht en prestaties.</p>
            <div class="card-footer bg-transparent border-top-0">
              <div class="d-flex justify-content-end">
                <a href="../auto's/bugatti-chiron-detail.php" class="btn btn-outline-primary">Bekijk</a>
        </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Categories Section -->
  <section class="featured-categories container py-5">
    <h2 class="text-center mb-5">Onze Categorieën</h2>
    <div class="row g-4">
        <div class="col-md-4">
        <div class="category-card">
          <img src="../images/auto's/uruscar1.jpg" alt="Luxe Auto's" />
          <div class="category-overlay">
            <h3>Luxe Auto's</h3>
            <a href="../auto's/autos.php" class="btn btn-outline-light">Ontdek</a>
            </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="category-card">
          <img src="../images1/boot1.jpg" alt="Jachten" />
          <div class="category-overlay">
            <h3>Jachten</h3>
            <a href="../jachten/jachten.php" class="btn btn-outline-light">Ontdek</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="category-card">
          <img src="../images/Watch6.jpg" alt="Horloges" />
          <div class="category-overlay">
            <h3>Horloges</h3>
            <a href="../horloge/horloges.php" class="btn btn-outline-light">Ontdek</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Choose Us Section -->
  <section class="why-choose-us py-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="why-choose-content">
            <h2>Waarom The Vault?</h2>
            <p class="lead">Uw vertrouwde partner in de wereld van exclusieve luxe</p>
            <ul class="feature-list">
              <li>
                <i class="fas fa-check-circle"></i>
                <div>
                  <h4>Expertise & Ervaring</h4>
                  <p>Meer dan 15 jaar ervaring in het cureren van de meest exclusieve luxeproducten ter wereld.</p>
                </div>
              </li>
              <li>
                <i class="fas fa-check-circle"></i>
                <div>
                  <h4>Exclusief Netwerk</h4>
                  <p>Directe relaties met toonaangevende merken en exclusieve dealers wereldwijd.</p>
                </div>
              </li>
              <li>
                <i class="fas fa-check-circle"></i>
                <div>
                  <h4>Discrete Service</h4>
                  <p>Absolute discretie en privacy gegarandeerd voor al onze klanten.</p>
                </div>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-md-6">
          <div class="why-choose-image">
            <img src="../images1/lamborghini binnen.jpg" alt="The Vault Experience" class="img-fluid rounded">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="services py-5">
    <div class="container">
      <h2 class="text-center mb-5">Onze Diensten</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="service-card">
            <div class="service-icon">
              <i class="fas fa-handshake"></i>
            </div>
            <h3>Persoonlijke Begeleiding</h3>
            <p>Een toegewijde expert staat voor u klaar om u te begeleiden bij elke stap van uw aankoop, van eerste interesse tot definitieve levering.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="service-card">
            <div class="service-icon">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h3>Authenticiteitsgarantie</h3>
            <p>Elk product wordt zorgvuldig geverifieerd en komt met volledige documentatie en garantie van authenticiteit.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="service-card">
            <div class="service-icon">
              <i class="fas fa-globe"></i>
            </div>
            <h3>Wereldwijde Levering</h3>
            <p>Onze netwerk van partners zorgt voor veilige en discrete levering naar elke gewenste locatie wereldwijd.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Newsletter Section -->
  <section class="newsletter py-5">
    <div class="container">
      <div class="newsletter-content text-center">
        <h2>Blijf Op De Hoogte</h2>
        <p>Schrijf je in voor exclusieve updates en aanbiedingen</p>
        <form class="newsletter-form">
          <div class="input-group">
            <input type="email" class="form-control" placeholder="Uw e-mailadres" required>
            <button type="submit" class="btn btn-primary">Inschrijven</button>
          </div>
        </form>
      </div>
    </div>
  </section>

<footer>
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <h4>Over The Vault</h4>
          <p>Ontdek de wereld van luxe bij The Vault. Wij bieden een unieke collectie van exclusieve horloges, auto's en jachten, speciaal geselecteerd voor de ware liefhebber.</p>
    </div>
        <div class="col-md-4">
          <h4>Snelle Links</h4>
          <ul class="list-unstyled">
            <li><a href="index.php">Home</a></li>
            <li><a href="../auto's/autos.php">Luxury Auto's</a></li>
            <li><a href="../jachten/jachten.php">Exclusieve Jachten</a></li>
            <li><a href="../horloge/horloges.php">Horloges</a></li>
            <li><a href="contact.php">Contact</a></li>
          </ul>
        </div>
        <div class="col-md-4">
          <h4>Contact</h4>
          <ul class="list-unstyled">
            <li><i class="fas fa-map-marker-alt"></i> Jan Ligthartstraat 250, 3083 AM Rotterdam</li>
            <li><i class="fas fa-phone"></i> +31 (0)10 290 97 00</li>
            <li><i class="fas fa-envelope"></i> info@thevault.nl</li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom text-center">
        <p>&copy; 2024 The Vault. Alle rechten voorbehouden.</p>
      </div>
  </div>
</footer>
</main>

<!-- Chatbot HTML -->
<button id="chatbot-toggle" aria-label="Open chatbot">💬</button>
<div id="chatbot-container">
  <div class="chatbot-header">
    <span>Chat met The Vault</span>
    <button id="close-chatbot" aria-label="Close chatbot">&times;</button>
  </div>
  <div class="chatbot-messages" id="chatbot-messages">
    <!-- Bot welcome message -->
    <div class="chat-message bot">Hallo! Hoe kan ik u helpen?</div>
  </div>
  <div class="chatbot-input">
    <input type="text" id="chatbot-user-input" placeholder="Stel een vraag...">
    <button id="chatbot-send-btn">Stuur</button>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Loading Screen Script
  window.addEventListener('load', () => {
    // Random duration between 3 and 5 seconds
    const duration = Math.random() * (5000 - 3000) + 3000;
    
    setTimeout(() => {
      const loadingScreen = document.getElementById('loading-screen');
      const vault = document.querySelector('.luxury-vault');
      
      // First fade out the vault
      vault.style.opacity = '0';
      vault.style.transform = 'scale(0.8)';
      
      // Then fade out the entire loading screen
      setTimeout(() => {
        loadingScreen.style.opacity = '0';
        setTimeout(() => {
          loadingScreen.style.display = 'none';
        }, 800);
      }, 800);
    }, duration);
  });

  // Speel video af als muis erop komt, pauzeer als muis weggaat
  document.querySelectorAll('.category-card').forEach(card => {
    const video = card.querySelector('video');
    card.addEventListener('mouseenter', () => {
      if (video) { // Check if video exists
        video.currentTime = 0;
        video.play();
      }
    });
    card.addEventListener('mouseleave', () => {
      if (video) { // Check if video exists
        video.pause();
        video.currentTime = 0;
      }
    });
  });

  // Dark Mode Toggle Script (from categorieen.php)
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

  // Chatbot Script
  const chatbotToggle = document.getElementById('chatbot-toggle');
  const chatbotContainer = document.getElementById('chatbot-container');
  const closeChatbotBtn = document.getElementById('close-chatbot');
  const chatbotMessages = document.getElementById('chatbot-messages');
  const chatbotUserInput = document.getElementById('chatbot-user-input');
  const chatbotSendBtn = document.getElementById('chatbot-send-btn');

  const predefinedQA = {
    "hoe kan ik bieden?": "Om te bieden moet u ingelogd zijn. Ga naar de productpagina van het item waarin u geïnteresseerd bent en plaats uw bod via het biedformulier.",
    "zijn de producten authentiek?": "Ja, alle items op The Vault worden zorgvuldig geverifieerd door ons team van experts om authenticiteit te garanderen.",
    "waar kan ik spullen kopen?": "U kunt items bekijken en kopen op onze <a href='categorieen.php'>Categorieën</a> pagina. Veel winkelplezier!",
    "Wat voor soort jachten verkopen jullie?": "Wij specialiseren ons in luxe motorjachten, superjachten en zeiljachten. Neem een kijkje op de <a href='categorieen.php'>Categorieën</a> pagina voor het volledige aanbod.",
    "Bieden jullie financiering aan?": "Momenteel bieden wij geen directe financiering aan. Wij kunnen u echter wel in contact brengen met onze financiële partners.",
    "hoe kan ik een vraag stellen?": "Typ uw vraag in de chatbox en druk op enter. Ik zal mijn best doen om u te helpen!"
  };

  chatbotToggle.addEventListener('click', () => {
    chatbotContainer.classList.toggle('active');
    if (chatbotContainer.classList.contains('active')) chatbotUserInput.focus();
  });

  closeChatbotBtn.addEventListener('click', () => {
    chatbotContainer.classList.remove('active');
  });

  function addMessageToChat(message, sender) {
    const messageDiv = document.createElement('div');
    messageDiv.classList.add('chat-message', sender);

    if (sender === 'bot') {
      messageDiv.innerHTML = `<span class="bot-icon">🤖</span><span>${message}</span>`;
    } else {
      messageDiv.innerHTML = message; // User messages don't get an icon
    }
    
    chatbotMessages.appendChild(messageDiv);
    chatbotMessages.scrollTop = chatbotMessages.scrollHeight; // Scroll to bottom
  }

  function getBotResponse(userInput) {
    userInput = userInput.toLowerCase().trim();
    let bestMatch = null;
    let highestMatchScore = 0;

    for (const question in predefinedQA) {
        // Simple keyword matching: count how many words from the question appear in the input
        const keywords = question.toLowerCase().split(" ");
        let currentScore = 0;
        keywords.forEach(keyword => {
            if (userInput.includes(keyword)) {
                currentScore++;
            }
        });

        if (currentScore > highestMatchScore) {
            highestMatchScore = currentScore;
            bestMatch = predefinedQA[question];
        }
    }
    return bestMatch || "Sorry, dat begreep ik niet helemaal. Kunt u uw vraag anders formuleren? Of probeer een van de veelgestelde vragen.";
  }

 chatbotSendBtn.addEventListener('click', () => {
    const userInput = chatbotUserInput.value;
    if (userInput.trim() === '') return;

    addMessageToChat(userInput, 'user');
    const botResponse = getBotResponse(userInput);
    
    setTimeout(() => { // Simulate bot thinking time
        addMessageToChat(botResponse, 'bot');
    }, 500);

    chatbotUserInput.value = ''; // Clear input field
  });

  chatbotUserInput.addEventListener('keypress', (event) => {
    if (event.key === 'Enter') {
      chatbotSendBtn.click();
    }
  });
</script>

</body>
</html>
