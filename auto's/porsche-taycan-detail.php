<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../assets/includes/config.php';

// --- Database Connection & Data Fetching ---
$auto = null;
$bids = [];
$hoogste_bod = 0;
$error_message = '';
$auto_id = 1; // Hardcoded for Porsche Taycan

try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM autos WHERE id = ?");
    $stmt->execute([$auto_id]);
    $auto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$auto) {
        die("De opgevraagde auto kon niet worden gevonden. Controleer of de database correct is ingesteld door <a href='../assets/includes/setup_database.php'>het setup-script</a> uit te voeren.");
    }

    $stmt_bod = $pdo->prepare("SELECT MAX(bedrag) as hoogste_bod FROM auto_biedingen WHERE auto_id = ?");
    $stmt_bod->execute([$auto_id]);
    $result = $stmt_bod->fetch(PDO::FETCH_ASSOC);
    $hoogste_bod = $result['hoogste_bod'] > 0 ? $result['hoogste_bod'] : $auto['startprijs'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bidAmount'])) {
        if (!isLoggedIn()) {
            $error_message = "U moet ingelogd zijn om een bod te kunnen plaatsen. <a href='../auth/login.php'>Log hier in</a>.";
        } else {
            $bid_amount = filter_input(INPUT_POST, 'bidAmount', FILTER_VALIDATE_FLOAT);
            $min_bid = $hoogste_bod + 1000;
            if ($bid_amount && $bid_amount >= $min_bid) {
                $stmt_insert = $pdo->prepare("INSERT INTO auto_biedingen (auto_id, user_id, bedrag, datum) VALUES (?, ?, ?, datetime('now'))");
                if ($stmt_insert->execute([$auto_id, $_SESSION['user_id'], $bid_amount])) {
                    header("Location: " . $_SERVER['PHP_SELF']);
                    exit;
                }
            } else {
                $error_message = "Uw bod moet minimaal €" . number_format($min_bid, 0, ',', '.') . " zijn.";
            }
        }
    }

    $stmt_bids = $pdo->prepare("
        SELECT b.bedrag, b.datum, u.naam 
        FROM auto_biedingen b JOIN users u ON b.user_id = u.id 
        WHERE b.auto_id = ? ORDER BY b.datum DESC LIMIT 5");
    $stmt_bids->execute([$auto_id]);
    $bids = $stmt_bids->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Databasefout: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>The Vault - <?php echo htmlspecialchars($auto['naam']); ?></title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    /* Consistent CSS variables (copied from existing pages) */
    :root {
      --bg-color: #f8f9fa; 
      --text-color: #111;
      --accent-color: #bfa14a;
      --accent-hover: #9a7f36;
      --header-bg: #fff; 
      --header-border: #e0e0e0;
      --footer-bg: #111;
      --footer-text: #ccc;
      --card-bg: #fff; 
      --card-border: #e9ecef;
      --button-primary-bg: var(--accent-color);
      --button-primary-text: #fff;
      --button-primary-hover-bg: var(--accent-hover);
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
      color: var(--text-color);
      cursor: default;
      user-select: none;
      text-transform: uppercase;
      transition: color 0.5s ease;
      text-decoration: none;
    }
    nav a {
      color: var(--text-color);
      text-decoration: none;
      font-weight: 500;
      margin-left: 3rem;
      font-size: 1rem;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      transition: color 0.3s ease;
    }
    nav a:hover {
      color: var(--accent-color);
    }
    
    .content-wrapper {
      flex-grow: 1; 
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

    #theme-toggle {
      background: none;
      border: 1px solid var(--text-color);
      color: var(--text-color);
      padding: 0.5rem 0.8rem;
      margin-left: 3rem;
      font-size: 1rem; 
      cursor: pointer;
      border-radius: 5px;
      transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
      text-transform: uppercase; 
      letter-spacing: 0.1em;
    }
    #theme-toggle:hover {
      background-color: var(--accent-color);
      color: var(--bg-color); 
      border-color: var(--accent-color);
    }
    body.dark #theme-toggle {
      border-color: var(--text-color); 
      color: var(--text-color);
    }
    body.dark #theme-toggle:hover {
      background-color: var(--accent-color);
      color: #121212; 
      border-color: var(--accent-color);
    }

    /* Car Detail Page Specific Styles */
    .car-detail-hero {
      position: relative;
      height: 70vh; 
      background-color: #282828; 
      display: flex;
      flex-direction: column; 
      align-items: center;
      justify-content: center; 
      text-align: center;
      color: #fff; 
      overflow: hidden; 
    }

    .hero-video-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 0; /* Ensure video is in the background */
    }
    .hero-video-background video {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Cover the area, cropping if necessary */
    }

    @keyframes slideInUpFade {
      from {
        opacity: 0;
        transform: translate(-50%, 30px); /* Start slightly lower */
      }
      to {
        opacity: 1;
        transform: translate(-50%, 0); /* End at original position */
      }
    }

    .car-detail-hero .hero-car-name {
        font-family: 'Didot', serif; 
        font-size: 6rem; /* Adjusted for balance */
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #fff; /* Ensure contrast */
        text-shadow: 2px 2px 8px rgba(0,0,0,0.7); /* Add pop to text */
        position: relative; 
        z-index: 2; /* Above car image */
    }
    .car-detail-hero .hero-car-image {
        position: absolute;
        bottom: 0; 
        left: 50%;
        transform: translateX(-50%);
        max-width: 85%; /* Slightly larger */
        max-height: 85%; /* Slightly larger */
        z-index: 1; /* Above background, below name */
        object-fit: contain; /* Maintain car aspect ratio */
        animation: slideInUpFade 1s ease-out 0.3s backwards; /* Applied here instead */
    }

    .car-info-section {
        padding: 3rem 2rem;
        max-width: 1100px;
        margin: 0 auto;
        text-align: center;
    }
    .car-info-section .model-name-main {
        font-family: 'Didot', serif;
        font-size: 3.5rem;
        color: var(--text-color);
        margin-bottom: 0.5rem;
    }
    .car-info-section .model-subtitle {
        font-family: 'Montserrat', sans-serif;
        font-size: 1.2rem;
        color: var(--text-color);
        opacity: 0.8;
        margin-bottom: 0.5rem;
    }
    .car-info-section .model-price {
        font-family: 'Montserrat', sans-serif;
        font-size: 1.8rem;
        font-weight: bold;
        color: var(--accent-color);
        margin-bottom: 2rem;
    }
    
    .product-detail-wireframe {
        display: flex;
        gap: 2rem;
        padding: 2rem 0;
        margin-bottom: 3rem;
        max-width: 1200px; /* Different max-width potentially */
        margin-left: auto;
        margin-right: auto;
    }
    .product-detail-wireframe .main-image-container {
        flex: 0 0 60%;
        background-color: var(--card-bg); /* Changed from #e0e0e0 for consistency */
        min-height: 400px; /* Placeholder */
        display: flex; align-items: center; justify-content: center;
        overflow: hidden; /* Good practice with object-fit: cover */
    }
    .product-detail-wireframe .main-image-container img {
        width: 100%; /* Ensure it tries to fill container width */
        height: 100%; /* Ensure it tries to fill container height */
        object-fit: cover; /* Changed from contain */
    }
    .product-detail-wireframe .info-column {
        flex: 0 0 35%;
        display: flex; flex-direction: column;
    }
    .info-column .product-title-wf {
        font-family: 'Didot', serif;
        font-size: 2.5rem; margin-bottom: 0.5rem; color: var(--text-color);
    }
    .info-column .product-desc-wf {
        font-size: 1rem; margin-bottom: 1rem; color: var(--text-color); opacity: 0.8;
    }
    
    .thumbnail-gallery {
        display: flex; gap: 1rem; margin-top: 2rem; justify-content: center;
    }
    .thumbnail-gallery .thumb {
        width: 100px; /* Increased width */
        height: 75px; /* Increased height */
        background-color: var(--card-bg); /* Use card background for consistency */
        border: 1px solid var(--card-border); 
        cursor: pointer; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        overflow:hidden;
        transition: border-color 0.3s ease;
    }
    .thumbnail-gallery .thumb:hover {
        border-color: var(--accent-color);
    }
    .thumbnail-gallery .thumb img {
        width:100%; /* Explicitly set width */
        height:100%; /* Explicitly set height */
        object-fit:cover; /* Changed back to cover to fill the box */
    }

    .bidding-section-container {
      border: 1px solid var(--accent-color) !important; /* Force golden border */
      padding: 1.5rem;
      border-radius: 8px;
      margin-top: 1.5rem;
      background-color: var(--card-bg);
    }

    .bidding-section-container h4 {
        color: var(--accent-color);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .bidding-section-container .current-bid-amount {
        color: var(--accent-color);
    }
    .bidding-section-container hr {
        border-top: 1px solid var(--accent-color);
        opacity: 0.35;
    }

    .technical-design-section {
      padding: 3rem 2rem; /* Consistent with car-info-section */
      max-width: 1200px; /* Increased max-width for this specific section */
      margin: 3rem auto 6rem; /* Increased bottom margin to 6rem */
      border-top: 1px solid var(--card-border);
      border-bottom: 1px solid var(--card-border);
    }

    .technical-design-section .section-title {
      font-family: 'Didot', serif;
      font-size: 2.8rem; /* Prominent title */
      color: var(--text-color);
      text-align: center;
      margin-bottom: 3rem;
      text-transform: uppercase;
      letter-spacing: 0.1em;
    }
    .technical-specs-split {
      display: flex;
      align-items: center; /* Vertically align items */
      gap: 3rem; /* Space between text and image */
      margin-bottom: 4rem; /* Space before the next part */
    }
    .specs-column {
      flex: 1 1 40%; /* Text column takes about 40% */
      display: flex;
      flex-direction: column;
      gap: 2rem; /* Space between spec items */
    }
    .spec-item-large .spec-value-large {
      font-family: 'Didot', serif;
      font-size: 4rem; /* Very large spec value */
      font-weight: normal; /* Not bold, to match image */
      color: var(--text-color);
      line-height: 1;
      display: inline; /* To allow unit on same line */
    }
    .spec-item-large .spec-unit-small {
      font-family: 'Montserrat', sans-serif;
      font-size: 1.8rem; /* Smaller unit next to the large value */
      font-weight: normal;
      color: var(--text-color);
      opacity: 0.9;
      margin-left: 0.2em;
    }
    .spec-item-large .spec-label-large {
      font-family: 'Montserrat', sans-serif;
      font-size: 0.9rem;
      color: var(--text-color);
      opacity: 0.8;
      margin-top: 0.3rem;
      line-height: 1.4;
    }
    .image-column-split {
      flex: 1 1 55%; /* Image column takes about 55% */
      text-align: right; /* Align image to the right if container is wider */
    }
    .image-column-split img {
      max-width: 100%;
      height: auto;
      object-fit: contain;
    }
    .overfeel-section {
      display: flex;
      align-items: center;
      gap: 3rem;
      padding-top: 3rem; /* Add some space above this part */
      border-top: 1px solid var(--card-border); /* Separator line */
      margin-top: 3rem;
    }
    .overfeel-text-content {
      flex: 1 1 45%;
    }
    .overfeel-title {
      font-family: 'Didot', serif;
      font-size: 3.5rem; /* Large title */
      color: var(--text-color);
      margin-bottom: 1.5rem;
    }
    .overfeel-description {
      font-family: 'Montserrat', sans-serif;
      font-size: 1.1rem;
      line-height: 1.7;
      color: var(--text-color);
      opacity: 0.85;
      max-width: 500px;
    }
    .overfeel-images-container {
      flex: 1 1 50%;
      position: relative; /* For positioning overlapping images */
      top: -1.5rem; /* Shift the container and its contents up */
      min-height: 450px; /* Increased min-height */
    }
    .overfeel-images-container img {
      position: absolute;
      border: 5px solid var(--bg-color); /* White border effect, or use --card-bg for light/dark theme */
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      border-radius: 8px;
      transition: transform 0.3s ease;
    }
    .overfeel-images-container img:hover {
        transform: scale(1.03);
    }
    .overfeel-image-1 {
      width: 70%; /* Example size */
      top: 0;
      left: 0;
      z-index: 1;
    }
    .overfeel-image-2 {
      width: 60%; /* Example size */
      bottom: 0; /* Aligns to bottom of container */
      right: 0;
      z-index: 2; /* On top */
    }

    @media (max-width: 992px) { /* Medium devices (tablets, less than 992px) */
      header {
        padding: 1rem 2rem; /* Adjust padding for smaller screens */
      }
      .logo {
        font-size: 2rem;
      }
      .technical-specs-split, .overfeel-section {
        flex-direction: column;
        text-align: center; /* Center content when stacked */
      }
      .specs-column, .image-column-split, .overfeel-text-content, .overfeel-images-container {
        flex: 1 1 100%; /* Full width when stacked */
        text-align: center;
      }
      .product-detail-wireframe {
        flex-direction: column;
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
    <a href="../over-ons/over-ons.php">Over ons</a>
    <?php if (isLoggedIn()): ?>
        <a href="../auth/dashboard.php">Account</a>
        <a href="../auth/logout.php">Logout</a>
    <?php else: ?>
        <a href="../auth/login.php">Login</a>
    <?php endif; ?>
    <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
  </nav>
</header>

<main class="content-wrapper">
  <!-- Hero Section (Porsche Inspired) -->
  <section class="car-detail-hero"> 
    <div class="hero-video-background">
      <video autoplay loop muted playsinline poster="../images/auto's/carbc.jpg"> <!-- Added poster attribute as a fallback -->
        <source src="../Videos/porsche1.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>
    <h1 class="hero-car-name">Taycan</h1> 
    <img src="../images/auto's/carbc.jpg" alt="Porsche Taycan" class="hero-car-image"> 
  </section>

  <!-- Info Section (Porsche Inspired) -->
  <section class="car-info-section">
    <h2 class="model-name-main"><?php echo htmlspecialchars($auto['naam']); ?></h2>
    <p class="model-subtitle">Elektrisch</p>
    <p class="model-price">vanaf € <?php echo number_format($auto['startprijs'], 0, ',', '.'); ?></p>
  </section>

  <!-- Wireframe Detail Section -->
  <section class="product-detail-wireframe">
    <div class="main-image-container">
        <img src="../images/auto's/Main.jpg" alt="Porsche Taycan Studio Shot" id="mainProductImage">
    </div>
    <div class="info-column">
        <h3 class="product-title-wf"><?php echo htmlspecialchars($auto['naam']); ?></h3>
        <p class="product-desc-wf">De Taycan is klaar voor de toekomst, dankzij zijn innovatieve concept. Hij wordt gekenmerkt door de features die een Porsche altijd hebben gedefinieerd: pure emotie en maximaal rijplezier.</p>
        
        <!-- Bidding Section -->
        <div class="bidding-section-container">
            <h4 class="text-center">Bieden</h4>
            <?php if ($error_message): ?>
                <div class="alert alert-danger small p-2"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <div class="text-center mb-2">
                <p class="mb-1">Huidig bod: <strong class="current-bid-amount">€ <?php echo number_format($hoogste_bod, 0, ',', '.'); ?></strong></p>
            </div>
            <?php if (isLoggedIn()): ?>
                <form method="POST" action="">
                    <div class="mb-2">
                        <label for="bidAmount" class="form-label visually-hidden">Plaats uw bod</label>
                        <input type="number" class="form-control" id="bidAmount" name="bidAmount" placeholder="Min. bod €<?php echo number_format($hoogste_bod + 1000, 0, ',', '.'); ?>" required>
                    </div>
                    <button type="submit" class="btn w-100" style="background-color: var(--accent-color); color: var(--button-primary-text); border:none;">Plaats Bod</button>
                </form>
            <?php else: ?>
                <div class="alert alert-info small p-2 text-center"><a href="../auth/login.php">Log in</a> om een bod te plaatsen.</div>
            <?php endif; ?>
            <hr class="my-3">
            <div class="bid-history">
                <h5 class="text-center small">Recente Biedingen</h5>
                <?php if (empty($bids)): ?>
                    <p class="text-center text-muted small">Nog geen biedingen.</p>
                <?php else: ?>
                    <ul class="list-unstyled small">
                        <?php foreach ($bids as $bid): ?>
                            <li class="d-flex justify-content-between p-1">
                                <span><?php echo htmlspecialchars($bid['naam']); ?></span>
                                <strong>€ <?php echo number_format($bid['bedrag'], 0, ',', '.'); ?></strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="thumbnail-gallery">
            <div class="thumb"><img src="../images/auto's/Main.jpg" alt="Thumbnail 1"></div>
            <div class="thumb"><img src="../images/auto's/car1.jpg" alt="Thumbnail 2"></div>
            <div class="thumb"><img src="../images/auto's/car2.jpg" alt="Thumbnail 3"></div>
            <div class="thumb"><img src="../images/auto's/car3.jpg" alt="Thumbnail 4"></div>
        </div>
    </div>
  </section>
  
  <!-- Nieuwe Sectie: Technisch Ontwerp -->
  <section class="technical-design-section">
    <h2 class="section-title">Technisch Ontwerp</h2>

    <!-- Part 1: Specs & Front Car Image -->
    <div class="technical-specs-split">
      <div class="specs-column">
        <div class="spec-item-large">
          <div class="spec-value-large">2,2 <span class="spec-unit-small">s</span></div>
          <div class="spec-label-large">Acceleratie 0 - 100 km/h met Launch Control</div>
        </div>
        <div class="spec-item-large">
          <div class="spec-value-large">760 <span class="spec-unit-small">kW</span></div>
          <div class="spec-label-large">Overboostvermogen met Launch Control (kW)</div>
        </div>
        <div class="spec-item-large">
          <div class="spec-value-large">305 <span class="spec-unit-small">km/h</span></div>
          <div class="spec-label-large">Topsnelheid</div>
        </div>
      </div>
      <div class="image-column-split">
        <img src="../images/auto's/porsche-taycan-front-technical.jpg" alt="Porsche Taycan Technisch Ontwerp Voorkant">
      </div>
    </div>

    <!-- Part 2: Overlapping Images & Info -->
    <div class="overfeel-section">
      <div class="overfeel-text-content">
        <h3 class="overfeel-title">Overfeel.</h3>
        <p class="overfeel-description">
          Het overweldigende gevoel om in een geweldige elektrische sportwagen te zitten: de nieuwe Taycan maakt elektriciteit nog opwindender. Prestaties nog indrukwekkender. En het buitengewone nog opmerkelijker.
        </p>
      </div>
      <div class="overfeel-images-container">
        <img src="../images/auto's/porsche-taycan-overlap1.jpg" alt="Porsche Taycan Overfeel afbeelding 1" class="overfeel-image-1">
        <img src="../images/auto's/porsche-taycan-overlap2.jpg" alt="Porsche Taycan Overfeel afbeelding 2" class="overfeel-image-2">
      </div>
    </div>
  </section>
</main>

<footer>
  <p>&copy; 2025 The Vault — Alle rechten voorbehouden.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Dark Mode Toggle Script
  const themeToggle = document.getElementById('theme-toggle');
  const body = document.body;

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

  // Thumbnail click to change main image
  const mainImage = document.getElementById('mainProductImage');
  const thumbnails = document.querySelectorAll('.thumbnail-gallery .thumb img');

  thumbnails.forEach(thumb => {
    thumb.addEventListener('click', function() {
      mainImage.src = this.src;
      mainImage.alt = this.alt; // Update alt text as well for accessibility
    });
  });
</script>

</body>
</html> 