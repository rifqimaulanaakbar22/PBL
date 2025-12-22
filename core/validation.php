<?php
/**
 * Core Validation Helper
 * Provides generic validation and sanitization functions
 */

/**
 * Sanitize a string input (trim, strip tags, encode special chars)
 * @param string $value
 * @return string
 */
function sanitizeString(string $value): string {
    $value = trim($value);
    $value = strip_tags($value);
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate required fields are not empty
 * @param array $data Associative array of field => value
 * @param array $required List of required field keys
 * @return array List of missing field names (empty if all present)
 */
function validateRequired(array $data, array $required): array {
    $missing = [];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            $missing[] = $field;
        }
    }
    return $missing;
}

/**
 * Validate date string (Y-m-d)
 * @param string $date
 * @return bool
 */
function validateDate(string $date): bool {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

/**
 * Validate integer range
 * @param mixed $value
 * @param int $min
 * @param int $max
 * @return bool
 */
function validateIntRange($value, int $min, int $max): bool {
    if (!is_numeric($value)) return false;
    $int = (int)$value;
    return $int >= $min && $int <= $max;
}

/**
 * Validate email format
 * @param string $email
 * @return bool
 */
function validateEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

?>
