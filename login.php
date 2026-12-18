<?php
session_start();
include __DIR__ . '/config/database.php';
include __DIR__ . '/config/csrf.php';

$pageTitle = "Login | Handcrafts Shop";
include __DIR__ . '/partials/header.php';

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) die("Invalid CSRF token");

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id,name,password,role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($u && password_verify($password, $u['password'])) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['name'] = $u['name'];
        $_SESSION['role'] = $u['role'];

        header("Location: " . ($u['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'));
        exit;
    } else {
        $msg = "Invalid credentials";
    }
}
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
      <div class="card glass-card">
        <div class="card-body p-4 p-md-5">
          <div class="text-center mb-4">
            <h3 class="mb-1">Welcome Back</h3>
            <p class="text-muted mb-0">Login to continue shopping handcrafted products</p>
          </div>

          <?php if ($msg): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
          <?php endif; ?>

          <form method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input class="form-control" type="email" name="email" required>
            </div>

            <div class="mb-4">
              <label class="form-label">Password</label>
              <input class="form-control" type="password" name="password" required>
            </div>

            <button class="btn btn-primary w-100">Login</button>
          </form>

          <p class="text-center mt-3 mb-0">
            New user? <a href="register.php">Create account</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>