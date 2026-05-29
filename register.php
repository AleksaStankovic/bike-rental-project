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
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($fullName) || empty($email) || empty($password)) {
        $message = "All fields are required.";
    } elseif ($user->emailExists($email)) {
        $message = "Email already exists.";
    } else {
        $user->register($fullName, $email, $password);
        header("Location: login.php");
        exit;
    }
}

include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="card shadow auth-card">
        <div class="card-body">
            <h2 class="text-center mb-4">Register</h2>

            <?php if ($message): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Enter your full name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Create password">
                </div>

                <button type="submit" class="btn btn-success w-100">Register</button>
            </form>

            <p class="text-center mt-3 mb-0">
                Already have an account?
                <a href="login.php">Login</a>
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>