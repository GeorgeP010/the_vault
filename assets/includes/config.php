<?php
// Configuration file
session_start();

// Database configuration
$db_file = __DIR__ . '/../../database/vault_users.db';

// Database connection function
function getDBConnection() {
    global $db_file;
    try {
        $pdo = new PDO("sqlite:$db_file");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../auth/login.php');
        exit();
    }
}

// Redirect if already logged in
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header('Location: ../auth/dashboard.php');
        exit();
    }
}

// Get user profile photo
function getUserProfilePhoto($user_id = null) {
    if (!$user_id && !isLoggedIn()) {
        return null;
    }
    
    if (!$user_id) {
        $user_id = $_SESSION['user_id'];
    }
    
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT profile_photo FROM users WHERE id = :user_id");
        $stmt->execute([':user_id' => $user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ? $result['profile_photo'] : null;
    } catch (PDOException $e) {
        return null;
    }
} 