<?php
require_once __DIR__ . '/config.php';
if (!is_logged_in()) redirect('/login.php');

$user_id = current_user_id();

// Mark as read if requested
if (isset($_GET['read']) && ctype_digit($_GET['read'])) {
    $mid = (int)$_GET['read'];
    $stmt = db()->prepare('UPDATE messages SET is_read = 1 WHERE id = ? AND to_user_id = ?');
    $stmt->execute([$mid, $user_id]);
    redirect('/messages.php');
}

// Inbox
$stmt = db()->prepare('SELECT m.*, u.name AS from_name, l.title AS listing_title
                       FROM messages m
                       JOIN users u ON u.id = m.from_user_id
                       LEFT JOIN listings l ON l.id = m.listing_id
                       WHERE m.to_user_id = ?
                       ORDER BY m.created_at DESC');
$stmt->execute([$user_id]);
$inbox = $stmt->fetchAll();

// Outbox
$stmt = db()->prepare('SELECT m.*, u.name AS to_name, l.title AS listing_title
                       FROM messages m
                       JOIN users u ON u.id = m.to_user_id
                       LEFT JOIN listings l ON l.id = m.listing_id
                       WHERE m.from_user_id = ?
                       ORDER BY m.created_at DESC');
$stmt->execute([$user_id]);
$outbox = $stmt->fetchAll();

include __DIR__ . '/header.php';
?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <h1 class="text-primary mb-4">
        <i class="bi bi-envelope-fill"></i> Your Messages
      </h1>

      <!-- Nav tabs -->
      <ul class="nav nav-tabs" id="messageTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="inbox-tab" data-bs-toggle="tab" data-bs-target="#inbox" type="button" role="tab">
            <i class="bi bi-inbox-fill"></i> Inbox
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="sent-tab" data-bs-toggle="tab" data-bs-target="#sent" type="button" role="tab">
            <i class="bi bi-send-fill"></i> Sent
          </button>
        </li>
      </ul>

      <!-- Tab panes -->
      <div class="tab-content mt-3">

        <!-- Inbox Tab -->
        <div class="tab-pane fade show active" id="inbox" role="tabpanel">
          <?php if (!$inbox): ?>
            <div class="alert alert-secondary text-center">No messages yet.</div>
          <?php else: ?>
            <div class="list-group">
              <?php foreach ($inbox as $m): ?>
                <div class="list-group-item list-group-item-action <?= !$m['is_read'] ? 'list-group-item-warning' : '' ?>">
                  <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">
                      <strong>From:</strong> <?= h($m['from_name']) ?>
                      <?php if ($m['listing_title']): ?>
                        <span class="badge bg-info text-dark"><?= h($m['listing_title']) ?></span>
                      <?php endif; ?>
                      <?php if (!$m['is_read']): ?>
                        <span class="badge bg-danger">New</span>
                      <?php endif; ?>
                    </h5>
                    <small class="text-muted"><?= h(date('M j, Y H:i', strtotime($m['created_at']))) ?></small>
                  </div>
                  <p class="mb-1"><?= nl2br(h($m['body'])) ?></p>
                  <?php if (!$m['is_read']): ?>
                    <a href="messages.php?read=<?= (int)$m['id'] ?>" class="btn btn-sm btn-outline-success mt-2">
                      <i class="bi bi-check-circle"></i> Mark as read
                    </a>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Sent Tab -->
        <div class="tab-pane fade" id="sent" role="tabpanel">
          <?php if (!$outbox): ?>
            <div class="alert alert-secondary text-center">No sent messages.</div>
          <?php else: ?>
            <div class="list-group">
              <?php foreach ($outbox as $m): ?>
                <div class="list-group-item list-group-item-action">
                  <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">
                      <strong>To:</strong> <?= h($m['to_name']) ?>
                      <?php if ($m['listing_title']): ?>
                        <span class="badge bg-info text-dark"><?= h($m['listing_title']) ?></span>
                      <?php endif; ?>
                    </h5>
                    <small class="text-muted"><?= h(date('M j, Y H:i', strtotime($m['created_at']))) ?></small>
                  </div>
                  <p class="mb-1"><?= nl2br(h($m['body'])) ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
