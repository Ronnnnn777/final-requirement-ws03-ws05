<?php
// actions/cart-process.php

if ($action === 'cart_add') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf($_POST['csrf_token']);
        
        $item_id = $_POST['id'];
        $user_id = $_SESSION['user_id'];
        
        // Check if item exists and is approved
        $item = find_by_id($conn, 'items', $item_id);
        if (!$item || $item['status'] !== 'approved') {
            $_SESSION['error'] = "Item not found or unavailable.";
            header('Location: ?action=items');
            exit;
        }
        
        // Check if already in cart
        $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND item_id = ?");
        $stmt->bind_param('ss', $user_id, $item_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $existing = $result->fetch_assoc();
        $stmt->close();
        
        if ($existing) {
            // Update quantity
            $new_qty = $existing['quantity'] + 1;
            $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->bind_param('ii', $new_qty, $existing['id']);
            $stmt->execute();
            $stmt->close();
        } else {
            // Insert new
            $stmt = $conn->prepare("INSERT INTO cart (user_id, item_id, quantity) VALUES (?, ?, 1)");
            $stmt->bind_param('ss', $user_id, $item_id);
            $stmt->execute();
            $stmt->close();
        }
        
        $_SESSION['success'] = "Item added to cart.";
        header('Location: ?action=items');
        exit;
    }
} elseif ($action === 'cart_remove') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf($_POST['csrf_token']);
        $cart_id = $_POST['id'];
        
        $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->bind_param('is', $cart_id, $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();
        
        $_SESSION['success'] = "Item removed from cart.";
        header('Location: ?action=cart');
        exit;
    }
} elseif ($action === 'cart_clear') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf($_POST['csrf_token']);
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->bind_param('s', $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();
        
        $_SESSION['success'] = "Cart cleared.";
        header('Location: ?action=cart');
        exit;
    }
}
