<?php
require_once __DIR__ . '/config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $gender = $_POST['gender'] ?? null;
    $age = (int)($_POST['age'] ?? 0);
    $city = trim($_POST['city'] ?? '');
    $budget_min = (int)($_POST['budget_min'] ?? 0);
    $budget_max = (int)($_POST['budget_max'] ?? 0);
    $bio = trim($_POST['bio'] ?? '');

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($budget_min && $budget_max && $budget_min > $budget_max) $errors[] = 'Min budget cannot exceed max.';

    if (!$errors) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare('INSERT INTO users (name, email, password_hash, gender, age, city, budget_min, budget_max, bio) VALUES (?,?,?,?,?,?,?,?,?)');
            $stmt->execute([$name, $email, $hash, $gender ?: null, $age ?: null, $city ?: null, $budget_min ?: null, $budget_max ?: null, $bio ?: null]);
            $_SESSION['user_id'] = db()->lastInsertId();

            $_SESSION['registered'] = true;

            header('Location: login.php'); 
            exit;
        }
    }
}

include __DIR__ . '/header.php';
?>

<?php if (!empty($_SESSION['registered'])): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Registered!',
        text: 'You have successfully registered.',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = 'index.php'; 
    });
</script>
<?php unset($_SESSION['registered']); endif; ?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card shadow-lg border-0">
        <div class="card-body p-4">
          <h1 class="text-center mb-4 text-primary fw-bold">
            <i class="bi bi-person-plus-fill"></i> Create Account
          </h1>

          <?php if ($errors): ?>
            <div class="alert alert-danger">
              <?php foreach ($errors as $e): ?>
                <div><?= h($e) ?></div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <form method="post" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= h($_POST['name'] ?? '') ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= h($_POST['email'] ?? '') ?>" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                  <option value="">Prefer not to say</option>
                  <option <?= (($_POST['gender'] ?? '')==='Male')?'selected':'' ?>>Male</option>
                  <option <?= (($_POST['gender'] ?? '')==='Female')?'selected':'' ?>>Female</option>
                  <option <?= (($_POST['gender'] ?? '')==='Other')?'selected':'' ?>>Other</option>
                </select>
              </div>

              <div class="col-md-4">
                <label class="form-label">Age</label>
                <input type="number" name="age" min="16" max="100" class="form-control" value="<?= h($_POST['age'] ?? '') ?>">
              </div>
              <div class="col-md-8">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="<?= h($_POST['city'] ?? '') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label">Budget Min (₹)</label>
                <input type="number" name="budget_min" min="0" class="form-control" value="<?= h($_POST['budget_min'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Budget Max (₹)</label>
                <input type="number" name="budget_max" min="0" class="form-control" value="<?= h($_POST['budget_max'] ?? '') ?>">
              </div>

              <div class="col-12">
                <label class="form-label">About you</label>
                <textarea name="bio" rows="4" class="form-control"><?= h($_POST['bio'] ?? '') ?></textarea>
              </div>
            </div>

            <div class="d-grid mt-4">
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle-fill"></i> Register
              </button>
            </div>
          </form>

          <div class="text-center mt-3">
            <small>Already have an account? 
              <a href="login.php" class="text-primary fw-bold">Login here</a>
            </small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
