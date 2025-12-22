<?php
/**
 * Anggota Helper Functions
 * Centralized CRUD operations for anggota (members)
 */

require_once __DIR__ . '/../../core/db.php';
require_once __DIR__ . '/../../core/validation.php';

/**
 * Insert a new anggota record.
 * @param array $data Associative array with keys: nama, nim, jurusan, angkatan, telepon, email
 * @return bool True on success
 */
function insertAnggota(array $data): bool {
    // Validate required fields
    $missing = validateRequired($data, ['nama', 'nim', 'jurusan', 'angkatan']);
    if (!empty($missing)) {
        // Could log or throw exception; for now just return false
        return false;
    }
    // Optional fields sanitization
    $data['telepon'] = $data['telepon'] ?? '';
    $data['email'] = $data['email'] ?? '';

    $stmt = dbPrepare("INSERT INTO anggota (nama, nim, jurusan, angkatan, telepon, email) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        'ssssss',
        $data['nama'],
        $data['nim'],
        $data['jurusan'],
        $data['angkatan'],
        $data['telepon'],
        $data['email']
    );
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

/**
 * Update an existing anggota record.
 * @param int $id Anggota ID
 * @param array $data Same keys as insertAnggota
 * @return bool
 */
function updateAnggota(int $id, array $data): bool {
    $missing = validateRequired($data, ['nama', 'nim', 'jurusan', 'angkatan']);
    if (!empty($missing)) {
        return false;
    }
    $data['telepon'] = $data['telepon'] ?? '';
    $data['email'] = $data['email'] ?? '';

    $stmt = dbPrepare("UPDATE anggota SET nama=?, nim=?, jurusan=?, angkatan=?, telepon=?, email=? WHERE id=?");
    $stmt->bind_param(
        'ssssssi',
        $data['nama'],
        $data['nim'],
        $data['jurusan'],
        $data['angkatan'],
        $data['telepon'],
        $data['email'],
        $id
    );
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

/**
 * Delete an anggota record.
 * @param int $id
 * @return bool
 */
function deleteAnggota(int $id): bool {
    $stmt = dbPrepare("DELETE FROM anggota WHERE id=?");
    $stmt->bind_param('i', $id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

/**
 * Fetch a single anggota by ID.
 * @param int $id
 * @return array|null Associative row or null if not found
 */
function getAnggotaById(int $id): ?array {
    $stmt = dbPrepare("SELECT * FROM anggota WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

/**
 * Fetch all anggota records.
 * @return array List of associative rows
 */
function getAllAnggota(): array {
    $result = dbQuery("SELECT * FROM anggota ORDER BY nama ASC");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}
?>
