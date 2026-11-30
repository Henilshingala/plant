<?php
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "User not found";
    }
}

// Include header after any potential redirects
require_once 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5 reveal reveal--scale">
        <!-- decorative shapes -->
        <span class="shape shape--blob shape--1" style="opacity:.12;" aria-hidden="true"></span>
        <div class="card form-card">
            <div class="card-header bg-success text-white text-center" style="border-radius:var(--ps-radius) var(--ps-radius) 0 0;">
                <span class="eyebrow pill"><i class="fas fa-leaf"></i> Welcome back</span>
                <h3 class="mt-2 mb-0 text-white">Login</h3>
            </div>
            <div class="card-body p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger rounded-3"><i class="fas fa-circle-exclamation me-1"></i><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form id="loginForm" method="POST" action="" onsubmit="return validateForm('loginForm')" novalidate>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control rounded-pill" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control rounded-pill" id="password" name="password" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg rounded-pill"><i class="fas fa-right-to-bracket me-1"></i> Login</button>
                    </div>
                </form>
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="register.php">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
