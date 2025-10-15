<?php
require_once __DIR__ . '/config.php';

if (!is_logged_in()) {
    redirect('/roommate-finder/login.php');
}

$listing_id = (int)($_POST['listing_id'] ?? 0);

$stmt = db()->prepare("SELECT id FROM listings WHERE id = ? AND user_id = ?");
$stmt->execute([$listing_id, current_user_id()]);
if (!$stmt->fetch()) {
    die("Unauthorized action.");
}

$stmt = db()->prepare("DELETE FROM listings WHERE id = ?");
$stmt->execute([$listing_id]);

redirect('/index.php');
