<?php
require_once __DIR__ . '/config.php';
if (!is_logged_in()) redirect('/roommate-finder/login.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $rent = (int)($_POST['rent'] ?? 0);
    $occupants = (int)($_POST['occupants'] ?? 1);
    $preferences = trim($_POST['preferences'] ?? '');

    if ($title === '' || $description === '' || $city === '' || !$rent) {
        $errors[] = 'Title, description, city, and rent are required.';
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO listings (user_id, title, description, city, rent, occupants, preferences) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([
            current_user_id(),
            $title,
            $description,
            $city,
            $rent,
            $occupants ?: 1,
            $preferences ?: null
        ]);
        redirect('/index.php');
    }
}

include __DIR__ . '/header.php';
?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0"><i class="bi bi-house-add-fill"></i> Post a Listing</h4>
        </div>
        <div class="card-body">

          <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= h($e) ?></div>
          <?php endforeach; ?>

          <form method="post" class="needs-validation" novalidate>

            <div class="mb-3">
              <label for="title" class="form-label">Title</label>
              <input type="text" class="form-control" id="title" name="title"
                     value="<?= h($_POST['title'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control" id="description" name="description" rows="5" required><?= h($_POST['description'] ?? '') ?></textarea>
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control" id="city" name="city"
                       value="<?= h($_POST['city'] ?? '') ?>" required>
              </div>
              <div class="col-md-6">
                <label for="rent" class="form-label">Rent (₹)</label>
                <input type="number" class="form-control" id="rent" name="rent"
                       min="0" value="<?= h($_POST['rent'] ?? '') ?>" required>
              </div>
            </div>

            <div class="row g-3 mt-1">
              <div class="col-md-6">
                <label for="occupants" class="form-label">Occupants</label>
                <input type="number" class="form-control" id="occupants" name="occupants"
                       min="1" value="<?= h($_POST['occupants'] ?? 1) ?>">
              </div>
              <div class="col-md-6">
                <label for="preferences" class="form-label">Preferences (optional)</label>
                <input type="text" class="form-control" id="preferences" name="preferences"
                       placeholder="e.g., Non-smoker, vegetarian" value="<?= h($_POST['preferences'] ?? '') ?>">
              </div>
            </div>

            <div class="mt-4 text-end">
              <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle-fill"></i> Create Listing
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
