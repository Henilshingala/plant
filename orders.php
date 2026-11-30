<?php
session_start();
require_once 'config.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Admin check (admin flag in session)
if (!function_exists('isAdmin')) {
    function isAdmin() {
        return isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
    }
}

// Map order status to Bootstrap color
if (!function_exists('getStatusColor')) {
    function getStatusColor($status) {
        switch ($status) {
            case 'pending': return 'warning';
            case 'processing': return 'info';
            case 'shipped': return 'primary';
            case 'delivered': return 'success';
            case 'cancelled': return 'danger';
            default: return 'secondary';
        }
    }
}

// Get all orders
$query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
$result = $conn->query($query);

// Include header after all potential redirects
require_once 'includes/header.php';
?>

<section class="page-header animate-in">
    <span class="eyebrow pill"><i class="fas fa-box"></i> Orders</span>
    <h1 class="mt-3">My Orders</h1>
    <p><?php echo $result ? (int)$result->num_rows : 0; ?> order<?php echo ($result && $result->num_rows == 1) ? '' : 's'; ?></p>
</section>

<div class="container">
    <?php if ($result && $result->num_rows > 0): ?>
        <?php $n = 0; while($order = $result->fetch_assoc()): $n++; ?>
            <div class="card form-card mb-4 reveal reveal--delay-<?php echo min(3, $n); ?>">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="mb-0">Order #<?php echo (int)$order['id']; ?></h5>
                        <small class="text-muted">Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?></small>
                    </div>
                    <span class="badge rounded-pill bg-<?php echo getStatusColor($order['status']); ?> px-3 py-2"><?php echo ucfirst(htmlspecialchars($order['status'])); ?></span>
                </div>
                <div class="card-body">
                    <?php
                    // Get order items
                    $items_query = "SELECT oi.*, p.name, p.image
                                   FROM order_items oi
                                   JOIN products p ON oi.product_id = p.id
                                   WHERE oi.order_id = {$order['id']}";
                    $items_result = $conn->query($items_query);
                    ?>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($item = $items_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo htmlspecialchars(product_image($item['name'], null, $item['image'] ?? ''), ENT_QUOTES); ?>" decoding="async"
                                                     alt="<?php echo htmlspecialchars($item['name'], ENT_QUOTES); ?>"
                                                     class="img-fluid me-3"
                                                     style="max-width:80px;height:auto;border-radius:10px;">
                                                <?php echo htmlspecialchars($item['name']); ?>
                                            </div>
                                        </td>
                                        <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                        <td><?php echo (int)$item['quantity']; ?></td>
                                        <td class="price">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td class="price"><strong>₹<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="text-end">
                        <a href="order_confirmation.php?id=<?php echo (int)$order['id']; ?>" class="btn btn-success btn-sm rounded-pill">View Details</a>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="text-muted">Order #<?php echo (int)$order['id']; ?></span>
                    <span class="badge rounded-pill bg-<?php echo getStatusColor($order['status']); ?> px-3 py-2"><?php echo ucfirst(htmlspecialchars($order['status'])); ?></span>
                </div>
                <?php if (isAdmin()): ?>
                    <div class="card-footer">
                        <form action="update_order_status.php" method="POST" class="mt-2">
                            <input type="hidden" name="order_id" value="<?php echo (int)$order['id']; ?>">
                            <div class="input-group">
                                <select name="status" class="form-select rounded-start-pill">
                                    <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" class="btn btn-primary rounded-end-pill">Update Status</button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info rounded-3">
            You haven't placed any orders yet. <a href="products.php">Start shopping</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
