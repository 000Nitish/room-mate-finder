<?php
require_once __DIR__ . '/config.php';

$city = trim($_GET['city'] ?? '');
$min_rent = (int)($_GET['min_rent'] ?? 0);
$max_rent = (int)($_GET['max_rent'] ?? 0);

$sql = 'SELECT l.*, u.name AS owner_name FROM listings l 
        JOIN users u ON u.id = l.user_id 
        WHERE 1=1';
$params = [];
if ($city !== '') { $sql .= ' AND l.city LIKE ?'; $params[] = '%' . $city . '%'; }
if ($min_rent) { $sql .= ' AND l.rent >= ?'; $params[] = $min_rent; }
if ($max_rent) { $sql .= ' AND l.rent <= ?'; $params[] = $max_rent; }
$sql .= ' ORDER BY l.created_at DESC';

$stmt = db()->prepare($sql);
$stmt->execute($params);
$listings = $stmt->fetchAll();

include __DIR__ . '/header.php';
?>

<div class="container my-4">
  <h1 class="mb-4 text-success fw-bold"><i class="bi bi-people-fill"></i> Find a Roommate</h1>

  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <form method="get" class="row g-3">
        <div class="col-md-4">
          <label class="form-label">City</label>
          <input type="text" class="form-control" name="city" value="<?= h($city) ?>" placeholder="e.g., Patna, Delhi, Bengaluru">
        </div>
        <div class="col-md-3">
          <label class="form-label">Min Rent (₹)</label>
          <input type="number" class="form-control" name="min_rent" min="0" value="<?= h($min_rent ?: '') ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">Max Rent (₹)</label>
          <input type="number" class="form-control" name="max_rent" min="0" value="<?= h($max_rent ?: '') ?>">
        </div>
        <div class="col-md-2 d-flex align-items-end">
          <button class="btn btn-success me-2" type="submit"><i class="bi bi-search"></i> Search</button>
          <a class="btn btn-outline-secondary" href="index.php"><i class="bi bi-arrow-clockwise"></i> Reset</a>
        </div>
      </form>
    </div>
  </div>

  <?php if (!$listings): ?>
    <div class="alert alert-warning"><i class="bi bi-exclamation-circle"></i> No listings found. Try broadening your filters.</div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($listings as $l): ?>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column">
              <small class="text-muted"><?= h(date('M j, Y', strtotime($l['created_at']))) ?></small>
              <h5 class="card-title mt-2"><?= h($l['title']) ?></h5>
              <p class="mb-1 text-secondary">
                by <strong><?= h($l['owner_name']) ?></strong> • 
                <span class="badge bg-info text-dark"><?= h($l['city']) ?></span>
              </p>
              <p class="card-text flex-grow-1"><?= nl2br(h(mb_strimwidth($l['description'], 0, 160, '…'))) ?></p>
              <div class="mb-3">
                <span class="badge bg-success">₹<?= h(number_format($l['rent'])) ?>/month</span>
                <span class="badge bg-primary">Occupants: <?= h($l['occupants']) ?></span>
              </div>
              <a href="post_view.php?id=<?= (int)$l['id'] ?>" class="btn btn-outline-success mt-auto"><i class="bi bi-eye"></i> View</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/footer.php'; ?>
