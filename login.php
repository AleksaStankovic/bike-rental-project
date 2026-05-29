<?php

require_once 'config/database.php';
require_once 'classes/User.php';
require_once 'classes/Session.php';

Session::start();

$db = new Database();
$conn = $db->connect();

$user = new User($conn);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $loggedUser = $user->login($email, $password);

    if ($loggedUser) {
        Session::setUser($loggedUser);
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Invalid email or password.";
    }
}

include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="card shadow auth-card">
        <div class="card-body">
            <h2 class="text-center mb-4">Login</h2>

            <?php if ($message): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password">
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <p class="text-center mt-3 mb-0">
                Don't have an account?
                <a href="register.php">Register</a>
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>