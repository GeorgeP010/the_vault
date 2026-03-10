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
$auto_id = 2; // Hardcoded for Lamborghini Urus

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

  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    :root {
      --bg-color: #f8f9fa; --text-color: #111; --accent-color: #bfa14a; --accent-hover: #9a7f36; --header-bg: #fff; --header-border: #e0e0e0; --footer-bg: #111; --footer-text: #ccc; --card-bg: #fff; --card-border: #e9ecef; --button-primary-bg: var(--accent-color); --button-primary-text: #fff; --button-primary-hover-bg: var(--accent-hover);
    }
    body.dark {
      --bg-color: #121212; --text-color: #eee; --accent-color: #d4af37; --accent-hover: #a5820a; --header-bg: #1c1c1c; --header-border: #333; --footer-bg: #1c1c1c; --footer-text: #ccc; --card-bg: #1f1f1f; --card-border: #333; --button-primary-bg: var(--accent-color); --button-primary-text: #121212; --button-primary-hover-bg: var(--accent-hover);
    }
    html { height: 100%; }
    body { font-family: 'Montserrat', sans-serif; background-color: var(--bg-color); color: var(--text-color); margin: 0; padding: 0; transition: background-color 0.5s ease, color 0.5s ease; display: flex; flex-direction: column; min-height: 100vh; }
    header { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 4rem; background-color: var(--header-bg); border-bottom: 1px solid var(--header-border); position: sticky; top: 0; z-index: 1000; transition: background-color 0.5s ease, border-color 0.5s ease; }
    .logo { font-family: 'Didot', serif; font-size: 2.5rem; font-weight: 700; letter-spacing: 0.2em; color: var(--text-color); cursor: default; user-select: none; text-transform: uppercase; transition: color 0.5s ease; text-decoration: none; }
    nav a { color: var(--text-color); text-decoration: none; font-weight: 500; margin-left: 3rem; font-size: 1rem; text-transform: uppercase; letter-spacing: 0.1em; transition: color 0.3s ease; }
    nav a:hover { color: var(--accent-color); }
    .content-wrapper { flex-grow: 1; }
    footer { background-color: var(--footer-bg); color: var(--footer-text); text-align: center; padding: 2rem 1rem; font-size: 0.9rem; letter-spacing: 0.05em; user-select: none; transition: background-color 0.5s ease, color 0.5s ease; border-top: 1px solid transparent; }
    body.dark footer { border-top: 1px solid var(--header-border); }
    #theme-toggle { background: none; border: 1px solid var(--text-color); color: var(--text-color); padding: 0.5rem 0.8rem; margin-left: 3rem; font-size: 1rem; cursor: pointer; border-radius: 5px; transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease; text-transform: uppercase; letter-spacing: 0.1em; }
    #theme-toggle:hover { background-color: var(--accent-color); color: var(--bg-color); border-color: var(--accent-color); }
    .car-detail-hero { position: relative; height: 70vh; background-color: #282828; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; color: #fff; overflow: hidden; }
    .hero-video-background { position: absolute; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; z-index: 0; }
    .hero-video-background video { width: 100%; height: 100%; object-fit: cover; }
    @keyframes slideInUpFade { from { opacity: 0; transform: translate(-50%, 30px); } to { opacity: 1; transform: translate(-50%, 0); } }
    .car-detail-hero .hero-car-name { font-family: 'Didot', serif; font-size: 6rem; font-weight: bold; text-transform: uppercase; letter-spacing: 0.05em; color: #fff; text-shadow: 2px 2px 8px rgba(0,0,0,0.7); position: relative; z-index: 2; }
    .car-detail-hero .hero-car-image { position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); max-width: 85%; max-height: 85%; z-index: 1; object-fit: contain; animation: slideInUpFade 1s ease-out 0.3s backwards; }
    .car-info-section { padding: 3rem 2rem; max-width: 1100px; margin: 0 auto; text-align: center; }
    .car-info-section .model-name-main { font-family: 'Didot', serif; font-size: 3.5rem; color: var(--text-color); margin-bottom: 0.5rem; }
    .car-info-section .model-subtitle { font-family: 'Montserrat', sans-serif; font-size: 1.2rem; color: var(--text-color); opacity: 0.8; margin-bottom: 0.5rem; }
    .product-detail-wireframe { display: flex; gap: 2rem; padding: 2rem 0; margin-bottom: 3rem; max-width: 1200px; margin-left: auto; margin-right: auto; }
    .product-detail-wireframe .main-image-container { flex: 0 0 60%; background-color: var(--card-bg); min-height: 400px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .product-detail-wireframe .main-image-container img { width: 100%; height: 100%; object-fit: cover; }
    .product-detail-wireframe .info-column { flex: 0 0 35%; display: flex; flex-direction: column; }
    .info-column .product-title-wf { font-family: 'Didot', serif; font-size: 2.5rem; margin-bottom: 0.5rem; color: var(--text-color); }
    .info-column .product-desc-wf { font-size: 1rem; margin-bottom: 1rem; color: var(--text-color); opacity: 0.8; }
    .thumbnail-gallery { display: flex; gap: 1rem; margin-top: 2rem; margin-bottom:2rem; justify-content: center; }
    .thumbnail-gallery .thumb { width: 100px; height: 75px; background-color: var(--card-bg); border: 1px solid var(--card-border); cursor: pointer; display: flex; align-items: center; justify-content: center; overflow:hidden; transition: border-color 0.3s ease; }
    .thumbnail-gallery .thumb:hover { border-color: var(--accent-color); }
    .thumbnail-gallery .thumb img { width:100%; height:100%; object-fit:cover; }
    .technical-design-section { padding: 3rem 2rem; max-width: 1200px; margin: 3rem auto 6rem; border-top: 1px solid var(--card-border); border-bottom: 1px solid var(--card-border); }
    .technical-design-section .section-title { font-family: 'Didot', serif; font-size: 2.8rem; color: var(--text-color); text-align: center; margin-bottom: 3rem; text-transform: uppercase; letter-spacing: 0.1em; }
    .technical-specs-split { display: flex; align-items: center; gap: 3rem; margin-bottom: 4rem; }
    .specs-column { flex: 1 1 40%; display: flex; flex-direction: column; gap: 2rem; }
    .spec-item-large .spec-value-large { font-family: 'Didot', serif; font-size: 4rem; font-weight: normal; color: var(--text-color); line-height: 1; display: inline; }
    .spec-item-large .spec-unit-small { font-family: 'Montserrat', sans-serif; font-size: 1.8rem; font-weight: normal; color: var(--text-color); opacity: 0.9; margin-left: 0.2em; }
    .spec-item-large .spec-label-large { font-family: 'Montserrat', sans-serif; font-size: 0.9rem; color: var(--text-color); opacity: 0.8; margin-top: 0.3rem; line-height: 1.4; }
    .spec-note { font-family: 'Montserrat', sans-serif; font-size: 0.8rem; color: var(--text-color); opacity: 0.7; margin-top: 1rem; }
    .image-column-split { flex: 1 1 55%; text-align: right; }
    .image-column-split img { max-width: 100%; height: auto; object-fit: contain; }
    .overfeel-section { display: flex; align-items: center; gap: 3rem; padding-top: 3rem; border-top: 1px solid var(--card-border); margin-top: 3rem; }
    .overfeel-text-content { flex: 1 1 45%; }
    .overfeel-title { font-family: 'Didot', serif; font-size: 3.5rem; color: var(--text-color); margin-bottom: 1.5rem; }
    .overfeel-description { font-family: 'Montserrat', sans-serif; font-size: 1.1rem; line-height: 1.7; color: var(--text-color); opacity: 0.85; max-width: 500px; }
    .overfeel-images-container { flex: 1 1 50%; position: relative; top: -1.5rem; min-height: 450px; }
    .overfeel-images-container img { position: absolute; border: 5px solid var(--bg-color); box-shadow: 0 10px 25px rgba(0,0,0,0.15); border-radius: 8px; transition: transform 0.3s ease; }
    .overfeel-images-container img:hover { transform: scale(1.03); }
    .overfeel-image-1 { width: 70%; top: 0; left: 0; z-index: 1; }
    .overfeel-image-2 { width: 60%; bottom: 0; right: 0; z-index: 2; }
    .bidding-section-wrapper { padding: 0 2rem; max-width: 1200px; margin: -2rem auto 3rem auto; }
    .bidding-section { background-color: var(--card-bg); border: 1px solid var(--accent-color); padding: 2.5rem; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    .bidding-section h3 { font-family: 'Didot', serif; font-weight: 700; color: var(--accent-color); border-bottom: 2px solid var(--accent-color); padding-bottom: 0.8rem; margin-bottom: 1.5rem; }
    .bid-form .form-label { font-weight: 700; }
    .bid-form .btn-primary { background-color: var(--accent-color); border-color: var(--accent-color); color: var(--button-primary-text); font-weight: 700; letter-spacing: 0.05em; transition: background-color 0.3s ease, border-color 0.3s ease; }
    body.dark .bid-form .btn-primary { color: #121212; }
    .bid-form .btn-primary:hover { background-color: var(--accent-hover); border-color: var(--accent-hover); }
    .bid-history-list .list-group-item { background-color: transparent; border-color: rgba(212, 175, 55, 0.3); }
    @media (max-width: 992px) { .technical-specs-split, .overfeel-section { flex-direction: column; text-align: center; } .specs-column, .image-column-split, .overfeel-text-content, .overfeel-images-container { flex: 1 1 100%; text-align: center; } .image-column-split img { margin: 0 auto; } .overfeel-images-container { margin-top: 2rem; min-height: 300px; } .overfeel-images-container img { position: relative; display: block; margin: 0 auto 1rem; width: 80%; } .overfeel-image-1, .overfeel-image-2 { top: auto; left: auto; bottom:auto; right:auto; } }
    @media (max-width: 768px) { .car-detail-hero { height: 50vh; } .car-detail-hero .hero-car-name { font-size: 3.5rem; } .product-detail-wireframe { flex-direction: column; align-items: center; } .product-detail-wireframe .main-image-container, .product-detail-wireframe .info-column { flex: 1 1 100%; width: 90%; } .thumbnail-gallery { justify-content: flex-start; flex-wrap: wrap; } .thumbnail-gallery .thumb { width: 80px; height: 60px; } }
    .bidding-section-container {
      border: 1px solid var(--accent-color) !important;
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
    /* Breadcrumbs V5 (overgenomen van jachten) */
    .breadcrumb-nav-v5 {
        padding: 1rem 1.5rem;
        margin-bottom: 0;
        font-size: 0.95rem;
        background-color: var(--card-bg);
        border-bottom: 1px solid var(--card-border);
    }
    body.dark .breadcrumb-nav-v5 {
        background-color: var(--header-bg-dark);
    }
    .breadcrumb-nav-v5 .breadcrumb {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
    }
    .breadcrumb-nav-v5 .breadcrumb-item a {
        color: var(--accent-color);
        text-decoration: none;
        font-weight: 600;
    }
    .breadcrumb-nav-v5 .breadcrumb-item.active {
        color: var(--text-color);
        opacity: 0.7;
        font-weight: 600;
    }
    .breadcrumb-nav-v5 .breadcrumb-item + .breadcrumb-item::before {
        content: "/";
        padding: 0 0.5rem;
        color: var(--text-color);
        opacity: 0.5;
    }
  </style>
</head>
<body class="dark">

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
  <!-- Breadcrumb in opvallende jachten-stijl -->
  <nav aria-label="breadcrumb" class="breadcrumb-nav-v5">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="autos.php">Auto's</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($auto['naam']); ?></li>
    </ol>
  </nav>

  <!-- Hero Section -->
  <section class="car-detail-hero"> 
    <div class="hero-video-background">
      <video autoplay loop muted playsinline poster="../images/auto's/urusbs.jpg">
        <source src="../Videos/lambo.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>
    <h1 class="hero-car-name"><?php echo htmlspecialchars($auto['naam']); ?></h1> 
    <img src="../images/auto's/urusbs.jpg" alt="Lamborghini Urus" class="hero-car-image">
  </section>

  <!-- Info Section -->
  <section class="car-info-section">
    <h2 class="model-name-main"><?php echo htmlspecialchars($auto['naam']); ?></h2>
    <p class="model-subtitle">Super Sport Utility Vehicle</p>
  </section>

  <!-- Wireframe Detail Section -->
  <section class="product-detail-wireframe">
    <div class="main-image-container">
        <img src="../images/auto's/uruscar1.jpg" alt="Lamborghini Urus Studio Shot" id="mainProductImage">
    </div>
    <div class="info-column">
        <h3 class="product-title-wf"><?php echo htmlspecialchars($auto['naam']); ?></h3>
        <p class="product-desc-wf">Ervaar de ziel van een supersportwagen en de functionaliteit van een SUV. De Lamborghini Urus ontketent elke weg met ongeëvenaarde prestaties en luxe.</p>
        <!-- Bidding Section (verplaatst naar hier, net als bij Taycan) -->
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
            <div class="thumb"><img src="../images/auto's/uruscar1.jpg" alt="Urus Thumbnail 1"></div>
            <div class="thumb"><img src="../images/auto's/uruscar2.jpg" alt="Urus Thumbnail 2"></div>
            <div class="thumb"><img src="../images/auto's/uruscar3.jpg" alt="Urus Thumbnail 3"></div>
            <div class="thumb"><img src="../images/auto's/uruscar4.jpg" alt="Urus Thumbnail 4"></div>
        </div>
    </div>
  </section>

  <!-- Nieuwe Sectie: Technisch Ontwerp (Lamborghini Version) -->
  <section class="technical-design-section car-info-section">
    <h2 class="section-title">Rauw Design DNA</h2>
    <div class="technical-specs-split">
      <div class="specs-column">
        <div class="spec-item-large">
          <div class="spec-value-large">3,3 <span class="spec-unit-small">s</span></div>
          <div class="spec-label-large">Acceleratie 0 - 100 km/h (Urus Performante)</div>
        </div>
        <div class="spec-item-large">
          <div class="spec-value-large">666 <span class="spec-unit-small">CV</span></div>
          <div class="spec-label-large">Maximaal Vermogen</div>
        </div>
        <div class="spec-item-large">
          <div class="spec-value-large">306 <span class="spec-unit-small">km/h</span></div>
          <div class="spec-label-large">Topsnelheid (Urus Performante)</div>
        </div>
        <p class="spec-note">Prestatiecijfers gebaseerd op Urus Performante.</p>
      </div>
      <div class="image-column-split">
        <img src="../images/auto's/urus.png" alt="Lamborghini Urus Technisch Ontwerp Voorkant">
      </div>
    </div>
    <div class="overfeel-section">
      <div class="overfeel-text-content">
        <h3 class="overfeel-title">Adrenaline Gevormd.</h3>
        <p class="overfeel-description">
          De Lamborghini Urus combineert de ziel van een supersportwagen met de functionaliteit van een SUV. Hij is ontworpen om elke weg te domineren, met een ongeëvenaarde mix van prestaties, luxe en veelzijdigheid.
        </p>
      </div>
      <div class="overfeel-images-container">
        <img src="../images/auto's/uruspic.jpeg" alt="Lamborghini Urus Ervaring afbeelding 1" class="overfeel-image-1">
        <img src="../images/auto's/uruspic2.jpeg" alt="Lamborghini Urus Ervaring afbeelding 2" class="overfeel-image-2">
      </div>
    </div>
  </section>
</main>

<footer>
  &copy; <?php echo date("Y"); ?> The Vault — Alle rechten voorbehouden.
</footer>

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
    document.body.classList.toggle('dark', true);
    themeToggle.textContent = '☀️';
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
  const mainImage = document.getElementById('mainProductImage');
  const thumbnailDivs = document.querySelectorAll('.thumbnail-gallery .thumb');
  thumbnailDivs.forEach(thumbDiv => {
    const imgElement = thumbDiv.querySelector('img');
    if (imgElement) {
      thumbDiv.addEventListener('click', function() {
        mainImage.src = imgElement.src;
        mainImage.alt = imgElement.alt; 
      });
    }
  });
</script>

</body>
</html> 