<?php
/**
 * Kehadiran Helper Functions
 * Centralized CRUD operations for kehadiran (attendance)
 */

require_once __DIR__ . '/../../core/db.php';
require_once __DIR__ . '/../../core/validation.php';

/**
 * Insert a new kehadiran record.
 * @param array $data ['anggota_id','tanggal','status']
 * @return bool
 */
function insertKehadiran(array $data): bool {
    $missing = validateRequired($data, ['anggota_id','tanggal','status']);
    if (!empty($missing)) return false;
    if (!validateDate($data['tanggal'])) return false;

    $stmt = dbPrepare("INSERT INTO kehadiran (anggota_id, tanggal, status) VALUES (?,?,?)");
    $stmt->bind_param('iss', $data['anggota_id'], $data['tanggal'], $data['status']);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

/**
 * Update existing kehadiran record.
 * @param int $id
 * @param array $data
 * @return bool
 */
function updateKehadiran(int $id, array $data): bool {
    $missing = validateRequired($data, ['anggota_id','tanggal','status']);
    if (!empty($missing)) return false;
    if (!validateDate($data['tanggal'])) return false;

    $stmt = dbPrepare("UPDATE kehadiran SET anggota_id=?, tanggal=?, status=? WHERE id=?");
    $stmt->bind_param('issi', $data['anggota_id'], $data['tanggal'], $data['status'], $id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

/**
 * Delete kehadiran record.
 * @param int $id
 * @return bool
 */
function deleteKehadiran(int $id): bool {
    $stmt = dbPrepare("DELETE FROM kehadiran WHERE id=?");
    $stmt->bind_param('i', $id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

/**
 * Get kehadiran by ID.
 * @param int $id
 * @return array|null
 */
function getKehadiranById(int $id): ?array {
    $stmt = dbPrepare("SELECT * FROM kehadiran WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

/**
 * Get all kehadiran records.
 * @return array
 */
function getAllKehadiran(): array {
    $result = dbQuery("SELECT * FROM kehadiran ORDER BY tanggal DESC");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}
?>
