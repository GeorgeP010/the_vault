<?php require_once '../assets/includes/config.php'; ?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>The Vault - Over Ons</title>

  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
        --footer-bg: var(--footer-bg-light); --footer-text: var(--footer-text-light); --card-bg: var(--card-bg-light);
    }
    body.dark {
        --bg-color: var(--bg-dark); --text-color: var(--text-dark); --accent-color: var(--accent-dark);
        --accent-hover: var(--accent-hover-dark); --header-bg: var(--header-bg-dark); --header-border: var(--header-border-dark);
        --footer-bg: var(--footer-bg-dark); --footer-text: var(--footer-text-dark); --card-bg: var(--card-bg-dark);
    }
    main { flex-grow: 1; }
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
    
    .page-title {
        font-family: 'Didot', serif;
        font-size: 4rem;
        text-align: center;
        margin: 3rem 0;
        color: var(--accent-color);
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 1s ease forwards 0.3s;
    }
    
    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .team-section-container {
        padding: 4rem 2rem;
    }
    .team-section {
        max-width: 1200px;
        margin: auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2.5rem;
    }
    .team-member {
        background-color: transparent;
        border: none;
        text-align: center;
        padding: 1rem;
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }
    .team-member.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
    .team-member .team-image-wrapper {
        position: relative;
        margin-bottom: 1.5rem;
    }
    .team-member img {
        width: 180px;
        height: 180px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid var(--border-dark);
        padding: 5px;
        background-color: var(--bg-color);
        transition: transform 0.4s ease;
    }
    .team-member:hover img {
        transform: scale(1.05);
    }
    .team-member h3 {
        font-family: 'Didot', serif;
        font-size: 2rem;
        margin-bottom: 0.25rem;
    }
    .team-member p.role {
        font-weight: 700;
        color: var(--accent-color);
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        font-size: 0.8rem;
    }
    .team-member p.bio {
        font-size: 0.95rem;
        line-height: 1.6;
        opacity: 0.7;
        margin-bottom: 1.5rem;
    }
    .social-links a {
        color: var(--text-color);
        margin: 0 0.75rem;
        font-size: 1.2rem;
        transition: color 0.3s ease, transform 0.3s ease;
        opacity: 0.6;
    }
    .social-links a:hover {
        color: var(--accent-color);
        transform: translateY(-3px);
        opacity: 1;
    }
    footer { 
        background-color: var(--footer-bg); color: var(--footer-text); 
        text-align: center; padding: 2rem 1rem;
    }

    /* About The Vault Section */
    .about-section {
        padding: 4rem 2rem;
        background: linear-gradient(135deg, var(--bg-color) 0%, rgba(191, 161, 74, 0.05) 100%);
    }

    .about-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
        margin-bottom: 4rem;
    }

    .about-content {
        opacity: 0;
        transform: translateX(-30px);
        animation: fadeInLeft 1s ease forwards 0.5s;
    }

    @keyframes fadeInLeft {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .about-title {
        font-family: 'Didot', serif;
        font-size: 3rem;
        color: var(--accent-color);
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .about-subtitle {
        font-size: 1.2rem;
        color: var(--accent-color);
        margin-bottom: 2rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    .about-description {
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 2rem;
        opacity: 0.9;
    }

    .about-image {
        opacity: 0;
        transform: translateX(30px);
        animation: fadeInRight 1s ease forwards 0.7s;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        min-height: 220px;
    }

    @keyframes fadeInRight {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .about-image .the-vault-logo-text {
        font-family: 'Didot', serif;
        font-size: 4.5rem;
        color: var(--accent-color);
        letter-spacing: 0.12em;
        font-weight: 700;
        margin: 0 auto;
        text-shadow: 0 4px 24px rgba(191,161,74,0.08);
        line-height: 1.1;
        transition: font-size 0.3s;
    }

    @media (max-width: 768px) {
        .about-image .the-vault-logo-text {
            font-size: 2.5rem;
        }
        .about-image {
            min-height: 120px;
        }
    }

    /* Values Section */
    .values-section {
        padding: 4rem 2rem;
        background-color: var(--bg-color);
    }

    .values-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .values-title {
        font-family: 'Didot', serif;
        font-size: 2.5rem;
        text-align: center;
        color: var(--accent-color);
        margin-bottom: 3rem;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 1s ease forwards 0.9s;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .value-card {
        background: linear-gradient(135deg, var(--card-bg) 0%, rgba(191, 161, 74, 0.05) 100%);
        border: 1px solid var(--border-light);
        border-radius: 15px;
        padding: 2.5rem;
        text-align: center;
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
                    box-shadow 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 0.8s ease forwards;
    }

    body.dark .value-card {
        border: 1px solid var(--border-dark);
    }

    .value-card:nth-child(1) { animation-delay: 1.1s; }
    .value-card:nth-child(2) { animation-delay: 1.3s; }
    .value-card:nth-child(3) { animation-delay: 1.5s; }

    .value-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15), 0 8px 16px rgba(191, 161, 74, 0.1);
    }

    .value-icon {
        font-size: 3rem;
        color: var(--accent-color);
        margin-bottom: 1.5rem;
        transition: transform 0.3s ease;
    }

    .value-card:hover .value-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .value-title {
        font-family: 'Didot', serif;
        font-size: 1.5rem;
        color: var(--accent-color);
        margin-bottom: 1rem;
    }

    .value-description {
        font-size: 1rem;
        line-height: 1.6;
        opacity: 0.8;
    }

    /* Stats Section */
    .stats-section {
        padding: 4rem 2rem;
        background: linear-gradient(135deg, rgba(191, 161, 74, 0.05) 0%, var(--bg-color) 100%);
    }

    .stats-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .stats-title {
        font-family: 'Didot', serif;
        font-size: 2.5rem;
        text-align: center;
        color: var(--accent-color);
        margin-bottom: 3rem;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 1s ease forwards 1.7s;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
    }

    .stat-item {
        text-align: center;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 0.8s ease forwards;
    }

    .stat-item:nth-child(1) { animation-delay: 1.9s; }
    .stat-item:nth-child(2) { animation-delay: 2.1s; }
    .stat-item:nth-child(3) { animation-delay: 2.3s; }
    .stat-item:nth-child(4) { animation-delay: 2.5s; }

    .stat-number {
        font-family: 'Didot', serif;
        font-size: 3rem;
        font-weight: 700;
        color: var(--accent-color);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        opacity: 0.8;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-title {
            font-size: 2.5rem;
            margin: 2rem 0;
        }

        .about-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .about-title {
            font-size: 2rem;
        }

        .about-subtitle {
            font-size: 1rem;
        }

        .about-description {
            font-size: 1rem;
        }

        .values-title, .stats-title {
            font-size: 2rem;
        }

        .values-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .stat-number {
            font-size: 2rem;
        }

        .team-section {
            grid-template-columns: 1fr;
        }

        header {
            padding: 1rem 2rem;
            flex-direction: column;
            gap: 1rem;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
        }

        nav a {
            margin-left: 0;
            font-size: 0.9rem;
        }

        #theme-toggle {
            margin-left: 0;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .about-section, .values-section, .stats-section {
            padding: 2rem 1rem;
        }

        .value-card {
            padding: 1.5rem;
        }

        .stat-number {
            font-size: 1.8rem;
        }
    }
  </style>
</head>
<body>

<header>
    <a href="../Rest/index.php" class="logo">THE VAULT</a>
    <nav>
      <a href="../Rest/index.php">Home</a>
      <a href="../Rest/categorieen.php">Categorieën</a>
      <a href="over-ons.php">Over ons</a>
      <?php if (isLoggedIn()): ?>
          <a href="../auth/dashboard.php">Account</a> | <a href="../auth/mijn_biedingen.php">Mijn Biedingen</a> | <a href="../auth/logout.php">Logout</a>
      <?php else: ?>
          <a href="../auth/login.php">Login</a> | <a href="../auth/register.php">Register</a>
      <?php endif; ?>
      <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
    </nav>
</header>

<main>
    <h1 class="page-title">Over The Vault</h1>

    <!-- About The Vault Section -->
    <section class="about-section">
        <div class="about-container">
            <div class="about-grid">
                <div class="about-content">
                    <h2 class="about-title">Welkom bij The Vault</h2>
                    <p class="about-subtitle">Luxe • Passie • Studentenpower</p>
                    <p class="about-description">
                        Wij zijn een groep studenten met een passie voor mooie dingen. Op The Vault vind je een selectie van de meest bijzondere horloges, auto's en jachten die we samen hebben verzameld. Geen grote bedrijven, maar gewoon een enthousiast team dat luxe bereikbaar en leuk wil maken.
                    </p>
                    <p class="about-description">
                        Alles wat je ziet is echt, en we doen ons best om alles zo goed mogelijk te regelen. Heb je vragen of wil je iets weten? Stuur ons gerust een berichtje!
                    </p>
                </div>
                <div class="about-image">
                    <div class="the-vault-logo-text">THE VAULT</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="values-container">
            <h2 class="values-title">Onze Waarden</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">🏆</div>
                    <h3 class="value-title">Exclusiviteit</h3>
                    <p class="value-description">
                        We hebben maar 14 exclusieve items, dus alles wat je ziet is écht speciaal en uniek.
                    </p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🔒</div>
                    <h3 class="value-title">Echt = Echt</h3>
                    <p class="value-description">
                        We checken alles zelf en zorgen dat je krijgt wat je verwacht. Geen nep, geen gedoe.
                    </p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🤝</div>
                    <h3 class="value-title">Persoonlijk Contact</h3>
                    <p class="value-description">
                        Je praat gewoon met ons, niet met een robot. We helpen je graag en reageren snel.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-container">
            <h2 class="stats-title">The Vault in Cijfers</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">14</div>
                    <div class="stat-label">Exclusieve Items</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Echt &amp; Gecheckt</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Contact Mogelijk</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section-container">
        <h2 class="page-title">Ons Team</h2>
        <div class="team-section">
            <div class="team-member">
                <div class="team-image-wrapper"><img src="../images/george.jpg" alt="Teamlid 1"></div>
                <h3>George</h3>
                <p class="role">Designer</p>
                <p class="bio">George is het brein achter de look en feel van The Vault. Hij heeft de UI/UX ontworpen en zorgt ervoor dat de website een naadloze en luxueuze ervaring biedt.</p>
                <div class="social-links">
                    <a href="https://www.instagram.com/georgee_pl/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="team-member">
                <div class="team-image-wrapper"><img src="../images/jente.jpeg" alt="Teamlid 2"></div>
                <h3>Jente</h3>
                <p class="role">Productdirecteur</p>
                <p class="bio">Jente zorgt ervoor dat onze producten een prachtige uitstraling hebben en is verantwoordelijk voor de productdatabase. Hij is de drijvende kracht achter de presentatie van onze exclusieve collecties.</p>
                <div class="social-links">
                    <a href="https://www.instagram.com/jentehwk/?utm_source=ig_web_button_share_sheet" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="team-member">
                <div class="team-image-wrapper"><img src="../images/edmilson.png" alt="Teamlid 3"></div>
                <h3>Edmilson</h3>
                <p class="role">Lead Developer</p>
                <p class="bio">Edmilson is de technische kracht achter de gebruikersfunctionaliteit. Hij heeft het inlog- en registratiesysteem ontwikkeld en ervoor gezorgd dat klanten hun biedingen kunnen inzien.</p>
                <div class="social-links">
                    <a href="https://www.instagram.com/saintzeth?utm_source=ig_web_button_share_sheet&igsh=ZnpvdXJlZWJmaHI2" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer>
  &copy; 2025 The Vault — Alle rechten voorbehouden.
</footer>

<script>
    const themeToggle = document.getElementById('theme-toggle');
    const body = document.body;
    themeToggle.addEventListener('click', () => {
        body.classList.toggle('dark');
        const theme = body.classList.contains('dark') ? 'dark' : 'light';
        localStorage.setItem('theme', theme);
        themeToggle.textContent = theme === 'dark' ? '☀️' : '🌙';
    });
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark');
        themeToggle.textContent = '☀️';
    } else {
        themeToggle.textContent = '🌙';
    }

    // Animate on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    }, {
        threshold: 0.1
    });

    const teamMembers = document.querySelectorAll('.team-member');
    teamMembers.forEach(member => {
        observer.observe(member);
        // Add a staggered delay
        const delay = member.getAttribute('data-delay');
        if(delay) {
            member.style.transitionDelay = delay;
        }
    });
    
    // Add staggered delay to team members
    document.querySelectorAll('.team-member').forEach((member, index) => {
        member.style.transitionDelay = `${index * 100}ms`;
    });

</script>

</body>
</html> 