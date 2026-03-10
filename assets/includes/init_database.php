<?php
require_once 'config.php';

try {
    $pdo = getDBConnection();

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

    // Create autos table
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

    // Create berichten table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS berichten (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            item_id INTEGER NOT NULL,
            categorie TEXT NOT NULL,
            bericht TEXT NOT NULL,
            datum TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users (id)
        )
    ");

    echo "Database tabellen zijn succesvol aangemaakt.\n";

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage() . "\n");
}
?> 