<?php
// -- actions/user-process.php --
// Super Admin: manages admins. Admin: manages regular users.

// Block regular users entirely
if ($_SESSION['role'] === 'regular') {
    header('Location: ?action=dashboard');
    exit;
}

if ($action === 'users_store') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf($_POST['csrf_token']);

        $role_to_create = $_POST['role'];

        // Super Admin can only create admins
        if ($_SESSION['role'] === 'super_admin' && $role_to_create !== 'admin') {
            $_SESSION['error'] = "Super Admin can only create admin accounts.";
            header('Location: ?action=users');
            exit;
        }

        // Admin can only create regular users
        if ($_SESSION['role'] === 'admin' && $role_to_create !== 'regular') {
            $_SESSION['error'] = "Admin can only create regular user accounts.";
            header('Location: ?action=users');
            exit;
        }

        // Check if username already exists (prepared statement = SQL injection safe)
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param('s', $_POST['username']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $_SESSION['error'] = "Username already exists.";
            header('Location: ?action=users_add');
            $stmt->close();
            exit;
        }
        $stmt->close();

        // Create user with hashed password and hashed ID
        $id = generate_id();
        $username = trim($_POST['username']);
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $status = 'active';

        $stmt = $conn->prepare("INSERT INTO users (id, username, password_hash, role, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $id, $username, $password_hash, $role_to_create, $status);
        $stmt->execute();
        $stmt->close();

        $_SESSION['success'] = ucfirst($role_to_create) . " account created successfully.";
        header('Location: ?action=users');
        exit;
    }

} elseif ($action === 'users_archive') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf($_POST['csrf_token']);
        $target = find_by_id($conn, 'users', $_POST['id']);

        if (!$target || $target['id'] === $_SESSION['user_id']) {
            $_SESSION['error'] = "Cannot archive this user.";
        } elseif ($_SESSION['role'] === 'super_admin' && $target['role'] !== 'admin') {
            $_SESSION['error'] = "Super Admin can only archive admin accounts.";
        } elseif ($_SESSION['role'] === 'admin' && $target['role'] !== 'regular') {
            $_SESSION['error'] = "Admin can only archive regular user accounts.";
        } else {
            update_status($conn, 'users', $_POST['id'], 'archived');
            $_SESSION['success'] = "User archived successfully.";
        }
        header('Location: ?action=users');
        exit;
    }

} elseif ($action === 'users_reset_password') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf($_POST['csrf_token']);
        $target = find_by_id($conn, 'users', $_POST['id']);

        if (!$target) {
            $_SESSION['error'] = "User not found.";
        } elseif ($_SESSION['role'] === 'super_admin' && $target['role'] !== 'admin') {
            $_SESSION['error'] = "Super Admin can only reset admin passwords.";
        } elseif ($_SESSION['role'] === 'admin' && $target['role'] !== 'regular') {
            $_SESSION['error'] = "Admin can only reset regular user passwords.";
        } else {
            $new_hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $stmt->bind_param('ss', $new_hash, $_POST['id']);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success'] = "Password reset successfully.";
        }
        header('Location: ?action=users');
        exit;
    }
}
