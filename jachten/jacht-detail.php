<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include config to handle sessions
require_once '../assets/includes/config.php';

// --- Database Connection & Data Fetching ---
$db_file = dirname(__DIR__) . '/vault_users.db';
$jacht = null;
$bids = [];
$hoogste_bod = 0;
$error_message = '';
$success_message = '';

try {
    $pdo = new PDO("sqlite:$db_file");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $jacht_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($jacht_id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM jachten WHERE id = ?");
        $stmt->execute([$jacht_id]);
        $jacht = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($jacht) {
            // Fetch the highest bid
            $stmt_bod = $pdo->prepare("SELECT MAX(bedrag) as hoogste_bod FROM biedingen WHERE jacht_id = ?");
            $stmt_bod->execute([$jacht_id]);
            $result = $stmt_bod->fetch(PDO::FETCH_ASSOC);
            $hoogste_bod = $result['hoogste_bod'] ?? $jacht['startprijs'];

            // Handle new bid submission
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
                // Verwijderen van bod
                if (isset($_POST['delete_bid_id'])) {
                    $delete_bid_id = (int)$_POST['delete_bid_id'];
                    // Controleer of het bod van de gebruiker is
                    $stmt_check = $pdo->prepare("SELECT * FROM biedingen WHERE id = ? AND user_id = ?");
                    $stmt_check->execute([$delete_bid_id, $_SESSION['user_id']]);
                    $bid_to_delete = $stmt_check->fetch(PDO::FETCH_ASSOC);
                    if ($bid_to_delete) {
                        $stmt_delete = $pdo->prepare("DELETE FROM biedingen WHERE id = ?");
                        if ($stmt_delete->execute([$delete_bid_id])) {
                            $success_message = "Bod succesvol verwijderd.";
                        } else {
                            $error_message = "Verwijderen mislukt. Probeer opnieuw.";
                        }
                    } else {
                        $error_message = "U mag alleen uw eigen bod verwijderen.";
                    }
                } else {
                    $bid_amount = filter_input(INPUT_POST, 'bidAmount', FILTER_VALIDATE_FLOAT);
                    $min_bid = $hoogste_bod + 10000; // Minimal bid increase

                    if ($bid_amount && $bid_amount >= $min_bid) {
                        $stmt_insert = $pdo->prepare("INSERT INTO biedingen (jacht_id, user_id, bedrag, datum) VALUES (?, ?, ?, datetime('now'))");
                        if ($stmt_insert->execute([$jacht_id, $_SESSION['user_id'], $bid_amount])) {
                            $success_message = "Bod succesvol geplaatst!";
                            $hoogste_bod = $bid_amount; // Update highest bid immediately
                        }
                    } else {
                        $error_message = "Uw bod moet minimaal €" . number_format($min_bid, 0, ',', '.') . " zijn.";
                    }
                }
            }

            // Fetch recent bids for display
            $stmt_bids = $pdo->prepare("SELECT b.*, u.naam FROM biedingen b JOIN users u ON b.user_id = u.id WHERE b.jacht_id = ? ORDER BY b.datum DESC LIMIT 5");
            $stmt_bids->execute([$jacht_id]);
            $bids = $stmt_bids->fetchAll(PDO::FETCH_ASSOC);
        }
    }
    if (!$jacht) {
        // Redirect or show a proper "not found" page
        header("Location: jachten.php");
        exit;
    }
} catch (PDOException $e) {
    die("Databasefout: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>The Vault - <?php echo htmlspecialchars($jacht['naam']); ?></title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <style>
        :root {
            --bg-light: #f8f9fa; --bg-dark: #121212; --text-light: #111; --text-dark: #eee;
            --accent-light: #bfa14a; --accent-dark: #d4af37; --accent-hover-light: #9a7f36;
            --accent-hover-dark: #a5820a; --card-bg-light: #fff; --card-bg-dark: #1f1f1f;
            --border-light: #e9ecef; --border-dark: #333; --header-bg-light: #fff;
            --header-bg-dark: #1c1c1c; --header-border-light: #e0e0e0; --header-border-dark: #333;
            --footer-bg-light: #111; --footer-bg-dark: #1c1c1c; --footer-text-light: #ccc;
            --footer-text-dark: #ccc;
        }
        body {
            --bg-color: var(--bg-light); --text-color: var(--text-light); --accent-color: var(--accent-light);
            --accent-hover: var(--accent-hover-light); --header-bg: var(--header-bg-light);
            --header-border: var(--border-light); --footer-bg: var(--footer-bg-light);
            --footer-text: var(--footer-text-light); --card-bg: var(--card-bg-light);
            --card-border: var(--border-light); --button-primary-bg: var(--accent-light);
            --button-primary-text: #fff; --button-primary-hover-bg: var(--accent-hover-light);
        }
        body.dark {
            --bg-color: var(--bg-dark); --text-color: var(--text-dark); --accent-color: var(--accent-dark);
            --accent-hover: var(--accent-hover-dark); --header-bg: var(--header-bg-dark);
            --header-border: var(--border-dark); --footer-bg: var(--footer-bg-dark);
            --footer-text: var(--footer-text-dark); --card-bg: var(--card-bg-dark);
            --card-border: var(--border-dark); --button-primary-bg: var(--accent-dark);
            --button-primary-text: #121212; --button-primary-hover-bg: var(--accent-hover-dark);
        }
        html { height: 100%; }
        body {
            font-family: 'Montserrat', sans-serif; background-color: var(--bg-color); color: var(--text-color);
            margin: 0; padding: 0; transition: background-color 0.5s ease, color 0.5s ease;
            display: flex; flex-direction: column; min-height: 100vh;
        }
        main.content-wrapper { flex-grow: 1; }
        header {
            display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 4rem;
            background-color: var(--header-bg); border-bottom: 1px solid var(--header-border);
            position: sticky; top: 0; z-index: 1000; transition: background-color 0.5s ease, border-color 0.5s ease;
        }
        .logo {
            font-family: 'Didot', serif; font-size: 2.5rem; font-weight: 700; letter-spacing: 0.2em;
            color: inherit; user-select: none; text-transform: uppercase; cursor: default; transition: color 0.4s ease;
        }
        nav a {
            color: inherit; text-decoration: none; font-weight: 500; margin-left: 3rem; font-size: 1rem;
            text-transform: uppercase; letter-spacing: 0.1em; position: relative; transition: color 0.3s ease;
        }
        nav a::after {
            content: ''; position: absolute; width: 0%; height: 2px; bottom: -4px; left: 0;
            background-color: var(--accent-color); transition: width 0.3s ease;
        }
        nav a:hover::after { width: 100%; }
        nav a:hover { color: var(--accent-color); }
        #theme-toggle {
            background: none; border: 1px solid currentColor; color: inherit; padding: 0.5rem 0.8rem;
            margin-left: 3rem; font-size: 1rem; cursor: pointer; border-radius: 5px; text-transform: uppercase;
            letter-spacing: 0.1em; transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
            user-select: none;
        }
        #theme-toggle:hover {
            background-color: var(--accent-color); color: var(--bg-color); border-color: var(--accent-color);
        }
        footer {
            background-color: var(--footer-bg); color: var(--footer-text); text-align: center;
            padding: 2rem 1rem; font-size: 0.9rem; letter-spacing: 0.05em; user-select: none;
            transition: background-color 0.5s ease, color 0.5s ease; border-top: 1px solid transparent; 
        }
        body.dark footer { border-top: 1px solid var(--header-border); }
        .nav-toggle { display: none; background: transparent; border: none; cursor: pointer; padding: 0.5rem; z-index: 1001; }
        .hamburger { display: block; position: relative; width: 25px; height: 3px; background-color: var(--text-color); transition: all 0.3s ease-in-out; }
        .hamburger::before, .hamburger::after { content: ''; position: absolute; left: 0; width: 100%; height: 3px; background-color: var(--text-color); transition: all 0.3s ease-in-out; }
        .hamburger::before { top: -8px; }
        .hamburger::after { bottom: -8px; }
        .nav-toggle.active .hamburger { background-color: transparent; }
        .nav-toggle.active .hamburger::before { transform: translateY(8px) rotate(45deg); }
        .nav-toggle.active .hamburger::after { transform: translateY(-8px) rotate(-45deg); }
        .nav-links-container { display: flex; align-items: center; }
        @media (max-width: 1024px) { header { padding: 1rem 2rem; } .logo { font-size: 2rem; } .nav-links-container a { margin-left: 1.5rem; font-size: 0.9rem; } .nav-links-container #theme-toggle { margin-left: 1.5rem; font-size: 0.9rem; } }
        @media (max-width: 768px) { .nav-toggle { display: block; } header { justify-content: space-between; align-items: center; } .nav-links-container { position: absolute; top: 100%; left: 0; right: 0; background-color: var(--header-bg); flex-direction: column; align-items: center; padding: 1rem 0; border-top: 1px solid var(--header-border); transform: translateY(-150%); transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out; opacity: 0; pointer-events: none; z-index: 1000; } .nav-links-container.active { transform: translateY(0); opacity: 1; pointer-events: auto; } .nav-links-container a { margin: 1rem 0; font-size: 1.1rem; } .nav-links-container #theme-toggle { margin: 1rem 0; } }
        @media (max-width: 480px) { header { padding: 1rem 1rem; flex-direction: row; } .logo { margin-bottom: 0; font-size: 1.8rem; } }
        .fraser-inspired-page-v5 { max-width: 1800px; margin: 0 auto; padding: 0; background-color: var(--bg-color); }
        .breadcrumb-nav-v5 { padding: 1rem 1.5rem; margin-bottom: 0; font-size: 0.9rem; background-color: var(--card-bg); border-bottom: 1px solid var(--card-border); }
        body.dark .breadcrumb-nav-v5 { background-color: var(--header-bg-dark); }
        .breadcrumb-nav-v5 .breadcrumb { list-style: none; padding: 0; margin: 0; display: flex; }
        .breadcrumb-nav-v5 .breadcrumb-item a { color: var(--accent-color); text-decoration: none; }
        .breadcrumb-nav-v5 .breadcrumb-item.active { color: var(--text-color); opacity: 0.7; }
        .breadcrumb-nav-v5 .breadcrumb-item + .breadcrumb-item::before { content: "/"; padding: 0 0.5rem; color: var(--text-color); opacity: 0.5; }
        .yacht-hero-section-v5 { position: relative; width: 100%; height: 85vh; overflow: hidden; }
        #heroYachtImageV5 { width: 100%; height: 100%; object-fit: cover; object-position: center; }
        .hero-overlay-v5 { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to bottom, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.6) 100%); z-index: 1; }
        .hero-text-content-v5 { position: absolute; bottom: 10%; left: 50%; transform: translateX(-50%); z-index: 2; color: #fff; text-align: center; width: 90%; max-width: 1200px; }
        .hero-text-content-v5 h1 { font-family: 'Didot', serif; font-size: 4rem; font-weight: bold; margin-bottom: 0.5rem; text-shadow: 2px 2px 8px rgba(0,0,0,0.7); }
        .hero-tagline-v5 { font-family: 'Montserrat', sans-serif; font-size: 1.5rem; font-weight: 300; opacity: 0.9; text-shadow: 1px 1px 6px rgba(0,0,0,0.6); }
        .yacht-header-content-v5 { padding: 2.5rem 1.5rem; background-color: var(--card-bg); margin-bottom: 2rem; }
        body.dark .yacht-header-content-v5 { background-color: var(--card-bg-dark); }
        .yacht-title-area-v5 .availability-fi { font-family: 'Montserrat', sans-serif; font-size: 0.9rem; font-weight: 500; color: var(--text-color); opacity: 0.8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 1.5rem; display: block; }
        .yacht-price-and-actions-v5 { display: flex; flex-direction: column; gap: 1.5rem; align-items: flex-start; margin-bottom: 2rem; }
        @media (min-width: 768px) { .yacht-price-and-actions-v5 { flex-direction: row; justify-content: space-between; align-items: center; } }
        .price-prominent-v5 { text-align: left; }
        .price-label-v5 { display: block; font-family: 'Montserrat', sans-serif; font-size: 0.9rem; color: var(--text-color); opacity: 0.7; margin-bottom: 0.25rem; }
        .price-amount-v5 { font-family: 'Didot', serif; font-size: 2.8rem; font-weight: bold; color: var(--accent-color); line-height: 1.1; }
        .actions-fi-v5 { display: flex; gap: 1rem; flex-wrap: wrap; }
        .btn-fi-v5 { font-family: 'Montserrat', sans-serif; padding: 0.9rem 1.8rem; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; border-radius: 4px; cursor: pointer; transition: all 0.3s ease; text-decoration: none; text-align: center; border: 1px solid transparent; min-width: 180px; }
        .btn-brochure-fi-v5 { background-color: var(--accent-color); color: var(--button-primary-text); }
        body.dark .btn-brochure-fi-v5 { color: #121212; }
        .btn-brochure-fi-v5:hover { background-color: var(--accent-hover); }
        .btn-inquire-fi-v5 { background-color: transparent; color: var(--accent-color); border: 1px solid var(--accent-color); }
        .btn-inquire-fi-v5:hover { background-color: var(--accent-color); color: var(--button-primary-text); }
        body.dark .btn-inquire-fi-v5:hover { color: #121212; }
        .yacht-key-specs-summary-v5 { padding-top: 1.5rem; border-top: 1px solid var(--card-border); }
        .yacht-key-specs-summary-v5 h3 { font-family: 'Montserrat', sans-serif; font-size: 1.2rem; font-weight: 600; color: var(--text-color); margin-bottom: 1rem; }
        .key-specs-grid-v5 { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.75rem 1.5rem; font-family: 'Montserrat', sans-serif; font-size: 0.95rem; }
        .spec-item-v5 span { font-weight: 500; color: var(--text-color); opacity: 0.8; margin-right: 0.5em; }
        .spec-item-v5 { color: var(--text-color); opacity: 0.9; }
        .yacht-bidding-section-v5 { padding: 2rem 1.5rem; margin-top: 2rem; margin-bottom: 2rem; background-color: var(--card-bg); border-radius: 4px; }
        .yacht-bidding-section-v5 h3 { font-family: 'Montserrat', sans-serif; font-size: 1.8rem; font-weight: 600; color: var(--text-color); margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 2px solid var(--accent-color); display: inline-block; }
        .bidding-info-grid-v5 { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; font-size: 1rem; }
        .bidding-info-item-v5 { background-color: var(--bg-color); padding: 1rem; border-radius: 4px; border: 1px solid var(--card-border); }
        body.dark .bidding-info-item-v5 { background-color: var(--header-bg-dark); }
        .bidding-info-item-v5 .label { display: block; font-size: 0.85rem; font-weight: 500; color: var(--text-color); opacity: 0.7; margin-bottom: 0.25rem; text-transform: uppercase; }
        .bidding-info-item-v5 .value { font-size: 1.2rem; font-weight: 600; color: var(--accent-color); }
        .bidding-form-v5 label { display: block; font-family: 'Montserrat', sans-serif; font-size: 0.9rem; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-color); }
        .bidding-form-v5 input[type="number"] { width: 100%; padding: 0.75rem 1rem; font-family: 'Montserrat', sans-serif; font-size: 1rem; border: 1px solid var(--card-border); border-radius: 4px; background-color: var(--bg-color); color: var(--text-color); margin-bottom: 1rem; box-sizing: border-box; }
        body.dark .bidding-form-v5 input[type="number"] { background-color: var(--header-bg-dark); }
        .bidding-form-v5 .btn-place-bid-v5 { font-family: 'Montserrat', sans-serif; padding: 0.9rem 1.8rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-radius: 4px; cursor: pointer; transition: all 0.3s ease; text-decoration: none; text-align: center; border: none; background-color: var(--accent-color); color: var(--button-primary-text); display: inline-block; width: 100%; }
        body.dark .bidding-form-v5 .btn-place-bid-v5 { color: #121212; }
        .bidding-form-v5 .btn-place-bid-v5:hover { background-color: var(--accent-hover); transform: translateY(-2px); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
        .yacht-gallery-fi-v5, .yacht-about-fi-v5, .yacht-special-features-fi-v5, .yacht-specification-table-fi-v5 { padding: 2rem 1.5rem; margin-bottom: 2rem; background-color: var(--card-bg); }
        .yacht-gallery-fi-v5:last-child, .yacht-about-fi-v5:last-child, .yacht-special-features-fi-v5:last-child, .yacht-specification-table-fi-v5:last-child { margin-bottom: 0; }
        .yacht-gallery-fi-v5 h3, .yacht-about-fi-v5 h2, .yacht-special-features-fi-v5 h2, .yacht-specification-table-fi-v5 h2 { font-family: 'Montserrat', sans-serif; font-size: 1.8rem; font-weight: 600; color: var(--text-color); margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 2px solid var(--accent-color); display: inline-block; }
        .thumbnail-preview-fi-v5 { display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 0.5rem; }
        .thumbnail-fi-v5 { width: 100px; height: 75px; object-fit: cover; border-radius: 4px; cursor: pointer; border: 2px solid var(--border-light); transition: all 0.2s ease; }
        body.dark .thumbnail-fi-v5 { border-color: var(--border-dark); }
        .thumbnail-fi-v5.active, .thumbnail-fi-v5:hover { border-color: var(--accent-color); transform: scale(1.05); }
        .main-gallery-image-container-v5 { margin-bottom: 1.5rem; text-align: center; }
        #mainGalleryImageDisplayV5 { width: 100%; max-width: 800px; max-height: 600px; object-fit: contain; border-radius: 4px; border: 1px solid var(--card-border); background-color: var(--bg-color); cursor: zoom-in; }
        .yacht-about-fi-v5 p { font-family: 'Montserrat', sans-serif; font-size: 1rem; line-height: 1.7; color: var(--text-color); opacity: 0.85; margin-bottom: 1rem; }
        .yacht-special-features-fi-v5 ul { list-style: disc; padding-left: 20px; font-family: 'Montserrat', sans-serif; font-size: 1rem; line-height: 1.7; color: var(--text-color); opacity: 0.85; }
        .yacht-special-features-fi-v5 li { margin-bottom: 0.5rem; }
        .spec-table-container-fi-v5 { display: grid; grid-template-columns: 1fr; gap: 2rem; }
        @media (min-width: 768px) { .spec-table-container-fi-v5 { grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); } }
        .spec-category-fi-v5 h3 { font-family: 'Montserrat', sans-serif; font-size: 1.3rem; font-weight: 600; color: var(--text-color); margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--card-border); }
        .spec-category-fi-v5 table { width: 100%; border-collapse: collapse; font-family: 'Montserrat', sans-serif; font-size: 0.95rem; }
        .spec-category-fi-v5 td { padding: 0.6rem 0.25rem; border-bottom: 1px solid var(--border-light); color: var(--text-color); opacity: 0.8; }
        body.dark .spec-category-fi-v5 td { border-bottom-color: var(--border-dark); }
        .spec-category-fi-v5 tr:last-child td { border-bottom: none; }
        .spec-category-fi-v5 td:first-child { font-weight: 500; opacity: 0.9; min-width: 130px; }
        @media (max-width: 991px) { .yacht-hero-section-v5 { height: 60vh; } .hero-text-content-v5 h1 { font-size: 3rem; } .hero-tagline-v5 { font-size: 1.3rem; } .price-amount-v5 { font-size: 2.4rem; } }
        @media (max-width: 767px) { .fraser-inspired-page-v5 { padding: 0; } .breadcrumb-nav-v5 { padding: 0.75rem 1rem; } .yacht-hero-section-v5 { height: 50vh; } .hero-text-content-v5 h1 { font-size: 2.2rem; } .hero-tagline-v5 { font-size: 1.1rem; } .yacht-header-content-v5 { padding: 2rem 1rem; margin-bottom: 1.5rem; } .price-amount-v5 { font-size: 2rem; } .actions-fi-v5 { flex-direction: column; align-items: stretch; } .btn-fi-v5 { width: 100%; margin-bottom: 0.5rem; } .key-specs-grid-v5 { grid-template-columns: 1fr; } .yacht-gallery-fi-v5, .yacht-about-fi-v5, .yacht-special-features-fi-v5, .yacht-specification-table-fi-v5 { padding: 1.5rem 1rem; margin-bottom: 1.5rem; } .yacht-gallery-fi-v5 h3, .yacht-about-fi-v5 h2, .yacht-special-features-fi-v5 h2, .yacht-specification-table-fi-v5 h2 { font-size: 1.5rem; } }
        @media (max-width: 480px) { .hero-text-content-v5 h1 { font-size: 1.8rem; } .hero-tagline-v5 { font-size: 1rem; } .price-amount-v5 { font-size: 1.8rem; } .yacht-key-specs-summary-v5 h3 {font-size: 1.1rem;} .spec-item-v5 { font-size: 0.9rem; } .thumbnail-fi-v5 { width: 80px; height: 60px; } }
        .lightbox-overlay-v5 { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.85); display: none; justify-content: center; align-items: center; z-index: 10000; padding: 20px; box-sizing: border-box; }
        .lightbox-content-v5 { max-width: 90%; max-height: 90%; display: block; object-fit: contain; border-radius: 4px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); }
        .lightbox-close-v5 { position: absolute; top: 20px; right: 35px; color: #fff; font-size: 40px; font-weight: bold; cursor: pointer; transition: color 0.3s ease; user-select: none; }
        .lightbox-close-v5:hover { color: #bbb; }
        .bidding-terms-v5 a { color: var(--accent-color); text-decoration: underline; }
        .bid-history-v5 { margin-top: 1.5rem; margin-bottom: 1.5rem; }
        .bid-history-v5 h4 { font-family: 'Montserrat', sans-serif; font-size: 1.1rem; font-weight: 600; color: var(--text-color); margin-bottom: 0.75rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--card-border); }
        .bid-history-list-v5 { list-style: none; padding: 0; margin: 0; max-height: 200px; overflow-y: auto; border: 1px solid var(--card-border); border-radius: 4px; }
        .bid-history-item-v5 { padding: 0.75rem 1rem; font-size: 0.9rem; color: var(--text-color); opacity: 0.9; border-bottom: 1px solid var(--card-border); }
        .bid-history-item-v5:last-child { border-bottom: none; }
        .bid-history-item-v5:nth-child(even) { background-color: var(--bg-color); }
        body.dark .bid-history-item-v5:nth-child(even) { background-color: #2a2a2a; }
        .bidder-name-v5 { font-weight: 600; }
        .bid-amount-v5 { color: var(--accent-color); font-weight: 500; }
        .bid-timestamp-v5 { font-size: 0.8rem; opacity: 0.7; margin-left: 0.5em; }
        .alert { padding: 1rem; margin-bottom: 1rem; border: 1px solid transparent; border-radius: .25rem; }
        .alert-success { color: #0f5132; background-color: #d1e7dd; border-color: #badbcc; }
        .alert-danger { color: #842029; background-color: #f8d7da; border-color: #f5c2c7; }
    </style>
</head>
<body class="<?php echo isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark' ? 'dark' : ''; ?>">
    <header>
        <div class="logo">THE VAULT</div>
        <button class="nav-toggle" aria-label="toggle navigation">
            <span class="hamburger"></span>
        </button>
        <nav class="nav-links-container">
            <a href="../Rest/index.php">Home</a>
            <a href="../horloge/horloges.php">Horloges</a>
            <a href="./jachten.php">Jachten</a>
            <a href="../auto's/autos.php">Auto's</a>
            <?php if (isLoggedIn()): ?>
                <a href="../dashboard.php">Account</a>
                <a href="../logout.php">Uitloggen</a>
            <?php else: ?>
                <a href="../login.php">Login</a>
            <?php endif; ?>
            <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
        </nav>
    </header>
    <main class="content-wrapper fraser-inspired-page-v5">
        <nav aria-label="breadcrumb" class="breadcrumb-nav-v5">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../Rest/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="./jachten.php">Jachten</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($jacht['naam']); ?></li>
            </ol>
        </nav>
        <section class="yacht-hero-section-v5">
            <img src="../<?php echo htmlspecialchars($jacht['afbeelding']); ?>" alt="<?php echo htmlspecialchars($jacht['naam']); ?> Hoofdafbeelding" id="heroYachtImageV5">
            <div class="hero-overlay-v5"></div>
            <div class="hero-text-content-v5">
                <h1><?php echo htmlspecialchars($jacht['naam']); ?></h1>
                <p class="hero-tagline-v5">Een meesterwerk van luxe en prestatie.</p>
            </div>
        </section>
        <section class="yacht-header-content-v5">
            <div class="yacht-title-area-v5">
                <p class="availability-fi">Nu Beschikbaar</p>
            </div>
            <div class="yacht-price-and-actions-v5">
                <div class="price-prominent-v5">
                    <span class="price-label-v5">Startprijs</span>
                    <span class="price-amount-v5">€<?php echo number_format($jacht['startprijs'], 0, ',', '.'); ?></span>
                </div>
                <div class="actions-fi-v5">
                    <a href="javascript:void(0);" id="downloadBrochureBtn" class="btn-fi-v5 btn-brochure-fi-v5">Brochure</a>
                    <a href="mailto:eigenaar@thevault.com?subject=Interesse%20in%20<?php echo htmlspecialchars($jacht['naam']); ?>" class="btn-fi-v5 btn-inquire-fi-v5">Contact Eigenaar</a>
                </div>
            </div>
            <div class="yacht-key-specs-summary-v5">
                <h3>Korte Specificaties</h3>
                <div class="key-specs-grid-v5">
                    <div class="spec-item-v5"><span>Bouwer:</span> <?php 
                        $parts = explode(' ', $jacht['naam']);
                        if (count($parts) > 1 && is_numeric($parts[0])) {
                            echo htmlspecialchars($parts[1]);
                        } else {
                            echo 'Op aanvraag';
                        }
                    ?></div>
                    <div class="spec-item-v5"><span>Lengte:</span> <?php 
                        if (preg_match('/(\d+)m/', $jacht['naam'], $matches)) {
                            echo $matches[1] . 'm';
                        } else {
                            echo 'Op aanvraag';
                        }
                    ?></div>
                    <div class="spec-item-v5"><span>Bouwjaar:</span> <?php 
                        if (preg_match('/(\d{4})/', $jacht['naam'], $matches)) {
                            echo $matches[1];
                        } else {
                            echo 'Op aanvraag';
                        }
                    ?></div>
                    <div class="spec-item-v5"><span>Gasten:</span> 8-10</div>
                    <div class="spec-item-v5"><span>Hutten:</span> 4</div>
                    <div class="spec-item-v5"><span>Bemanning:</span> 2-3</div>
                </div>
            </div>
        </section>
        <section class="yacht-bidding-section-v5">
            <h3>Plaats een Bod</h3>
            <?php if ($success_message): ?><div class="alert alert-success"><?php echo $success_message; ?></div><?php endif; ?>
            <?php if ($error_message): ?><div class="alert alert-danger"><?php echo $error_message; ?></div><?php endif; ?>
            <div class="bidding-info-grid-v5">
                <div class="bidding-info-item-v5">
                    <span class="label">Huidig Hoogste Bod</span>
                    <span class="value" id="currentHighestBidV5">€<?php echo number_format($hoogste_bod, 0, ',', '.'); ?></span> 
                </div>
                <div class="bidding-info-item-v5">
                    <span class="label">Minimale Bodverhoging</span>
                    <span class="value">€10.000</span>
                </div>
            </div>
            <div class="bid-history-v5">
                <h4>Recente Biedingen</h4>
                <?php if (count($bids) > 0): ?>
                <ul class="bid-history-list-v5">
                    <?php foreach($bids as $bid): ?>
                    <li class="bid-history-item-v5">
                        <span class="bidder-name-v5"><?php echo htmlspecialchars($bid['naam']); ?></span> - 
                        <span class="bid-amount-v5">€<?php echo number_format($bid['bedrag'], 0, ',', '.'); ?></span>
                        <span class="bid-timestamp-v5">(<?php echo date("d-m-Y H:i", strtotime($bid['datum'])); ?>)</span>
                        <?php if (isset($_SESSION['user_id']) && $bid['user_id'] == $_SESSION['user_id']): ?>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="delete_bid_id" value="<?php echo $bid['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger ms-2" onclick="return confirm('Weet u zeker dat u dit bod wilt verwijderen?');" title="Verwijder bod"><i class="fa fa-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php else: ?>
                    <p>Er zijn nog geen biedingen geplaatst.</p>
                <?php endif; ?>
            </div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <form class="bidding-form-v5" id="placeBidFormV5" method="POST">
                    <label for="bidAmountV5">Uw bod (€):</label>
                    <input type="number" id="bidAmountV5" name="bidAmount" placeholder="Voer uw bod in" required min="<?php echo $hoogste_bod + 10000; ?>"> 
                    <button type="submit" class="btn-fi-v5 btn-place-bid-v5">Plaats Bod</button>
                </form>
            <?php else: ?>
                <p>U moet <a href="../login.php">ingelogd</a> zijn om een bod te kunnen plaatsen.</p>
            <?php endif; ?>
        </section>
        <section class="yacht-about-fi-v5">
            <h2>Meer over de <?php echo htmlspecialchars($jacht['naam']); ?></h2>
            <p><?php echo nl2br(htmlspecialchars($jacht['beschrijving'])); ?></p>
        </section>

        <section class="yacht-gallery-fi-v5">
            <h3>Fotogalerij</h3>
            <div class="main-gallery-image-container-v5">
                <img src="../<?php echo htmlspecialchars($jacht['afbeelding']); ?>" alt="Grote afbeelding jacht" id="mainGalleryImageDisplayV5">
            </div>
            <div class="thumbnail-preview-fi-v5">
                <img src="../<?php echo htmlspecialchars($jacht['afbeelding']); ?>" alt="Thumbnail 1" class="thumbnail-fi-v5 active" onclick="updateMainGalleryImageV5(this, '../<?php echo htmlspecialchars($jacht['afbeelding']); ?>')">
                <!-- Additional gallery images would be added here from database if available -->
            </div>
        </section>

        <section class="yacht-special-features-fi-v5">
            <h2>Bijzondere Kenmerken</h2>
            <ul>
                <li>Luxe accommodatie met hoogwaardige afwerking</li>
                <li>Ruime salon en eetgedeelte</li>
                <li>Moderne navigatie en veiligheidsuitrusting</li>
                <li>Uitstekende zeewaardigheid</li>
                <li>Professioneel onderhouden</li>
                <li>Ideaal voor charter of privégebruik</li>
            </ul>
        </section>

        <section class="yacht-specification-table-fi-v5">
            <h2>Uitgebreide specs</h2>
            <div class="spec-table-container-fi-v5">
                <div class="spec-category-fi-v5">
                    <h3>Accommodatie</h3>
                    <table>
                        <tr><td>Gasten</td><td>8-10</td></tr>
                        <tr><td>Hutten</td><td>4</td></tr>
                        <tr><td>Hutconfiguratie</td><td>1 Master, 1 VIP, 2 Gasten</td></tr>
                        <tr><td>Bemanning</td><td>2-3</td></tr>
                    </table>
                </div>
                <div class="spec-category-fi-v5">
                    <h3>Constructie & Ontwerp</h3>
                    <table>
                        <tr><td>Bouwjaar</td><td><?php 
                            $jaar = '';
                            if (preg_match('/(\d{4})/', $jacht['naam'], $matches)) {
                                $jaar = $matches[1];
                            }
                            echo $jaar ?: 'Op aanvraag';
                        ?></td></tr>
                        <tr><td>Bouwer</td><td><?php 
                            $parts = explode(' ', $jacht['naam']);
                            if (count($parts) > 1 && is_numeric($parts[0])) {
                                echo htmlspecialchars($parts[1]);
                            } else {
                                echo 'Op aanvraag';
                            }
                        ?></td></tr>
                        <tr><td>Cascomateriaal</td><td>GRP (Glasvezel)</td></tr>
                        <tr><td>Classificatie</td><td>CE Categorie A</td></tr>
                    </table>
                </div>
                <div class="spec-category-fi-v5">
                    <h3>Afmetingen & Volume</h3>
                    <table>
                        <tr><td>Lengte</td><td><?php 
                            if (preg_match('/(\d+)m/', $jacht['naam'], $matches)) {
                                echo $matches[1] . 'm';
                            } else {
                                echo 'Op aanvraag';
                            }
                        ?></td></tr>
                        <tr><td>Breedte</td><td>Op aanvraag</td></tr>
                        <tr><td>Diepgang</td><td>Op aanvraag</td></tr>
                        <tr><td>Brutotonnage</td><td>Op aanvraag</td></tr>
                    </table>
                </div>
                <div class="spec-category-fi-v5">
                    <h3>Prestaties & Motoren</h3>
                    <table>
                        <tr><td>Kruissnelheid</td><td>20-25 knopen</td></tr>
                        <tr><td>Max snelheid</td><td>28-35 knopen</td></tr>
                        <tr><td>Bereik</td><td>300-400 zeemijl</td></tr>
                        <tr><td>Motoren</td><td>Op aanvraag</td></tr>
                        <tr><td>Brandstofcapaciteit</td><td>Op aanvraag</td></tr>
                    </table>
                </div>
                <div class="spec-category-fi-v5">
                    <h3>Uitrusting & Kenmerken</h3>
                    <table>
                        <tr><td>Stabilisatoren</td><td>Op aanvraag</td></tr>
                        <tr><td>Airconditioning</td><td>Ja</td></tr>
                        <tr><td>Generator</td><td>Op aanvraag</td></tr>
                        <tr><td>Watermaker</td><td>Op aanvraag</td></tr>
                    </table>
                </div>
            </div>
        </section>
    </main>
    <div id="imageLightboxV5" class="lightbox-overlay-v5">
        <span class="lightbox-close-v5" title="Sluiten">&times;</span>
        <img class="lightbox-content-v5" id="lightboxImageV5" src="" alt="Vergrote afbeelding jacht">
    </div>
    <footer>
        &copy; 2025 The Vault — Alle rechten voorbehouden.
    </footer>
    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const currentTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

        function applyTheme(theme) {
            if (theme === 'dark') {
                document.body.classList.add('dark');
                themeToggle.textContent = '☀️'; 
            } else {
                document.body.classList.remove('dark');
                themeToggle.textContent = '🌙';
            }
        }
        applyTheme(currentTheme);

        themeToggle.addEventListener('click', () => {
            let theme = document.body.classList.contains('dark') ? 'light' : 'dark';
            applyTheme(theme);
            localStorage.setItem('theme', theme);
        });

        const navToggle = document.querySelector('.nav-toggle');
        const navLinksContainer = document.querySelector('.nav-links-container');
        if (navToggle) {
            navToggle.addEventListener('click', () => {
                navToggle.classList.toggle('active');
                navLinksContainer.classList.toggle('active');
            });
        }
        
        // Gallery functionality
        function updateMainGalleryImageV5(thumbnail, imageSrc) {
            const mainImage = document.getElementById('mainGalleryImageDisplayV5');
            const allThumbnails = document.querySelectorAll('.thumbnail-fi-v5');
            
            // Update main image
            mainImage.src = imageSrc;
            
            // Update active thumbnail
            allThumbnails.forEach(thumb => thumb.classList.remove('active'));
            thumbnail.classList.add('active');
        }

        // Initialize gallery with first image
        document.addEventListener('DOMContentLoaded', function() {
            const firstThumbnail = document.querySelector('.thumbnail-fi-v5');
            if (firstThumbnail) {
                const firstImageSrc = firstThumbnail.getAttribute('onclick').match(/'([^']+)'/)[1];
                updateMainGalleryImageV5(firstThumbnail, firstImageSrc);
            }
        });

        // PDF Generation etc. can be added here as needed
    </script>
</body>
</html> 