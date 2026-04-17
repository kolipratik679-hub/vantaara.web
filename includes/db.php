<?php
/**
 * Vantaara — Database Connection
 * Future-ready MySQL connection using PDO
 * 
 * Uncomment and configure when MySQL backend is ready
 */

// ============================================
// DATABASE CONFIGURATION
// ============================================

/*
$db_config = [
    'host'     => 'localhost',
    'dbname'   => 'vantaara_db',
    'username' => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
];

try {
    $dsn = "mysql:host={$db_config['host']};dbname={$db_config['dbname']};charset={$db_config['charset']}";
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, $db_config['username'], $db_config['password'], $options);
    
} catch (PDOException $e) {
    // Log error securely — never expose to client
    error_log("Database Connection Error: " . $e->getMessage());
    
    // Return generic error
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Service temporarily unavailable.']);
    exit;
}
*/

// ============================================
// DATABASE SCHEMA (Run when setting up MySQL)
// ============================================

/*
CREATE DATABASE IF NOT EXISTS vantaara_db 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE vantaara_db;

CREATE TABLE IF NOT EXISTS leads (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100) NOT NULL,
    phone           VARCHAR(15) NOT NULL,
    email           VARCHAR(100),
    configuration   ENUM('2BHK', '3BHK') DEFAULT '2BHK',
    site_visit_date DATE NULL,
    source          VARCHAR(50) DEFAULT 'website',
    form_location   VARCHAR(50) DEFAULT 'main',
    ip_address      VARCHAR(45),
    user_agent      VARCHAR(255),
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status          ENUM('new', 'contacted', 'follow_up', 'converted', 'lost') DEFAULT 'new',
    notes           TEXT,
    
    INDEX idx_phone (phone),
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created (created_at),
    INDEX idx_config (configuration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
*/

?>
