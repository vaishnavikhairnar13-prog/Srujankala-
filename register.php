<?php
include __DIR__ . '/config/database.php';
include __DIR__ . '/config/csrf.php';

$pageTitle = "Register | Handcrafts Shop";
include __DIR__ . '/partials/header.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) die("Invalid CSRF token");

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $exists = $stmt->get_result()->num_rows;
    $stmt->close();

    if ($exists) {
        $msg = "Email already exists";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'user')");
        $stmt->bind_param("sss", $name, $email, $hash);
        $stmt->execute();
        $stmt->close();

        header("Location: login.php");
        exit;
    }
}
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
      <div class="card glass-card">
        <div class="card-body p-4 p-md-5">
          <div class="text-center mb-4">
            <h3 class="mb-1">Create Account</h3>
            <p class="text-muted mb-0">Join Handcrafts Shop today</p>
          </div>

          <?php if ($msg): ?>
            <div class="alert alert-warning"><?= htmlspecialchars($msg) ?></div>
          <?php endif; ?>

          <form method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input class="form-control" name="name" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input class="form-control" type="email" name="email" required>
            </div>

            <div class="mb-4">
              <label class="form-label">Password</label>
              <input class="form-control" type="password" name="password" required>
            </div>

            <button class="btn btn-success w-100">Register</button>
          </form>

          <p class="text-center mt-3 mb-0">
            Already have an account? <a href="login.php">Login</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>