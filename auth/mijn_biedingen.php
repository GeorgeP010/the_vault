<?php
require_once '../assets/includes/config.php';
requireLogin(); // Zorgt ervoor dat alleen ingelogde gebruikers deze pagina kunnen zien

$user_id = $_SESSION['user_id'];
$bids = [];
$message_sent = false;

// Verwerk bericht verzending
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $item_id = $_POST['item_id'];
    $categorie = $_POST['categorie'];
    $bericht = trim($_POST['bericht']);
    
    if (!empty($bericht)) {
        try {
            $pdo = getDBConnection();
            
            // Maak berichten tabel aan als deze nog niet bestaat
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS berichten (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    user_id INTEGER NOT NULL,
                    item_id INTEGER NOT NULL,
                    categorie TEXT NOT NULL,
                    bericht TEXT NOT NULL,
                    datum TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            // Voeg bericht toe
            $stmt = $pdo->prepare("
                INSERT INTO berichten (user_id, item_id, categorie, bericht) 
                VALUES (:user_id, :item_id, :categorie, :bericht)
            ");
            $stmt->execute([
                ':user_id' => $user_id,
                ':item_id' => $item_id,
                ':categorie' => $categorie,
                ':bericht' => $bericht
            ]);
            
            $message_sent = true;
        } catch (PDOException $e) {
            error_log("Fout bij verzenden bericht: " . $e->getMessage());
        }
    }
}

try {
    $pdo = getDBConnection();

    // 1. Haal jachtbiedingen op (deze staan correct in de hoofddatabase)
    $stmt_jachten = $pdo->prepare("
        SELECT 
            b.bedrag, 
            b.datum, 
            j.naam AS item_naam, 
            j.afbeelding AS item_foto,
            'jacht' AS categorie,
            b.jacht_id AS item_id
        FROM biedingen b
        JOIN jachten j ON b.jacht_id = j.id
        WHERE b.user_id = :user_id
    ");
    $stmt_jachten->execute([':user_id' => $user_id]);
    $jacht_bids = $stmt_jachten->fetchAll(PDO::FETCH_ASSOC);

    // 2. Haal auto biedingen op
    $stmt_autos = $pdo->prepare("
        SELECT 
            b.bedrag, 
            b.datum, 
            a.naam AS item_naam, 
            a.afbeelding AS item_foto,
            'auto' AS categorie,
            b.auto_id AS item_id
        FROM auto_biedingen b
        JOIN autos a ON b.auto_id = a.id
        WHERE b.user_id = :user_id
    ");
    $stmt_autos->execute([':user_id' => $user_id]);
    $auto_bids = $stmt_autos->fetchAll(PDO::FETCH_ASSOC);

    // 3. Maak verbinding met de aparte horloge-biedingen database en haal biedingen op
    $horloge_bids = [];
    try {
        $horloge_db_path = '../database/horloge_biedingen.db';
        if (file_exists($horloge_db_path)) {
            $horloge_pdo = new PDO('sqlite:' . $horloge_db_path);
            $horloge_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt_horloge_bids = $horloge_pdo->prepare("
                SELECT horloge_id, bedrag, datum FROM horloge_biedingen WHERE user_id = :user_id
            ");
            $stmt_horloge_bids->execute([':user_id' => $user_id]);
            $horloge_bids_raw = $stmt_horloge_bids->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($horloge_bids_raw)) {
                $stmt_horloge_details = $pdo->prepare("
                    SELECT naam, afbeelding FROM horloges WHERE id = :horloge_id
                ");
                
                foreach ($horloge_bids_raw as $bid_raw) {
                    $stmt_horloge_details->execute([':horloge_id' => $bid_raw['horloge_id']]);
                    $details = $stmt_horloge_details->fetch(PDO::FETCH_ASSOC);

                    if ($details) {
                        $horloge_bids[] = [
                            'bedrag' => $bid_raw['bedrag'],
                            'datum' => $bid_raw['datum'],
                            'item_naam' => $details['naam'],
                            'item_foto' => $details['afbeelding'], // Pad is al relatief correct
                            'categorie' => 'horloge',
                            'item_id' => $bid_raw['horloge_id']
                        ];
                    }
                }
            }
        } else {
            error_log("Horloge biedingen database niet gevonden op: $horloge_db_path");
        }
    } catch (PDOException $e) {
        error_log("Fout bij ophalen horlogebiedingen: " . $e->getMessage());
    }

    // 5. Haal berichten op voor elk bod
    $berichten = [];
    try {
        $stmt_berichten = $pdo->prepare("
            SELECT item_id, categorie, bericht, datum 
            FROM berichten 
            WHERE user_id = :user_id 
            ORDER BY datum DESC
        ");
        $stmt_berichten->execute([':user_id' => $user_id]);
        $berichten = $stmt_berichten->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Fout bij ophalen berichten: " . $e->getMessage());
    }

    // 6. Voeg de resultaten samen
    $bids = array_merge($jacht_bids, $auto_bids, $horloge_bids);

    // 7. Sorteer de samengevoegde biedingen op datum, aflopend
    usort($bids, function($a, $b) {
        return strtotime($b['datum']) - strtotime($a['datum']);
    });

} catch (PDOException $e) {
    // In een echte applicatie zou je hier foutlogging doen
    die("Fout bij het ophalen van biedingen: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mijn Biedingen - The Vault</title>
    <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="icon" type="image/png" href="../images/favicon.png" />
    <style>
        :root {
            --bg-light: #f8f9fa; --bg-dark: #121212; --text-light: #111; --text-dark: #eee;
            --accent-light: #bfa14a; --accent-dark: #d4af37; --accent-hover-light: #9a7f36; --accent-hover-dark: #a5820a;
            --card-bg-light: #fff; --card-bg-dark: #1f1f1f; --border-light: #e9ecef; --border-dark: #333;
            --header-bg-light: #fff; --header-bg-dark: #1c1c1c; --header-border-light: #e0e0e0; --header-border-dark: #333;
        }
        body {
            font-family: 'Montserrat', sans-serif; background-color: var(--bg-color); color: var(--text-color);
            display: flex; flex-direction: column; min-height: 100vh;
            transition: background-color 0.5s ease, color 0.5s ease;
        }
        body:not(.dark) {
            --bg-color: var(--bg-light); --text-color: var(--text-light); --accent-color: var(--accent-light);
            --accent-hover: var(--accent-hover-light); --header-bg: var(--header-bg-light); --header-border: var(--header-border-light);
            --card-bg: var(--card-bg-light);
        }
        body.dark {
            --bg-color: var(--bg-dark); --text-color: var(--text-dark); --accent-color: var(--accent-dark);
            --accent-hover: var(--accent-hover-dark); --header-bg: var(--header-bg-dark); --header-border: var(--header-border-dark);
            --card-bg: var(--card-bg-dark);
        }
        main { flex-grow: 1; padding: 3rem 1rem; }
        header {
            display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 4rem;
            background-color: var(--header-bg); border-bottom: 1px solid var(--header-border);
            position: sticky; top: 0; z-index: 1000;
            transition: background-color 0.5s ease, border-color 0.5s ease;
        }
        .logo, a.logo {
            font-family: 'Didot', serif; font-size: 2.5rem; font-weight: 700; letter-spacing: 0.2em;
            color: inherit; text-decoration: none; text-transform: uppercase;
            transition: color 0.3s ease;
        }
        nav a {
            color: inherit; text-decoration: none; font-weight: 500; margin-left: 3rem; font-size: 1rem;
            text-transform: uppercase; letter-spacing: 0.1em; position: relative;
            transition: color 0.3s ease;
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
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
        #theme-toggle:hover {
            background-color: var(--accent-color);
            color: var(--bg-color);
            border-color: var(--accent-color);
        }

        /* Enhanced Page Title */
        .page-title {
            font-family: 'Didot', serif;
            font-size: 4rem;
            text-align: center;
            margin-bottom: 3rem;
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

        /* Enhanced Bid Items */
        .bid-item {
            background: linear-gradient(135deg, var(--card-bg) 0%, rgba(191, 161, 74, 0.05) 100%);
            border: 1px solid var(--border-light);
            border-radius: 15px;
            margin-bottom: 2rem;
            padding: 2rem;
            display: flex;
            align-items: center;
            gap: 2rem;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
                        box-shadow 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards;
        }

        body.dark .bid-item {
            border: 1px solid var(--border-dark);
        }

        .bid-item:nth-child(1) { animation-delay: 0.1s; }
        .bid-item:nth-child(2) { animation-delay: 0.3s; }
        .bid-item:nth-child(3) { animation-delay: 0.5s; }
        .bid-item:nth-child(4) { animation-delay: 0.7s; }
        .bid-item:nth-child(5) { animation-delay: 0.9s; }

        .bid-item:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15), 0 8px 16px rgba(191, 161, 74, 0.1);
        }

        .bid-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(191, 161, 74, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .bid-item:hover::before {
            left: 100%;
        }

        .bid-item-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .bid-item:hover .bid-item-img {
            transform: scale(1.1) rotate(2deg);
        }

        .bid-item-info { 
            flex-grow: 1; 
        }
        
        .bid-item-info h3 {
            font-family: 'Didot', serif;
            font-size: 2rem;
            margin: 0 0 0.5rem 0;
            color: var(--accent-color);
            transition: transform 0.3s ease;
        }

        .bid-item:hover .bid-item-info h3 {
            transform: translateX(5px);
        }

        .bid-item-info p { 
            margin: 0; 
            opacity: 0.8; 
            font-size: 1.1rem;
        }

        .bid-amount {
            font-size: 2rem;
            font-weight: 700;
            color: var(--accent-color);
            text-align: right;
            transition: transform 0.3s ease;
        }

        .bid-item:hover .bid-amount {
            transform: scale(1.1);
        }

        .bid-date {
            font-size: 1rem;
            opacity: 0.6;
            text-align: right;
            margin-top: 0.5rem;
        }

        /* Enhanced Message Section */
        .message-section {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-light);
            transition: all 0.3s ease;
        }

        body.dark .message-section {
            border-top: 1px solid var(--border-dark);
        }

        .message-form {
            background: linear-gradient(135deg, var(--card-bg) 0%, rgba(191, 161, 74, 0.05) 100%);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }

        body.dark .message-form {
            border: 1px solid var(--border-dark);
        }

        .message-form textarea {
            width: 100%;
            min-height: 100px;
            padding: 1rem;
            border: 1px solid var(--border-light);
            border-radius: 8px;
            background-color: var(--bg-color);
            color: var(--text-color);
            resize: vertical;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            font-family: 'Montserrat', sans-serif;
        }

        body.dark .message-form textarea {
            border: 1px solid var(--border-dark);
        }

        .message-form textarea:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(191, 161, 74, 0.1);
        }

        .message-form button {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .message-form button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .message-form button:hover::before {
            left: 100%;
        }

        .message-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(191, 161, 74, 0.3);
        }

        .message-list {
            margin-top: 1.5rem;
        }

        .message-item {
            background: linear-gradient(135deg, var(--bg-color) 0%, rgba(191, 161, 74, 0.05) 100%);
            border: 1px solid var(--border-light);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 0.75rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        body.dark .message-item {
            border: 1px solid var(--border-dark);
        }

        .message-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .message-date {
            font-size: 0.9rem;
            opacity: 0.6;
            margin-top: 0.5rem;
            color: var(--accent-color);
        }

        .success-message {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 4px solid #28a745;
            animation: slideInRight 0.5s ease;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .send-message-btn {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .send-message-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .send-message-btn:hover::before {
            left: 100%;
        }

        .send-message-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(191, 161, 74, 0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease forwards 0.5s;
        }

        .empty-state h2 {
            font-family: 'Didot', serif;
            font-size: 2.5rem;
            color: var(--accent-color);
            margin-bottom: 1rem;
        }

        .empty-state p {
            font-size: 1.2rem;
            opacity: 0.8;
            margin-bottom: 2rem;
        }

        .empty-state .btn {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
            border: none;
            color: white;
            padding: 1rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .empty-state .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(191, 161, 74, 0.3);
            color: white;
        }

        footer { 
            background-color: #111; 
            color: #ccc; 
            text-align: center; 
            padding: 2rem 1rem;
            transition: background-color 0.5s ease;
        }

        body.dark footer {
            background-color: #1c1c1c;
        }

        /* Responsive */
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
            .page-title {
                font-size: 2.5rem;
            }
            .bid-item {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
            .bid-item-img {
                width: 150px;
                height: 150px;
            }
            .bid-details {
                text-align: center;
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
            <a href="dashboard.php">Account</a> | <a href="mijn_biedingen.php">Mijn Biedingen</a> | <a href="logout.php">Logout</a>
        <?php endif; ?>
        <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
    </nav>
</header>

<main class="container">
    <h1 class="page-title">Mijn Biedingen</h1>

    <?php if ($message_sent): ?>
        <div class="success-message">
            <strong>Bericht verzonden!</strong> Uw bericht is succesvol verzonden.
        </div>
    <?php endif; ?>

    <?php if (empty($bids)): ?>
        <div class="empty-state">
            <h2>Geen biedingen gevonden</h2>
            <p>U heeft nog geen biedingen geplaatst. Ontdek onze exclusieve collectie en begin met bieden op de meest luxueuze items ter wereld.</p>
            <a href="../Rest/categorieen.php" class="btn">Bekijk onze collectie</a>
        </div>
    <?php else: ?>
        <?php foreach ($bids as $bid): ?>
            <div class="bid-item">
                <?php
                $img_src = '';
                if ($bid['categorie'] === 'jacht') {
                    $img_src = '../' . $bid['item_foto'];
                } elseif ($bid['categorie'] === 'auto' || $bid['categorie'] === 'horloge') {
                    // voorkom dubbele 'images/' als het pad al images bevat
                    if (strpos($bid['item_foto'], 'images/') === 0) {
                        $img_src = '../' . $bid['item_foto'];
                    } else {
                        $img_src = '../images/' . $bid['item_foto'];
                    }
                }
                ?>
                <img src="<?php echo htmlspecialchars($img_src); ?>" alt="<?php echo htmlspecialchars($bid['item_naam']); ?>" class="bid-item-img">
                <div class="bid-item-info">
                    <a href="<?php 
                        $detail_page = '';
                        switch ($bid['categorie']) {
                            case 'jacht':
                                // Aanname: jacht detail paginas volgen een vast patroon
                                $jacht_naam_url = str_replace(' ', '-', strtolower($bid['item_naam']));
                                $detail_page = "../jachten/jacht-detail-{$jacht_naam_url}.php";
                                break;
                            case 'horloge':
                                // Aanname: horloge detail paginas volgen een vast patroon
                                $horloge_naam_url = str_replace(' ', '-', strtolower($bid['item_naam']));
                                $detail_page = "../horloge/{$horloge_naam_url}-detail.php";
                                break;
                            case 'auto':
                                // Aanname: auto detail paginas volgen een vast patroon
                                $auto_naam_url = str_replace(' ', '-', strtolower($bid['item_naam']));
                                $detail_page = "../auto's/{$auto_naam_url}-detail.php";
                                break;
                        }
                        echo htmlspecialchars($detail_page); 
                    ?>" style="text-decoration: none; color: inherit;">
                        <h3><?php echo htmlspecialchars($bid['item_naam']); ?></h3>
                    </a>
                    <p>Categorie: <?php echo ucfirst(htmlspecialchars($bid['categorie'])); ?></p>
                    
                    <div class="message-section">
                        <button class="send-message-btn" onclick="toggleMessageForm(<?php echo $bid['item_id']; ?>, '<?php echo $bid['categorie']; ?>')">
                            📝 Bericht sturen
                        </button>
                        
                        <div id="message-form-<?php echo $bid['item_id']; ?>" class="message-form" style="display: none;">
                            <form method="POST">
                                <input type="hidden" name="item_id" value="<?php echo $bid['item_id']; ?>">
                                <input type="hidden" name="categorie" value="<?php echo $bid['categorie']; ?>">
                                <textarea name="bericht" placeholder="Typ hier uw bericht..." required></textarea>
                                <button type="submit" name="send_message">Verstuur Bericht</button>
                            </form>
                        </div>
                        
                        <div class="message-list">
                            <?php 
                            $item_berichten = array_filter($berichten, function($msg) use ($bid) {
                                return $msg['item_id'] == $bid['item_id'] && $msg['categorie'] == $bid['categorie'];
                            });
                            ?>
                            <?php foreach ($item_berichten as $bericht): ?>
                                <div class="message-item">
                                    <div><?php echo htmlspecialchars($bericht['bericht']); ?></div>
                                    <div class="message-date"><?php echo date("d-m-Y H:i", strtotime($bericht['datum'])); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="bid-details">
                    <p class="bid-amount">€ <?php echo number_format($bid['bedrag'], 2, ',', '.'); ?></p>
                    <p class="bid-date"><?php echo date("d-m-Y H:i", strtotime($bid['datum'])); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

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

    function toggleMessageForm(itemId, categorie) {
        const formElement = document.getElementById('message-form-' + itemId);
        if (formElement.style.display === 'none') {
            formElement.style.display = 'block';
        } else {
            formElement.style.display = 'none';
        }
    }
</script>

</body>
</html> 