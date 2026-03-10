<?php
require_once 'config.php';

try {
    $pdo = getDBConnection();

    // Check if profile_photo column already exists
    $stmt = $pdo->query("PRAGMA table_info(users)");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $hasProfilePhoto = false;
    foreach ($columns as $column) {
        if ($column['name'] === 'profile_photo') {
            $hasProfilePhoto = true;
            break;
        }
    }

    if (!$hasProfilePhoto) {
        // Add profile_photo column to users table
        $pdo->exec("ALTER TABLE users ADD COLUMN profile_photo TEXT");
        echo "Profielfoto kolom succesvol toegevoegd aan de users tabel.\n";
    } else {
        echo "Profielfoto kolom bestaat al in de users tabel.\n";
    }

    // Create uploads directory if it doesn't exist
    $uploadsDir = __DIR__ . '/../../uploads/profile_photos';
    if (!file_exists($uploadsDir)) {
        mkdir($uploadsDir, 0755, true);
        echo "Uploads directory succesvol aangemaakt: $uploadsDir\n";
    } else {
        echo "Uploads directory bestaat al: $uploadsDir\n";
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage() . "\n");
}
?> 