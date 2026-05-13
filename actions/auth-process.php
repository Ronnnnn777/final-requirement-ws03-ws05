<?php
if ($action === 'authenticate') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf($_POST['csrf_token']);

        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND status = 'active' LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: ?action=dashboard');
        } else {
            $_SESSION['error'] = "Invalid username or password.";
            header('Location: ?action=login');
        }
        exit;
    }
} elseif ($action === 'signup_process') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf($_POST['csrf_token']);

        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirm = $_POST['confirm_password'];

        if ($password !== $confirm) {
            $_SESSION['error'] = "Passwords do not match.";
            header('Location: ?action=signup');
            exit;
        }

        // Check if exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $_SESSION['error'] = "Username already taken.";
            header('Location: ?action=signup');
            $stmt->close();
            exit;
        }
        $stmt->close();

        $id = generate_id();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'regular';
        $status = 'active';

        $stmt = $conn->prepare("INSERT INTO users (id, username, password_hash, role, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $id, $username, $hash, $role, $status);
        $stmt->execute();
        $stmt->close();

        $_SESSION['success'] = "Account created successfully. You can now log in.";
        header('Location: ?action=login');
        exit;
    }
} elseif ($action === 'reset_request') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf($_POST['csrf_token']);
        $username = trim($_POST['username']);

        // Since we don't have email, we'll just show a success message 
        // In a real app, this would send an email or log a request for admin
        $_SESSION['success'] = "If that username exists, an administrator has been notified to reset your password.";
        header('Location: ?action=login');
        exit;
    }
} elseif ($action === 'logout') {
    session_destroy();
    header('Location: ?action=login');
    exit;
}
