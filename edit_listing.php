<?php
require_once __DIR__ . '/config.php';

if (!is_logged_in()) {
    redirect('/roommate-finder/login.php');
}

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM listings WHERE id = ? AND user_id = ?");
$stmt->execute([$id, current_user_id()]);
$listing = $stmt->fetch();

if (!$listing) {
    die("Listing not found or unauthorized access.");
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $rent = (int)$_POST['rent'];
    $occupants = (int)$_POST['occupants'];
    $preferences = trim($_POST['preferences']);

    if ($title === '' || $description === '') {
        $errors[] = "Title and Description are required.";
    }

    if (!$errors) {
        $stmt = db()->prepare("UPDATE listings SET title=?, description=?, rent=?, occupants=?, preferences=? WHERE id=? AND user_id=?");
        $stmt->execute([$title, $description, $rent, $occupants, $preferences, $id, current_user_id()]);
        redirect("/post_view.php?id=" . $id);
    }
}

include __DIR__ . '/header.php';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-pencil-square"></i> Edit Listing
        </h2>
        <a href="/roommate-finder/post_view.php?id=<?= $id ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Listing
        </a>
    </div>

    <div class="card shadow-lg border-0">
        <div class="card-body p-4">
            <?php foreach ($errors as $e): ?>
                <div class="alert alert-danger"><?= h($e) ?></div>
            <?php endforeach; ?>

            <form method="post" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control" value="<?= h($listing['title']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" class="form-control" rows="5" required><?= h($listing['description']) ?></textarea>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Rent (₹)</label>
                        <input type="number" name="rent" class="form-control" value="<?= h($listing['rent']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Occupants</label>
                        <input type="number" name="occupants" class="form-control" value="<?= h($listing['occupants']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Preferences</label>
                        <input type="text" name="preferences" class="form-control" value="<?= h($listing['preferences']) ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="/roommate-finder/post_view.php?id=<?= $id ?>" class="btn btn-secondary me-2">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save-fill"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
