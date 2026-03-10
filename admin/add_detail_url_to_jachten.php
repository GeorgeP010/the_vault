<?php
require_once '../assets/includes/config.php';

try {
    $pdo = getDBConnection();

    // Add detail_url column if it doesn't exist
    $pdo->exec("ALTER TABLE jachten ADD COLUMN detail_url TEXT");

    // Update existing records with detail URLs
    $pdo->exec("
        UPDATE jachten SET detail_url = 'jacht-detail-sunseeker-manhattan-84.php' WHERE naam LIKE '%Sunseeker Manhattan%'
    ");
    $pdo->exec("
        UPDATE jachten SET detail_url = 'jacht-detail-benetti-60.php' WHERE naam LIKE '%Benetti%'
    ");
    $pdo->exec("
        UPDATE jachten SET detail_url = 'jacht-detail-mangusta-108.php' WHERE naam LIKE '%Mangusta%'
    ");
    $pdo->exec("
        UPDATE jachten SET detail_url = 'jacht-detail-sunseeker-116-yacht.php' WHERE naam LIKE '%Sunseeker 116%'
    ");
    $pdo->exec("
        UPDATE jachten SET detail_url = 'jacht-detail-tecnomar-lamborghini-63.php' WHERE naam LIKE '%Tecnomar%'
    ");
    $pdo->exec("
        UPDATE jachten SET detail_url = 'jacht-detail-ada-yacht-50z.php' WHERE naam LIKE '%Ada%'
    ");

    echo "Detail URLs zijn succesvol toegevoegd aan de jachten tabel.\n";

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage() . "\n");
}
?> 