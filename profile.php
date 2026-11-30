<?php
session_start();
require_once 'config.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user information
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = $conn->query($user_query);
$user = $user_result->fetch_assoc();

// Get order statistics
$stats_query = "SELECT
                COUNT(*) as total_orders,
                SUM(total_amount) as total_spent,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
                SUM(CASE WHEN status = 'shipped' THEN 1 ELSE 0 END) as shipped_orders,
                SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered_orders
                FROM orders
                WHERE user_id = $user_id";
$stats_result = $conn->query($stats_query);
$stats = $stats_result->fetch_assoc();

// Get recent orders
$recent_orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5";
$recent_orders_result = $conn->query($recent_orders_query);

// Include header after all potential redirects
require_once 'includes/header.php';
?>

<section class="page-header animate-in">
    <span class="eyebrow pill"><i class="fas fa-user"></i> Account</span>
    <h1 class="mt-3">My Profile</h1>
    <p><?php echo htmlspecialchars($user['email']); ?></p>
</section>

<div class="container">
    <div class="row g-4">
        <!-- Profile Information -->
        <div class="col-md-4">
            <div class="card form-card mb-4 reveal reveal--left">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="category-icon" style="width:80px;height:80px;font-size:1.8rem;margin:0 auto;"><i class="fas fa-user-circle"></i></span>
                    </div>
                    <h4 class="card-title"><?php echo htmlspecialchars($user['full_name']); ?></h4>
                    <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
                    <button class="btn btn-outline-success rounded-pill" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="fas fa-pen me-1"></i> Edit Profile
                    </button>
                </div>
            </div>

            <!-- Delivery Address -->
            <div class="card form-card reveal reveal--left reveal--delay-1">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-location-dot me-1"></i> Delivery Address</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Street:</strong> <?php echo htmlspecialchars($user['address'] ?? 'Not set'); ?></p>
                    <p class="mb-1"><strong>City:</strong> <?php echo htmlspecialchars($user['city'] ?? 'Not set'); ?></p>
                    <p class="mb-1"><strong>State:</strong> <?php echo htmlspecialchars($user['state'] ?? 'Not set'); ?></p>
                    <p class="mb-1"><strong>ZIP:</strong> <?php echo htmlspecialchars($user['zip_code'] ?? 'Not set'); ?></p>
                    <button class="btn btn-outline-success btn-sm rounded-pill mt-2" data-bs-toggle="modal" data-bs-target="#editAddressModal">
                        <i class="fas fa-pen me-1"></i> Edit Address
                    </button>
                </div>
            </div>
        </div>

        <!-- Order Statistics -->
        <div class="col-md-8">
            <div class="card form-card mb-4 reveal reveal--right">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-simple me-1"></i> Order Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 text-center">
                            <div class="stat-card glass p-3 h-100" style="border-radius:var(--ps-radius-sm);">
                                <h3 class="price mb-1"><?php echo (int)($stats['total_orders'] ?? 0); ?></h3>
                                <p class="text-muted mb-0 small">Total Orders</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="stat-card glass p-3 h-100" style="border-radius:var(--ps-radius-sm);">
                                <h3 class="price mb-1">₹<?php echo number_format((float)($stats['total_spent'] ?? 0), 2); ?></h3>
                                <p class="text-muted mb-0 small">Total Spent</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="stat-card glass p-3 h-100" style="border-radius:var(--ps-radius-sm);">
                                <h3 class="price mb-1"><?php echo (int)($stats['pending_orders'] ?? 0); ?></h3>
                                <p class="text-muted mb-0 small">Pending</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="stat-card glass p-3 h-100" style="border-radius:var(--ps-radius-sm);">
                                <h3 class="price mb-1"><?php echo (int)($stats['delivered_orders'] ?? 0); ?></h3>
                                <p class="text-muted mb-0 small">Delivered</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="card form-card reveal reveal--right reveal--delay-1">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-clock-rotate-left me-1"></i> Recent Orders</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($order = $recent_orders_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo (int)$order['id']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        <td class="price">₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td>
                                            <span class="badge rounded-pill bg-<?php
                                                echo $order['status'] == 'pending' ? 'warning' :
                                                    ($order['status'] == 'processing' ? 'info' :
                                                    ($order['status'] == 'shipped' ? 'primary' :
                                                    ($order['status'] == 'delivered' ? 'success' : 'secondary')));
                                            ?> px-3 py-2">
                                                <?php echo ucfirst(htmlspecialchars($order['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="order_confirmation.php?id=<?php echo (int)$order['id']; ?>" class="btn btn-success btn-sm rounded-pill">View</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="update_profile.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control rounded-pill" name="name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control rounded-pill" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Address Modal -->
<div class="modal fade" id="editAddressModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title">Edit Delivery Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="update_address.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Street Address</label>
                        <input type="text" class="form-control rounded-pill" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <input type="text" class="form-control rounded-pill" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">State</label>
                        <input type="text" class="form-control rounded-pill" name="state" value="<?php echo htmlspecialchars($user['state'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ZIP Code</label>
                        <input type="text" class="form-control rounded-pill" name="zip_code" value="<?php echo htmlspecialchars($user['zip_code'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
