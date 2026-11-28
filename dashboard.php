<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$stmt = $pdo->prepare("SELECT c.*, f.created_at AS followed_at FROM follows f JOIN channels c ON c.id = f.channel_id WHERE f.user_id = ? ORDER BY f.created_at DESC");
$stmt->execute([(int)$user['id']]);
$channels = $stmt->fetchAll();
$pageTitle = 'My following';
require __DIR__ . '/includes/header.php';
?>
<section class="dashboard-heading"><p class="eyebrow">YOUR SPACE</p><h1>Welcome back, <span><?= e($user['username']) ?>.</span></h1><p class="muted">Your followed channels, gathered in one place.</p></section>
<section class="section">
  <div class="section-heading"><div><h2>Following</h2><p class="muted">Channels you follow appear here.</p></div><span class="count"><?= count($channels) ?> FOLLOWED</span></div>
  <?php if (!$channels): ?>
    <div class="empty-state"><div class="empty-icon">♡</div><h3>Your feed is waiting</h3><p class="muted">You haven't followed any channels yet.</p><a class="btn btn-primary" href="index.php#channels">Discover channels</a></div>
  <?php else: ?>
    <div class="channel-grid">
      <?php foreach ($channels as $channel): ?>
        <article class="channel-card">
          <div class="channel-art <?= e(art_class($channel['category'])) ?>"><span class="category-pill"><?= e(strtoupper($channel['category'])) ?></span><span class="channel-emoji"><?= e(category_emoji($channel['category'])) ?></span></div>
          <div class="channel-info"><div class="channel-avatar"><?= e(category_emoji($channel['category'])) ?></div><div class="channel-text"><h3><?= e($channel['name']) ?></h3><p><?= e($channel['category']) ?></p></div></div>
          <p class="channel-description"><?= e($channel['description'] ?? '') ?></p>
          <form method="post" action="follow.php"><?= csrf_field() ?><input type="hidden" name="channel_id" value="<?= (int)$channel['id'] ?>"><input type="hidden" name="action" value="unfollow"><button class="btn btn-following btn-block" type="submit">✓ Following · Unfollow</button></form>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>