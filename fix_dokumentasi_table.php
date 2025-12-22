<?php
/**
 * Fix Dokumentasi Table - Add created_at and updated_at columns
 */

require_once 'config/db_config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Fix Dokumentasi Table</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #1a1a1a; color: #fff; }
        .success { color: #4ade80; }
        .error { color: #f87171; }
        h2 { color: #f97316; }
    </style>
</head>
<body>";

echo "<h1>🔧 Fix Dokumentasi Table</h1>";

// Check if created_at and updated_at columns exist
$columnsCheck = $conn->query("DESCRIBE dokumentasi");
$columns = [];
while ($row = $columnsCheck->fetch_assoc()) {
    $columns[] = $row['Field'];
}

// Add missing columns if needed
if (!in_array('created_at', $columns)) {
    echo "<p>Adding 'created_at' column...</p>";
    $sql = "ALTER TABLE dokumentasi ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
    if ($conn->query($sql)) {
        echo "<p class='success'>✓  created_at column added successfully!</p>";
    } else {
        echo "<p class='error'>❌ Error: " . $conn->error . "</p>";
    }
}

if (!in_array('updated_at', $columns)) {
    echo "<p>Adding 'updated_at' column...</p>";
    $sql = "ALTER TABLE dokumentasi ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP";
    if ($conn->query($sql)) {
        echo "<p class='success'>✓ updated_at column added successfully!</p>";
    } else {
        echo "<p class='error'>❌ Error: " . $conn->error . "</p>";
    }
}

// Show current table structure
echo "<h2>Current Table Structure:</h2>";
echo "<pre>";
$result = $conn->query("DESCRIBE dokumentasi");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
echo "</pre>";

// Show current data
echo "<h2>Current Data:</h2>";
echo "<pre>";
$result = $conn->query("SELECT id, judul, foto, created_at FROM dokumentasi");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . "\n";
        echo "Judul: " . $row['judul'] . "\n";
        echo "Foto: " . ($row['foto'] ?: '(empty)') . "\n";
        echo "Created: " . ($row['created_at'] ?? 'N/A') . "\n";
        echo "---\n";
    }
} else {
    echo "No data found.\n";
}
echo "</pre>";

echo "<p><a href='pages/dokumentasi/dokumentasiKegiatan.php' style='color: #f97316;'>→ Back to Dokumentasi List</a></p>";
echo "</body></html>";

$conn->close();
?>
