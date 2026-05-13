<?php
// ============================================
// GADGET INVENTORY SYSTEM - Main Entry Point
// ============================================

// Include core configuration and helpers
require_once __DIR__ . '/core/config.php';

// Get the current page action
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id']) && !in_array($action, ['login', 'authenticate', 'signup', 'signup_process', 'forgot_password', 'reset_request'])) {
    header('Location: ?action=login');
    exit;
}

// Route to the correct action processor or view
switch ($action) {

    // --- Authentication ---
    case 'login':
        if (isset($_SESSION['user_id'])) {
            header('Location: ?action=dashboard');
            exit;
        }
        include 'views/login.php';
        break;

    case 'authenticate':
    case 'logout':
        require 'actions/auth-process.php';
        break;

    case 'signup':
        if (isset($_SESSION['user_id'])) { header('Location: ?action=dashboard'); exit; }
        include 'views/signup.php';
        break;

    case 'signup_process':
    case 'forgot_password':
    case 'reset_request':
        require 'actions/auth-process.php';
        break;

    // --- Dashboard ---
    case 'dashboard':
        include 'views/dashboard.php';
        break;

    // --- Items ---
    case 'items':
        include 'views/items/list.php';
        break;

    case 'items_add':
        if ($_SESSION['role'] === 'regular') { header('Location: ?action=items'); exit; }
        include 'views/items/form.php';
        break;

    case 'items_edit':
        $id = $_GET['id'] ?? null;
        $item = $id ? find_by_id($conn, 'items', $id) : null;
        if (!$item || $_SESSION['role'] === 'regular') {
            header('Location: ?action=items');
            exit;
        }
        include 'views/items/form.php';
        break;

    case 'items_store':
    case 'items_update':
    case 'items_archive':
    case 'items_restore':
    case 'items_approve':
        if ($_SESSION['role'] === 'regular' && $action !== 'items_store') {
            // Note: items_store allows regular users but sets status to pending
            header('Location: ?action=items');
            exit;
        }
        // Actually, user wants regular users to NOT be able to add new items at all.
        if ($_SESSION['role'] === 'regular') {
            header('Location: ?action=items');
            exit;
        }
        require 'actions/item-process.php';
        break;

    // --- Cart ---
    case 'cart':
        include 'views/cart.php';
        break;

    case 'cart_add':
    case 'cart_remove':
    case 'cart_clear':
        require 'actions/cart-process.php';
        break;

    // --- Users ---
    case 'users':
        if ($_SESSION['role'] === 'regular') { header('Location: ?action=dashboard'); exit; }
        include 'views/users/list.php';
        break;

    case 'users_add':
        if ($_SESSION['role'] === 'regular') { header('Location: ?action=dashboard'); exit; }
        include 'views/users/form.php';
        break;

    case 'users_store':
    case 'users_archive':
    case 'users_reset_password':
        if ($_SESSION['role'] === 'regular') { header('Location: ?action=dashboard'); exit; }
        require 'actions/user-process.php';
        break;

    default:
        echo "404 - Page not found.";
        break;
}

$conn->close();