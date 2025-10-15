<?php
require_once __DIR__ . '/config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT l.*, u.name AS owner_name, u.id AS owner_id, u.city AS owner_city 
                       FROM listings l 
                       JOIN users u ON u.id = l.user_id 
                       WHERE l.id = ?');
$stmt->execute([$id]);
$l = $stmt->fetch();
if (!$l) { 
    http_response_code(404); 
    die('Listing not found'); 
}

$errors = [];
$success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in() && isset($_POST['body'])) {
    $body = trim($_POST['body'] ?? '');
    if ($body === '') $errors[] = 'Message cannot be empty.';
    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO messages (from_user_id, to_user_id, listing_id, body) VALUES (?,?,?,?)');
        $stmt->execute([current_user_id(), $l['owner_id'], $l['id'], $body]);
        $success = 'Message sent! Check your inbox.';
    }
}

include __DIR__ . '/header.php';
?>

<div class="container my-5">
    <a href="index.php" class="btn btn-outline-secondary mb-4">
        <i class="bi bi-arrow-left"></i> Back to Listings
    </a>

    <div class="card shadow mb-4">
        <div class="card-body">
            <small class="text-muted"><?= h(date('M j, Y', strtotime($l['created_at']))) ?></small>
            <h2 class="mt-2"><?= h($l['title']) ?></h2>
            <p class="text-muted mb-1">
                by <strong><?= h($l['owner_name']) ?></strong> • 
                <span class="badge bg-info text-dark"><?= h($l['city']) ?></span>
            </p>
            <p><?= nl2br(h($l['description'])) ?></p>
            <div class="mb-2">
                <span class="badge bg-primary">Rent: ₹<?= h(number_format($l['rent'])) ?></span>
                <span class="badge bg-secondary">Occupants: <?= h($l['occupants']) ?></span>
            </div>
            <?php if ($l['preferences']): ?>
                <div class="mt-2">
                    <span class="badge bg-warning text-dark">Preferences: <?= h($l['preferences']) ?></span>
                </div>
            <?php endif; ?>

            <?php if (is_logged_in() && current_user_id() === $l['owner_id']): ?>
                <div class="mt-3 d-flex gap-2">
                    <!-- Edit Button -->
                    <a href="edit_listing.php?id=<?= (int)$l['id'] ?>" class="btn btn-warning">
                        <i class="bi bi-pencil-square"></i> Edit Listing
                    </a>

                    <!-- Delete Button -->
                    <form action="delete_listing.php" method="post" 
                          onsubmit="return confirm('Are you sure you want to delete this listing? This action cannot be undone.');">
                        <input type="hidden" name="listing_id" value="<?= (int)$l['id'] ?>">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash-fill"></i> Delete Listing
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (is_logged_in()): ?>
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <i class="bi bi-envelope-fill"></i> Message the Owner
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= h($success) ?></div>
                <?php endif; ?>
                <?php foreach ($errors as $e): ?>
                    <div class="alert alert-danger"><?= h($e) ?></div>
                <?php endforeach; ?>

                <form method="post">
                    <div class="mb-3">
                        <label for="body" class="form-label">Your Message</label>
                        <textarea class="form-control" id="body" name="body" rows="4" placeholder="Hi! I'm interested. Here are my details..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send-fill"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Please <a href="login.php" class="alert-link">log in</a> to contact the owner.
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/footer.php'; ?>
