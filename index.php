<?php require_once 'assets/includes/config.php'; ?>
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

    body:not(.dark) {
      --bg-color: var(--bg-light);
      --text-color: var(--text-light);
      --accent-color: var(--accent-light);
      --accent-hover: var(--accent-hover-light);
      --header-bg: var(--header-bg-light);
      --header-border: var(--header-border-light);
      --footer-bg: var(--footer-bg-light);
      --footer-text: var(--footer-text-light);
      --card-bg: var(--card-bg-light);
      --card-border: var(--border-light);
    }

    body.dark {
      --bg-color: var(--bg-dark);
      --text-color: var(--text-dark);
      --accent-color: var(--accent-dark);
      --accent-hover: var(--accent-hover-dark);
      --header-bg: var(--header-bg-dark);
      --header-border: var(--header-border-dark);
      --footer-bg: var(--footer-bg-dark);
      --footer-text: var(--footer-text-dark);
      --card-bg: var(--card-bg-dark);
      --card-border: var(--border-dark);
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
      text-decoration: none;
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

    nav a:hover {
      color: var(--accent-color);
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
      background-color: var(--accent-color);
      color: var(--bg-color);
      border-color: var(--accent-color);
    }

    /* Loading Animation */
    .loading-screen {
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
      transition: opacity 0.5s ease, visibility 0.5s ease;
    }

    .loading-screen.hidden {
      opacity: 0;
      visibility: hidden;
    }

    .loading-logo {
      font-family: 'Didot', serif;
      font-size: 3rem;
      font-weight: 700;
      letter-spacing: 0.3em;
      color: var(--accent-color);
      text-transform: uppercase;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { opacity: 0.3; }
      50% { opacity: 1; }
      100% { opacity: 0.3; }
    }

    /* Video Hero Section */
    .video-hero-section {
      position: relative;
      height: 100vh;
      width: 100%;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
    }

    .video-hero-section video {
      position: absolute;
      top: 50%;
      left: 50%;
      min-width: 100%;
      min-height: 100%;
      width: auto;
      height: auto;
      z-index: -1;
      transform: translateX(-50%) translateY(-50%);
      object-fit: cover;
    }

    .video-hero-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      padding: 20px;
    }

    .hero-content .subtitle {
      font-family: 'Montserrat', sans-serif;
      font-size: 1rem;
      font-weight: 500;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.8);
      margin-bottom: 0.5rem;
    }

    .hero-content h1 {
      font-family: 'Didot', serif;
      font-size: 4.5rem;
      font-weight: bold;
      margin-bottom: 1.5rem;
      line-height: 1.1;
    }

    .hero-content .btn-discover {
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
    }

    .hero-content .btn-discover:hover {
      background-color: rgba(255, 255, 255, 0.9);
      color: #000;
      border-color: #fff;
    }

    /* Categories Section */
    .categories-section {
      padding: 4rem 2rem;
      background-color: var(--bg-color);
    }

    .categories-container {
      max-width: 1200px;
      margin: 0 auto;
    }

    .section-title {
      font-family: 'Didot', serif;
      font-size: 3rem;
      text-align: center;
      margin-bottom: 3rem;
      color: var(--text-color);
    }

    .categories-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 2rem;
    }

    .category-card {
      background-color: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius: 12px;
      overflow: hidden;
      text-decoration: none;
      color: inherit;
      transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
                  box-shadow 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
                  background-color 0.4s ease;
      position: relative;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 0.8s ease forwards;
    }

    body.dark .category-card {
      background-color: var(--card-bg-dark);
      border: 1px solid var(--border-dark);
    }

    .category-card:hover {
      transform: translateY(-12px) scale(1.02);
      box-shadow: 0 20px 40px rgba(0,0,0,0.15), 0 8px 16px rgba(191, 161, 74, 0.1);
      text-decoration: none;
      color: inherit;
    }

    .category-image {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .category-card:hover .category-image {
      transform: scale(1.08);
    }

    .category-content {
      padding: 1.5rem;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }

    .category-title {
      font-family: 'Didot', serif;
      font-size: 1.5rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      color: var(--accent-light);
      transition: color 0.3s ease, transform 0.3s ease;
    }

    body.dark .category-title {
      color: var(--accent-dark);
    }

    .category-card:hover .category-title {
      transform: translateX(5px);
    }

    .category-description {
      color: var(--text-light);
      line-height: 1.6;
      margin-bottom: 1rem;
      flex-grow: 1;
      transition: opacity 0.3s ease;
    }

    body.dark .category-description {
      color: var(--text-dark);
    }

    .category-card:hover .category-description {
      opacity: 0.9;
    }

    .category-link {
      color: var(--accent-light);
      text-decoration: none;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      font-size: 0.9rem;
      transition: color 0.3s ease, transform 0.3s ease;
      display: inline-block;
    }

    body.dark .category-link {
      color: var(--accent-dark);
    }

    .category-link:hover {
      color: var(--accent-hover-light);
      text-decoration: none;
      transform: translateX(8px);
    }

    body.dark .category-link:hover {
      color: var(--accent-hover-dark);
    }

    /* Footer */
    footer {
      background-color: var(--footer-bg-light);
      color: var(--footer-text-light);
      text-align: center;
      padding: 2rem 1rem;
      margin-top: auto;
    }

    body.dark footer {
      background-color: var(--footer-bg-dark);
      color: var(--footer-text-dark);
    }

    /* Fade-in animation for category cards */
    .category-card:nth-child(1) { animation-delay: 0.1s; }
    .category-card:nth-child(2) { animation-delay: 0.3s; }
    .category-card:nth-child(3) { animation-delay: 0.5s; }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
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
      .hero-content h1 {
        font-size: 2.5rem;
      }
      .section-title {
        font-size: 2rem;
      }
      .categories-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }
      .categories-section {
        padding: 2rem 1rem;
      }
    }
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
    <a href="Rest/index.php" class="logo">THE VAULT</a>
    <nav>
      <a href="Rest/index.php">Home</a>
      <a href="Rest/categorieen.php">Categorieën</a>
      <a href="over-ons/over-ons.php">Over ons</a>
      <?php if (isLoggedIn()): ?>
          <a href="auth/dashboard.php">Account</a> | <a href="auth/mijn_biedingen.php">Mijn Biedingen</a> | <a href="auth/logout.php">Logout</a>
      <?php else: ?>
          <a href="auth/login.php">Login</a> | <a href="auth/register.php">Register</a>
      <?php endif; ?>
      <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
    </nav>
  </header>

