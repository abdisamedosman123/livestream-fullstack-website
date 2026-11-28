<?php
require_once __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
verify_csrf();
if (!$user) { header('Location: login.php'); exit; }

$channelId = filter_input(INPUT_POST, 'channel_id', FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';
if (!$channelId || !in_array($action, ['follow','unfollow'], true)) {
    $_SESSION['flash'] = ['type'=>'error','message'=>'Invalid follow request.'];
    header('Location: index.php#channels'); exit;
}
$stmt = $pdo->prepare('SELECT id FROM channels WHERE id = ?');
$stmt->execute([$channelId]);
if (!$stmt->fetch()) {
    $_SESSION['flash'] = ['type'=>'error','message'=>'Channel not found.'];
    header('Location: index.php#channels'); exit;
}
if ($action === 'follow') {
    $stmt = $pdo->prepare('INSERT IGNORE INTO follows (user_id, channel_id) VALUES (?, ?)');
    $stmt->execute([(int)$user['id'], $channelId]);
    $_SESSION['flash'] = ['type'=>'success','message'=>'You are now following this channel.'];
} else {
    $stmt = $pdo->prepare('DELETE FROM follows WHERE user_id = ? AND channel_id = ?');
    $stmt->execute([(int)$user['id'], $channelId]);
    $_SESSION['flash'] = ['type'=>'success','message'=>'You unfollowed this channel.'];
}
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php#channels'));
exit;
