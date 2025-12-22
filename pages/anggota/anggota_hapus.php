<?php
if (!isset($conn)) {
    include '../../config/db_config.php';
}

// Get anggota ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Check if anggota exists
    $stmt = $conn->prepare("SELECT nama FROM anggota WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $stmt->close(); // Close the first statement
        
        // Delete the anggota
        $stmt = $conn->prepare("DELETE FROM anggota WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt->close(); // Close statement even if no rows found
    }
}

// Redirect back to anggota list
header("Location: anggota.php");
exit;
?>
