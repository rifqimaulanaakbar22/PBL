<?php
/**
 * Core Database Helper
 * Centralized MySQLi connection using configuration.
 */

require_once __DIR__ . '/../config/db_config.php'; // $conn is defined here

// Simple wrapper for query execution with error handling
function dbQuery(string $sql, string $errorMessage = 'Database query error') {
    global $conn;
    $result = $conn->query($sql);
    if ($result === false) {
        error_log($errorMessage . ': ' . $conn->error);
        die('<p style="color:red;">' . htmlspecialchars($errorMessage) . '</p>');
    }
    return $result;
}

// Prepare statement wrapper
function dbPrepare(string $sql) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        error_log('Prepare failed: ' . $conn->error);
        die('<p style="color:red;">Database prepare error.</p>');
    }
    return $stmt;
}
?>
