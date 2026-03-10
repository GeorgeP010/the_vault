<?php
require_once '../assets/includes/config.php';
requireLogin();

// Haal echte gebruikersgegevens op
$user_id = $_SESSION['user_id'];
$stats = [];

try {
    $pdo = getDBConnection();
    
    // Haal gebruikersgegevens op inclusief profielfoto
    $stmt_user = $pdo->prepare("SELECT username, first_name, last_name, profile_photo FROM users WHERE id = :user_id");
    $stmt_user->execute([':user_id' => $user_id]);
    $user_data = $stmt_user->fetch(PDO::FETCH_ASSOC);
    
    // Tel actieve biedingen (jachten)
    $stmt_jachten = $pdo->prepare("SELECT COUNT(*) as count FROM biedingen WHERE user_id = :user_id");
    $stmt_jachten->execute([':user_id' => $user_id]);
    $jacht_bids = $stmt_jachten->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Tel actieve biedingen (auto's)
    $stmt_autos = $pdo->prepare("SELECT COUNT(*) as count FROM auto_biedingen WHERE user_id = :user_id");
    $stmt_autos->execute([':user_id' => $user_id]);
    $auto_bids = $stmt_autos->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Tel actieve biedingen (horloges)
    $horloge_bids = 0;
    try {
        $horloge_db_path = '../database/horloge_biedingen.db';
        if (file_exists($horloge_db_path)) {
            $horloge_pdo = new PDO('sqlite:' . $horloge_db_path);
            $horloge_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $stmt_horloge = $horloge_pdo->prepare("SELECT COUNT(*) as count FROM horloge_biedingen WHERE user_id = :user_id");
            $stmt_horloge->execute([':user_id' => $user_id]);
            $horloge_bids = $stmt_horloge->fetch(PDO::FETCH_ASSOC)['count'];
        }
    } catch (PDOException $e) {
        // Horloge database niet beschikbaar, gebruik 0
    }
    
    // Tel gewonnen veilingen (jachten) - controleer of gebruiker het hoogste bod heeft
    $won_jacht_auctions = 0;
    $stmt_jacht_wins = $pdo->prepare("
        SELECT COUNT(DISTINCT j.id) as count 
        FROM jachten j 
        INNER JOIN biedingen b ON j.id = b.jacht_id 
        WHERE b.user_id = :user_id 
        AND b.bedrag = (
            SELECT MAX(bedrag) 
            FROM biedingen 
            WHERE jacht_id = j.id
        )
    ");
    $stmt_jacht_wins->execute([':user_id' => $user_id]);
    $won_jacht_auctions = $stmt_jacht_wins->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Tel gewonnen veilingen (auto's) - controleer of gebruiker het hoogste bod heeft
    $won_auto_auctions = 0;
    $stmt_auto_wins = $pdo->prepare("
        SELECT COUNT(DISTINCT a.id) as count 
        FROM autos a 
        INNER JOIN auto_biedingen b ON a.id = b.auto_id 
        WHERE b.user_id = :user_id 
        AND b.bedrag = (
            SELECT MAX(bedrag) 
            FROM auto_biedingen 
            WHERE auto_id = a.id
        )
    ");
    $stmt_auto_wins->execute([':user_id' => $user_id]);
    $won_auto_auctions = $stmt_auto_wins->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Tel gewonnen veilingen (horloges) - controleer of gebruiker het hoogste bod heeft
    $won_horloge_auctions = 0;
    try {
        if (file_exists($horloge_db_path)) {
            $horloge_pdo = new PDO('sqlite:' . $horloge_db_path);
            $horloge_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Eerst haal alle horloge IDs op waar de gebruiker op heeft geboden
            $stmt_horloge_items = $horloge_pdo->prepare("
                SELECT DISTINCT horloge_id 
                FROM horloge_biedingen 
                WHERE user_id = :user_id
            ");
            $stmt_horloge_items->execute([':user_id' => $user_id]);
            $horloge_items = $stmt_horloge_items->fetchAll(PDO::FETCH_COLUMN);
            
            // Voor elk horloge, controleer of de gebruiker het hoogste bod heeft
            foreach ($horloge_items as $horloge_id) {
                $stmt_max_bid = $horloge_pdo->prepare("
                    SELECT MAX(bedrag) as max_bedrag 
                    FROM horloge_biedingen 
                    WHERE horloge_id = :horloge_id
                ");
                $stmt_max_bid->execute([':horloge_id' => $horloge_id]);
                $max_bedrag = $stmt_max_bid->fetch(PDO::FETCH_ASSOC)['max_bedrag'];
                
                $stmt_user_bid = $horloge_pdo->prepare("
                    SELECT bedrag 
                    FROM horloge_biedingen 
                    WHERE horloge_id = :horloge_id AND user_id = :user_id
                ");
                $stmt_user_bid->execute([':horloge_id' => $horloge_id, ':user_id' => $user_id]);
                $user_bedrag = $stmt_user_bid->fetch(PDO::FETCH_ASSOC)['bedrag'];
                
                if ($user_bedrag == $max_bedrag) {
                    $won_horloge_auctions++;
                }
            }
        }
    } catch (PDOException $e) {
        // Horloge database niet beschikbaar, gebruik 0
    }
    
    $total_won_auctions = $won_jacht_auctions + $won_auto_auctions + $won_horloge_auctions;
    
    $stats = [
        'active_bids' => $jacht_bids + $auto_bids + $horloge_bids,
        'won_auctions' => $total_won_auctions,
        'total_bids' => $jacht_bids + $auto_bids + $horloge_bids
    ];
    
} catch (PDOException $e) {
    // Fallback statistieken als er een fout optreedt
    $stats = [
        'active_bids' => 0,
        'won_auctions' => 0,
        'total_bids' => 0
    ];
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard - The Vault</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    /* Same CSS variables as other pages */
    :root {
      --bg-light: #f8f9fa; --bg-dark: #121212; --text-light: #111; --text-dark: #eee;
      --accent-light: #bfa14a; --accent-dark: #d4af37; --accent-hover-light: #9a7f36; --accent-hover-dark: #a5820a;
      --card-bg-light: #fff; --card-bg-dark: #1f1f1f; --border-light: #e9ecef; --border-dark: #333;
      --header-bg-light: #fff; --header-bg-dark: #1c1c1c; --header-border-light: #e0e0e0; --header-border-dark: #333;
      --footer-bg-light: #111; --footer-bg-dark: #1c1c1c;
    }
    body {
      font-family: 'Montserrat', sans-serif; background-color: var(--bg-color); color: var(--text-color);
      display: flex; flex-direction: column; min-height: 100vh;
      transition: background-color 0.5s ease, color 0.5s ease;
    }
    body:not(.dark) {
      --bg-color: var(--bg-light); --text-color: var(--text-light); --accent-color: var(--accent-light);
      --accent-hover: var(--accent-hover-light); --header-bg: var(--header-bg-light); --header-border: var(--header-border-light);
      --card-bg: var(--card-bg-light); --footer-bg: var(--footer-bg-light);
    }
    body.dark {
      --bg-color: var(--bg-dark); --text-color: var(--text-dark); --accent-color: var(--accent-dark);
      --accent-hover: var(--accent-hover-dark); --header-bg: var(--header-bg-dark); --header-border: var(--header-border-dark);
      --card-bg: var(--card-bg-dark); --footer-bg: var(--footer-bg-dark);
    }
    main { flex-grow: 1; }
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

    /* Enhanced Welcome Section */
    .welcome-section {
      padding: 6rem 2rem;
      text-align: center;
      background: linear-gradient(135deg, var(--card-bg) 0%, rgba(191, 161, 74, 0.05) 100%);
      border-bottom: 1px solid var(--header-border);
      position: relative;
      overflow: hidden;
    }

    .welcome-section::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(191, 161, 74, 0.03) 0%, transparent 70%);
      animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translate(0, 0) rotate(0deg); }
      33% { transform: translate(30px, -30px) rotate(120deg); }
      66% { transform: translate(-20px, 20px) rotate(240deg); }
    }

    .welcome-title {
      font-family: 'Didot', serif;
      font-size: 4rem;
      color: var(--accent-color);
      margin-bottom: 1rem;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 1s ease forwards 0.3s;
    }

    .welcome-subtitle {
      font-size: 1.2rem;
      color: var(--text-color);
      opacity: 0.8;
      margin-bottom: 2rem;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.8s ease forwards 0.6s;
    }

    /* Profile Photo in Welcome Section */
    .welcome-profile {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 2rem;
      margin-bottom: 2rem;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.8s ease forwards 0.4s;
    }

    .profile-photo {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid var(--accent-color);
      box-shadow: 0 8px 20px rgba(191, 161, 74, 0.2);
      transition: transform 0.3s ease;
    }

    .profile-photo:hover {
      transform: scale(1.05);
    }

    .welcome-text {
      text-align: left;
    }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Stats Section */
    .stats-section {
      padding: 3rem 2rem;
      background-color: var(--bg-color);
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      max-width: 1200px;
      margin: 0 auto;
    }

    .stat-card {
      background: linear-gradient(135deg, var(--card-bg) 0%, rgba(191, 161, 74, 0.05) 100%);
      border: 1px solid var(--border-light);
      border-radius: 15px;
      padding: 2rem;
      text-align: center;
      transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
                  box-shadow 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      overflow: hidden;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 0.8s ease forwards;
    }

    body.dark .stat-card {
      border: 1px solid var(--border-dark);
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.3s; }
    .stat-card:nth-child(3) { animation-delay: 0.5s; }

    .stat-card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 20px 40px rgba(0,0,0,0.15), 0 8px 16px rgba(191, 161, 74, 0.1);
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(191, 161, 74, 0.1), transparent);
      transition: left 0.5s ease;
    }

    .stat-card:hover::before {
      left: 100%;
    }

    .stat-icon {
      font-size: 3rem;
      color: var(--accent-color);
      margin-bottom: 1rem;
      transition: transform 0.3s ease;
    }

    .stat-card:hover .stat-icon {
      transform: scale(1.1) rotate(5deg);
    }

    .stat-number {
      font-family: 'Didot', serif;
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--accent-color);
      margin-bottom: 0.5rem;
    }

    .stat-label {
      font-size: 1rem;
      color: var(--text-color);
      opacity: 0.8;
      text-transform: uppercase;
      letter-spacing: 0.1em;
    }

    /* Enhanced Dashboard Content */
    .dashboard-content {
      padding: 4rem 2rem;
      max-width: 1200px;
      margin: auto;
    }

    .dashboard-card {
      background: linear-gradient(135deg, var(--card-bg) 0%, rgba(191, 161, 74, 0.05) 100%);
      border: 1px solid var(--border-light);
      border-radius: 15px;
      padding: 2.5rem;
      text-align: center;
      transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
                  box-shadow 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      overflow: hidden;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 0.8s ease forwards 1s;
    }

    body.dark .dashboard-card {
      border: 1px solid var(--border-dark);
    }

    .dashboard-card:nth-child(2) {
      animation-delay: 1.2s;
    }

    .dashboard-card:hover {
      transform: translateY(-12px) scale(1.02);
      box-shadow: 0 20px 40px rgba(0,0,0,0.15), 0 8px 16px rgba(191, 161, 74, 0.1);
    }

    .dashboard-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--accent-color), var(--accent-hover));
      transform: scaleX(0);
      transition: transform 0.3s ease;
    }

    .dashboard-card:hover::after {
      transform: scaleX(1);
    }

    .dashboard-card h3 {
      font-family: 'Didot', serif;
      font-size: 2.2rem;
      color: var(--accent-color);
      margin-bottom: 1.5rem;
      transition: transform 0.3s ease;
    }

    .dashboard-card:hover h3 {
      transform: translateX(5px);
    }

    .dashboard-card p {
      font-size: 1.1rem;
      line-height: 1.6;
      margin-bottom: 2rem;
      color: var(--text-color);
      opacity: 0.8;
    }

    .btn-main {
      background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
      border: none;
      color: var(--bg-color);
      font-weight: bold;
      padding: 1rem 2rem;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      border-radius: 8px;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-block;
      position: relative;
      overflow: hidden;
    }

    .btn-main::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s ease;
    }

    .btn-main:hover::before {
      left: 100%;
    }

    .btn-main:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(191, 161, 74, 0.3);
      color: var(--bg-color);
    }

    /* Quick Actions */
    .quick-actions {
      padding: 3rem 2rem;
      background-color: var(--bg-color);
    }

    .quick-actions h2 {
      font-family: 'Didot', serif;
      font-size: 2.5rem;
      color: var(--accent-color);
      text-align: center;
      margin-bottom: 2rem;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 0.8s ease forwards 1.5s;
    }

    .quick-actions-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1.5rem;
      max-width: 800px;
      margin: 0 auto;
    }

    .quick-action-btn {
      background: var(--card-bg);
      border: 2px solid var(--accent-color);
      border-radius: 12px;
      padding: 1.5rem;
      text-align: center;
      text-decoration: none;
      color: var(--accent-color);
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      transition: all 0.3s ease;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 0.8s ease forwards;
    }

    .quick-action-btn:nth-child(1) { animation-delay: 1.7s; }
    .quick-action-btn:nth-child(2) { animation-delay: 1.9s; }
    .quick-action-btn:nth-child(3) { animation-delay: 2.1s; }

    .quick-action-btn:hover {
      background: var(--accent-color);
      color: var(--bg-color);
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(191, 161, 74, 0.3);
    }

    footer { 
      background-color: var(--footer-bg); 
      color: #ccc; 
      text-align: center; 
      padding: 2rem 1rem;
      transition: background-color 0.5s ease;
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
      .welcome-title {
        font-size: 2.5rem;
      }
      .stats-grid {
        grid-template-columns: 1fr;
      }
      .quick-actions-grid {
        grid-template-columns: 1fr;
      }
      .welcome-profile {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
      }
      
      .welcome-text {
        text-align: center;
      }
      
      .profile-photo {
        width: 60px;
        height: 60px;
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
      <a href="dashboard.php">Account</a> | <a href="mijn_biedingen.php">Mijn Biedingen</a> | <a href="logout.php">Logout</a>
      <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
    </nav>
  </header>

  <main>
    <div class="welcome-section">
      <h1 class="welcome-title">Welkom terug, <?php echo htmlspecialchars($_SESSION['first_name']); ?></h1>
      <div class="welcome-profile">
        <?php if (!empty($user_data['profile_photo'])): ?>
          <img src="../<?php echo htmlspecialchars($user_data['profile_photo']); ?>" alt="Profile Photo" class="profile-photo">
        <?php else: ?>
          <img src="../images/user.png" alt="Default Profile Photo" class="profile-photo">
        <?php endif; ?>
        <div class="welcome-text">
          <p class="welcome-subtitle">Beheer uw account en bekijk uw exclusieve items.</p>
        </div>
      </div>
    </div>

    <!-- Stats Section -->
    <div class="stats-section">
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">🏆</div>
          <div class="stat-number"><?php echo $stats['active_bids']; ?></div>
          <div class="stat-label">Actieve Biedingen</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">🎯</div>
          <div class="stat-number"><?php echo $stats['won_auctions']; ?></div>
          <div class="stat-label">Gewonnen Veilingen</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">📊</div>
          <div class="stat-number"><?php echo $stats['total_bids']; ?></div>
          <div class="stat-label">Totaal Biedingen</div>
        </div>
      </div>
    </div>

    <div class="dashboard-content">
      <div class="row g-4">
        <div class="col-md-6">
          <div class="dashboard-card h-100">
            <h3>Mijn Biedingen</h3>
            <p>Bekijk een overzicht van al uw actieve en vorige biedingen op onze exclusieve collectie. Volg uw favoriete items en blijf op de hoogte van de laatste ontwikkelingen.</p>
            <a href="mijn_biedingen.php" class="btn btn-main">Bekijk Biedingen</a>
          </div>
        </div>
        <div class="col-md-6">
          <div class="dashboard-card h-100">
            <h3>Profielinstellingen</h3>
            <p>Werk uw persoonlijke gegevens en accountvoorkeuren bij om uw ervaring te personaliseren. Beheer uw notificaties en privacy-instellingen.</p>
            <a href="profiel_bewerken.php" class="btn btn-main">Bewerk Profiel</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
      <h2>Snelle Acties</h2>
      <div class="quick-actions-grid">
        <a href="../Rest/categorieen.php" class="quick-action-btn">
          <div>🔍</div>
          <div>Ontdek Collectie</div>
        </a>
        <a href="mijn_biedingen.php" class="quick-action-btn">
          <div>📊</div>
          <div>Biedingen Overzicht</div>
        </a>
        <a href="../over-ons/over-ons.php" class="quick-action-btn">
          <div>ℹ️</div>
          <div>Over The Vault</div>
        </a>
      </div>
    </div>
  </main>

  <footer>
    &copy; 2025 The Vault — Alle rechten voorbehouden.
  </footer>

  <script>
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