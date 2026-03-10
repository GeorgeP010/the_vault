<?php
require_once 'config.php';

try {
    $pdo = getDBConnection();
    
    echo "Database verbinding succesvol!\n\n";
    
    // Check users table
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $user_count = $stmt->fetchColumn();
    echo "Aantal gebruikers: $user_count\n";
    
    // Check jachten table
    $stmt = $pdo->query("SELECT COUNT(*) FROM jachten");
    $jacht_count = $stmt->fetchColumn();
    echo "Aantal jachten: $jacht_count\n";
    
    // Check biedingen table
    $stmt = $pdo->query("SELECT COUNT(*) FROM biedingen");
    $bid_count = $stmt->fetchColumn();
    echo "Aantal biedingen: $bid_count\n";
    
    // Check horloges table
    $stmt = $pdo->query("SELECT COUNT(*) FROM horloges");
    $horloge_count = $stmt->fetchColumn();
    echo "Aantal horloges: $horloge_count\n";
    
    // Check autos table
    $stmt = $pdo->query("SELECT COUNT(*) FROM autos");
    $auto_count = $stmt->fetchColumn();
    echo "Aantal auto's: $auto_count\n";
    
    // Check berichten table
    $stmt = $pdo->query("SELECT COUNT(*) FROM berichten");
    $bericht_count = $stmt->fetchColumn();
    echo "Aantal berichten: $bericht_count\n";
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage() . "\n");
}
?> 