<main class="content-wrapper">
  <section class="hero">
    <div class="hero-video-container">
      <video autoplay muted loop playsinline class="hero-video">
        <source src="Videos/hero video.mp4" type="video/mp4">
      </video>
    </div>
    <div class="hero-content">
      <h1>Exclusieve Luxeproducten<br>voor de Elite</h1>
      <p>Ontdek de meest exclusieve horloges, auto's en jachten</p>
      <a href="Rest/categorieen.php" class="btn btn-primary">Bekijk aanbod</a>
    </div>
  </section>

  <section class="products container">
    <h2>Uitgelichte Producten</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card product-card">
          <a href="jachten/jacht-detail-benetti-60.html">
            <img src="images1/benetti buiten.jpg" alt="Benetti 60" />
          </a>
          <div class="card-body">
            <h5 class="card-title">Benetti 60</h5>
            <p class="card-text">Een meesterwerk van Italiaans design en verfijning.</p>
          </div>
          <div class="card-footer bg-transparent border-top-0">
            <div class="d-flex justify-content-end">
              <a href="jachten/jacht-detail-benetti-60.html" class="btn btn-outline-primary">Bekijk</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card product-card">
          <a href="horloge/rolex-datejust-detail.php">
            <img src="images/rolex.jpeg" alt="Rolex Datejust" />
          </a>
          <div class="card-body">
            <h5 class="card-title">Rolex Datejust</h5>
            <p class="card-text">Tijdloos design met perfecte precisie en elegantie.</p>
            <div class="card-footer bg-transparent border-top-0">
              <div class="d-flex justify-content-end">
                <a href="horloge/rolex-datejust-detail.php" class="btn btn-outline-primary">Bekijk</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card product-card">
          <a href="auto's/bugatti-chiron-detail.php">
            <img src="images/auto's/bugatticar1.jpg" alt="Bugatti Chiron" />
          </a>
          <div class="card-body">
            <h5 class="card-title">Bugatti Chiron</h5>
            <p class="card-text">Ultieme superwagen met ongekende kracht en prestaties.</p>
            <div class="card-footer bg-transparent border-top-0">
              <div class="d-flex justify-content-end">
                <a href="auto's/bugatti-chiron-detail.php" class="btn btn-outline-primary">Bekijk</a>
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
          <img src="images/auto's/uruscar1.jpg" alt="Luxe Auto's" />
          <div class="category-overlay">
            <h3>Luxe Auto's</h3>
            <a href="auto's/autos.php" class="btn btn-outline-light">Ontdek</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="category-card">
          <img src="images1/boot1.jpg" alt="Jachten" />
          <div class="category-overlay">
            <h3>Jachten</h3>
            <a href="jachten/jachten.php" class="btn btn-outline-light">Ontdek</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="category-card">
          <img src="images/Watch6.jpg" alt="Horloges" />
          <div class="category-overlay">
            <h3>Horloges</h3>
            <a href="horloge/horloges.php" class="btn btn-outline-light">Ontdek</a>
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
            <img src="images1/lamborghini binnen.jpg" alt="The Vault Experience" class="img-fluid rounded">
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
            <li><a href="auto's/autos.php">Luxury Auto's</a></li>
            <li><a href="jachten/jachten.php">Exclusieve Jachten</a></li>
            <li><a href="horloge/horloges.php">Horloges</a></li>
            <li><a href="#">Contact</a></li>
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
  // Loading Animation
  window.addEventListener('load', function() {
    setTimeout(function() {
      const loadingScreen = document.getElementById('loadingScreen');
      loadingScreen.classList.add('hidden');
    }, 2000); // Show loading for 2 seconds
  });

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