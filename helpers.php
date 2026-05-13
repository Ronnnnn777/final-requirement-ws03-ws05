<?php
// -- helpers.php --
// Shared functions used across the application

// ---- CSRF Protection ----

// Generate and store a CSRF token in the session
function generate_csrf() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify that the submitted token matches the one in the session
function verify_csrf($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        die("Invalid request. Please go back and try again.");
    }
}

// ---- Output Safety ----

// Safely display user data on the page (prevents XSS attacks)
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// ---- Database Helpers ----

// Generate a random unique ID for new records
function generate_id() {
    return bin2hex(random_bytes(8));
}

// Find a single row by its ID from a given table
function find_by_id($conn, $table, $id) {
    $allowed_tables = ['users', 'items'];
    if (!in_array($table, $allowed_tables)) return null;

    $stmt = $conn->prepare("SELECT * FROM $table WHERE id = ? LIMIT 1");
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $row;
}

// Update the status column of a row in a given table
function update_status($conn, $table, $id, $status) {
    $allowed_tables = ['users', 'items'];
    if (!in_array($table, $allowed_tables)) return false;

    $stmt = $conn->prepare("UPDATE $table SET status = ? WHERE id = ?");
    $stmt->bind_param('ss', $status, $id);
    $stmt->execute();
    $stmt->close();

    return true;
}
