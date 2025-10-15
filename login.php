
<?php
require_once __DIR__ . '/config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password_hash'])) {
        $errors[] = 'Invalid email or password.';
    } else {
        $_SESSION['user_id'] = $user['id'];
        redirect('/index.php'); 
    }
}

include __DIR__ . '/header.php';
?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-lg border-0">
        <div class="card-body p-4">
          <h1 class="text-center mb-4 text-success fw-bold">
            <i class="bi bi-person-circle"></i> Login
          </h1>

          <?php if ($errors): ?>
            <div class="alert alert-danger">
              <?php foreach ($errors as $e): ?>
                <div><?= h($e) ?></div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <form method="post" novalidate>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" 
                     name="email" 
                     class="form-control" 
                     value="<?= h($_POST['email'] ?? '') ?>" 
                     placeholder="Enter your email" 
                     required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" 
                     name="password" 
                     class="form-control" 
                     placeholder="Enter your password" 
                     required>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-success">
                <i class="bi bi-box-arrow-in-right"></i> Login
              </button>
            </div>
          </form>

          <div class="text-center mt-3">
            <small>Don't have an account? 
              <a href="register.php" class="text-success fw-bold">Register here</a>
            </small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
