<?php
require_once 'config/db.php';
$basePath = "";
$pageTitle = "Login";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}

include 'includes/header.php';
?>

<div class="form-page">
    <h1>Welcome Back</h1>
    <p class="sub">Login to continue shopping.</p>

    <?php if ($error): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <form method="POST">
        <div class="field">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="field">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
    <div class="form-footnote">New here? <a href="register.php" style="text-decoration:underline;">Create an account</a></div>
    <div class="form-footnote" style="margin-top:6px;color:#a8a297;">Admin? Login here too — you'll be redirected automatically.</div>
</div>

<?php include 'includes/footer.php'; ?>
