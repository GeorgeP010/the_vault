<?php require_once '../assets/includes/config.php'; ?>
<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- Database Connection & Data Fetching ---
$horloge_id = 4; // Uniek ID voor Seiko
$bids = [];
$hoogste_bod = 0;
$error_message = '';
$success_message = '';

try {
    // Connectie voor biedingen
    $pdo = new PDO('sqlite:' . __DIR__ . '/../database/horloge_biedingen.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Haal hoogste bod op
    $stmt = $pdo->prepare("SELECT MAX(bedrag) as hoogste_bod FROM horloge_biedingen WHERE horloge_id = ?");
    $stmt->execute([$horloge_id]);
    $hoogste_bod = $stmt->fetchColumn() ?: 450; // Startprijs Seiko

    // Verwerk een nieuw bod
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
                header("Location: " . $_SERVER['REQUEST_URI'] . "#bieden");
                exit;
            } else {
                $error_message = "Uw bod moet minimaal &euro;" . number_format($min_bid, 0, ',', '.') . " zijn.";
            }
        }
    }

    // Haal laatste biedingen op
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
    <title>The Vault - Seiko Prospex</title>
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
            --bg-color: var(--bg-dark); --text-color: var(--text-dark); --accent-color: var(--accent-dark);
            --accent-hover: var(--accent-hover-dark); --header-bg: var(--header-bg-dark); --header-border: var(--header-border-dark);
            --footer-bg: var(--footer-bg-dark); --footer-text: var(--footer-text-dark); --card-bg: var(--card-bg-dark);
            --card-border: var(--border-dark); --button-primary-bg: var(--accent-dark); --button-primary-text: #121212;
            --button-primary-hover-bg: var(--accent-hover-dark);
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
        .btn-bid {
            font-family: 'Montserrat', sans-serif; background-color: var(--button-primary-bg); color: var(--button-primary-text);
            border: none; padding: 1rem 2rem; font-size: 1rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.1em; border-radius: 5px; cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            text-decoration: none; display: block; width: 100%; text-align: center;
        }
        .btn-bid:hover { background-color: var(--accent-hover); transform: translateY(-2px); }
        footer { background-color: var(--footer-bg); color: var(--footer-text); text-align: center; padding: 2rem 1rem; }
        #bieden { max-width: 800px; margin: 3rem auto; padding: 2rem; background-color: var(--card-bg); border-radius: 12px; }
        #bieden h3 { font-family: 'Didot', serif; font-size: 2.2rem; }
        #bieden .form-control { background: var(--bg-color); color: var(--text-color); border-color: var(--border-dark); }
        #bieden .list-group-item { background: transparent; border-bottom: 1px solid var(--border-dark); }
        @media (min-width: 768px) {
            .watch-detail-grid { grid-template-columns: repeat(2, 1fr); align-items: flex-start; }
            .watch-image-column { position: sticky; top: calc(1.5rem + 70px); }
            .watch-name-hero { text-align: left; }
        }
        @media (max-width: 768px) {
            .nav-toggle { display: block; }
            .nav-links-container { position: absolute; top: 100%; left: 0; right: 0; background-color: var(--header-bg); flex-direction: column; transform: translateY(-150%); transition: transform 0.3s ease-in-out; }
            .nav-links-container.active { transform: translateY(0); }
        }

        /* Light mode gouden accenten voor biedsectie */
        body:not(.dark) #bieden {
          box-shadow: 0 8px 30px rgba(191, 161, 74, 0.1);
          border: 1px solid rgba(191, 161, 74, 0.2);
        }
        body:not(.dark) #bieden .form-control {
            border-color: #ddd;
        }
        body:not(.dark) #bieden .form-control:focus {
            border-color: var(--accent-light);
            box-shadow: 0 0 0 0.25rem rgba(191, 161, 74, 0.25);
        }
        body:not(.dark) #bieden .list-group-item {
            border-bottom-color: #eee;
        }
        body:not(.dark) .btn-bid {
            background-color: var(--accent-light);
            color: white;
        }
         body:not(.dark) .btn-bid:hover {
            background-color: var(--accent-hover-light);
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
        <li class="breadcrumb-item active" aria-current="page">Seiko Prospex</li>
    </ol>
</nav>

<main class="content-wrapper">
    <div class="watch-detail-container">
        <h1 class="watch-name-hero">Seiko Prospex</h1>
        <div class="watch-detail-grid">
            <div class="watch-image-column">
                <img src="../images/watch5.jpg" alt="Seiko Prospex" class="watch-primary-image">
            </div>
            <div class="watch-info-column">
                <p class="watch-description">De Seiko Prospex-collectie staat voor professionele specificaties. Dit duikershorloge combineert duurzaamheid met precisie, een betaalbare klassieker.</p>
                <h3>Specificaties</h3>
                <table class="watch-specs-table">
                    <tbody>
                        <tr><th>Model:</th><td>Prospex "Turtle"</td></tr>
                        <tr><th>Referentie:</th><td>SRPC23K1</td></tr>
                        <tr><th>Uurwerk:</th><td>Automatisch Kaliber 4R36</td></tr>
                        <tr><th>Materiaal:</th><td>Edelstaal</td></tr>
                        <tr><th>Diameter:</th><td>45 mm</td></tr>
                        <tr><th>Waterdichtheid:</th><td>200m / 660ft</td></tr>
                    </tbody>
                </table>
                <p class="watch-price">Vanaf: <strong>&euro; 450,-</strong></p>
                <a href="#bieden" class="btn-bid">Doe een bod</a>
            </div>
        </div>
    </div>

    <section id="bieden">
        <h3>Plaats een Bod</h3>
        <?php if ($error_message): ?><div class="alert alert-danger"><?= $error_message ?></div><?php endif; ?>
        <?php if ($success_message): ?><div class="alert alert-success"><?= $success_message ?></div><?php endif; ?>
        <p class="lead">Huidig hoogste bod: <strong>&euro;<?= number_format($hoogste_bod, 0, ',', '.') ?></strong></p>
        <?php if (isLoggedIn()): ?>
            <form method="post" action="#bieden">
                <div class="mb-3">
                    <label for="bidAmount" class="form-label">Uw bod (minimaal &euro;<?= number_format($hoogste_bod + 50, 0, ',', '.') ?>)</label>
                    <input type="number" step="50" min="<?= $hoogste_bod + 50 ?>" class="form-control" id="bidAmount" name="bidAmount" required>
                </div>
                <button type="submit" class="btn btn-bid">Bied Nu</button>
            </form>
        <?php else: ?>
            <p><a href="../login.php">Log in</a> om een bod te plaatsen.</p>
        <?php endif; ?>
        <hr class="my-4">
        <h4>Recente biedingen</h4>
        <?php if ($bids): ?>
            <ul class="list-group list-group-flush">
                <?php foreach ($bids as $bid): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><strong><?= htmlspecialchars($bid['naam']) ?>:</strong> &euro;<?= number_format($bid['bedrag'], 0, ',', '.') ?></span>
                        <small class="text-muted"><?= date('d-m-Y H:i', strtotime($bid['datum'])) ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Er zijn nog geen biedingen geplaatst.</p>
        <?php endif; ?>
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
        localStorage.setItem('theme', body.classList.contains('dark') ? 'dark' : 'light');
        themeToggle.textContent = body.classList.contains('dark') ? '☀️' : '🌙';
    });
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark');
        themeToggle.textContent = '☀️';
    } else {
        themeToggle.textContent = '🌙';
    }
    const navToggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links-container');
    navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });
</script>

</body>
</html> 