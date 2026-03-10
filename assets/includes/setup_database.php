<?php
// Enable full error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Centrale Database Setup</h1>";
echo "<p>Dit script configureert alle benodigde tabellen. Refresh de pagina als je aanpassingen hebt gemaakt in dit script.</p><hr>";

require_once 'config.php';

try {
    $pdo = getDBConnection();
    echo "<p style='color:green;'>✅ Database connectie gelukt.</p>";

    // Create users table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            email TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            first_name TEXT NOT NULL,
            last_name TEXT NOT NULL,
            naam TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>✅ Tabel 'users' gecontroleerd/aangemaakt.</p>";

    // Create jachten table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS jachten (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            naam TEXT NOT NULL,
            tagline TEXT,
            afbeelding TEXT,
            detail_url TEXT,
            startprijs REAL,
            einddatum TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>✅ Tabel 'jachten' gecontroleerd/aangemaakt.</p>";

    // Create biedingen table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS biedingen (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            jacht_id INTEGER NOT NULL,
            bedrag REAL NOT NULL,
            datum TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users (id),
            FOREIGN KEY (jacht_id) REFERENCES jachten (id)
        )
    ");
    echo "<p>✅ Tabel 'biedingen' (voor jachten) gecontroleerd/aangemaakt.</p>";

    // Create horloges table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS horloges (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            naam TEXT NOT NULL,
            tagline TEXT,
            afbeelding TEXT,
            detail_url TEXT,
            startprijs REAL,
            einddatum TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>✅ Tabel 'horloges' gecontroleerd/aangemaakt.</p>";

    // Create autos table - Force drop and recreate to add startprijs to old tables
    $pdo->exec("DROP TABLE IF EXISTS autos;");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS autos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            naam TEXT NOT NULL,
            tagline TEXT,
            afbeelding TEXT,
            detail_url TEXT,
            startprijs REAL,
            einddatum TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>✅ Tabel 'autos' gecontroleerd/aangemaakt (met force-recreate).</p>";

    // Insert sample data only if the table is empty
    $stmt_auto_check = $pdo->query("SELECT COUNT(*) FROM autos");
    if ($stmt_auto_check->fetchColumn() == 0) {
        $pdo->exec("
            INSERT INTO autos (naam, tagline, startprijs, afbeelding, detail_url) VALUES
            ('Porsche Taycan 4 Sedan', 'Elegantie op de weg.', 107700, 'auto''s/Main.jpg', 'porsche-taycan-detail.php'),
            ('Lamborghini Urus', 'Comfort en technologie, perfect gecombineerd voor de moderne bestuurder.', 233000, 'auto''s/uruscar1.jpg', 'lamborghini-urus-detail.php'),
            ('Bugatti Chiron', 'De ultieme samensmelting van kunst, vorm en techniek.', 2800000, 'auto''s/bugatticar1.jpg', 'bugatti-chiron-detail.php')
        ");
        echo "<p>✅ Voorbeelddata voor 'autos' toegevoegd.</p>";
    }

    // Create auto_biedingen table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS auto_biedingen (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            auto_id INTEGER NOT NULL,
            bedrag REAL NOT NULL,
            datum TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users (id),
            FOREIGN KEY (auto_id) REFERENCES autos (id)
        )
    ");
    echo "<p>✅ Tabel 'auto_biedingen' gecontroleerd/aangemaakt.</p>";

    echo "<hr><h2 style='color:green;'>Database setup succesvol voltooid!</h2>";

} catch (PDOException $e) {
    die("<h2 style='color: red;'>Databasefout tijdens setup:</h2><pre>" . $e->getMessage() . "</pre>");
}
?> 