<?php
// -- index.php --
// Main entry point. Starts the session, connects to DB, then routes the request.

session_start();

require_once "./db_conn.php";
require_once "./helpers.php";

// Determine which page/action is being requested
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Pages that do NOT require a login
$public_pages = ['login', 'authenticate', 'signup', 'signup_process', 'forgot_password', 'reset_request'];

// Redirect to login if the user is not logged in
if (!isset($_SESSION['user_id']) && !in_array($action, $public_pages)) {
    header('Location: ?action=login');
    exit;
}

// Route the request to the correct page or action handler
switch ($action) {

    // ---- Authentication ----

    case 'login':
        if (isset($_SESSION['user_id'])) { header('Location: ?action=dashboard'); exit; }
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

    // ---- Dashboard ----

    case 'dashboard':
        include 'views/dashboard.php';
        break;

    // ---- Items ----
    // All logged-in users can view and add items.
    // Regular users' added items go to "pending" for admin approval.
    // Only admins/super_admins can edit, archive, restore, or approve items.

    case 'items':
        include 'views/items/list.php';
        break;

    case 'items_add':
        // All roles can access the add item form
        include 'views/items/form.php';
        break;

    case 'items_store':
        // All roles can submit a new item (regular = pending, admin/super_admin = approved)
        require 'actions/item-process.php';
        break;

    case 'items_edit':
        // Only admin and super_admin can edit items
        if ($_SESSION['role'] === 'regular') { header('Location: ?action=items'); exit; }
        $id   = isset($_GET['id']) ? $_GET['id'] : null;
        $item = $id ? find_by_id($conn, 'items', $id) : null;
        if (!$item) { header('Location: ?action=items'); exit; }
        include 'views/items/form.php';
        break;

    case 'items_update':
    case 'items_archive':
    case 'items_restore':
    case 'items_approve':
        // Only admin and super_admin can manage items
        if ($_SESSION['role'] === 'regular') { header('Location: ?action=items'); exit; }
        require 'actions/item-process.php';
        break;

    // ---- User Management (admin / super_admin only) ----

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