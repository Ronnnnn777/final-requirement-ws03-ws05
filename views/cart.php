<?php
// views/cart.php

// Get cart items with item details
$user_id = $_SESSION['user_id'];
$sql = "SELECT c.id as cart_id, c.quantity as cart_qty, i.* 
        FROM cart c 
        JOIN items i ON c.item_id = i.id 
        WHERE c.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $user_id);
$stmt->execute();
$cartItems = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$totalItems = 0;
foreach ($cartItems as $item) {
    $totalItems += $item['cart_qty'];
}

ob_start();
?>
<div class="header-action">
    <h1>Your Cart</h1>
    <a href="?action=items" class="btn btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Continue Shopping
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price/Description</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($cartItems)): ?>
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            <p>Your cart is empty.</p>
                            <a href="?action=items" class="btn btn-primary mt-4">Browse Items</a>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($cartItems as $item): ?>
                <tr>
                    <td>
                        <div style="font-weight:600; color:var(--text-primary)"><?= escape($item['name']) ?></div>
                    </td>
                    <td>
                        <div style="font-size:0.85rem"><?= escape($item['description']) ?></div>
                    </td>
                    <td style="font-variant-numeric:tabular-nums">
                        <?= (int)$item['cart_qty'] ?>
                    </td>
                    <td>
                        <form action="?action=cart_remove" method="POST" style="display:inline">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf() ?>">
                            <input type="hidden" name="id" value="<?= $item['cart_id'] ?>">
                            <button class="btn btn-sm btn-danger">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($cartItems)): ?>
    <div class="card-body" style="border-top: 1px solid var(--card-border); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <span style="color:var(--text-tertiary)">Total Items:</span>
            <span style="font-weight:600; margin-left:8px"><?= $totalItems ?></span>
        </div>
        <div class="action-buttons">
            <form action="?action=cart_clear" method="POST" style="display:inline">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf() ?>">
                <button class="btn btn-secondary" onclick="return confirm('Clear your entire cart?')">Clear Cart</button>
            </form>
            <button class="btn btn-primary" onclick="alert('Checkout functionality coming soon!')">Checkout</button>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/layout.php'; ?>
