<?php
require_once __DIR__ . '/includes/bootstrap.php';

$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? 'All');

$sql = "SELECT c.*, (SELECT COUNT(*) FROM follows f WHERE f.channel_id = c.id) AS follower_count";
$params = [];
if ($user) {
    $sql .= ", EXISTS(SELECT 1 FROM follows mine WHERE mine.channel_id = c.id AND mine.user_id = ?) AS is_following";
    $params[] = $user['id'];
} else {
    $sql .= ", 0 AS is_following";
}
$sql .= " FROM channels c WHERE 1=1";
if ($category !== 'All' && in_array($category, ['Gaming','Sports','Music','Technology'], true)) {
    $sql .= " AND c.category = ?";
    $params[] = $category;
}
if ($q !== '') {
    $sql .= " AND (c.name LIKE ? OR c.category LIKE ? OR c.description LIKE ?)";
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like);
}
$sql .= " ORDER BY c.is_featured DESC, c.name ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$channels = $stmt->fetchAll();

$pageTitle = 'Discover live streams';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div>
    <p class="eyebrow">YOUR WORLD, LIVE</p>
    <h1>Discover your <span>next obsession.</span></h1>
    <p class="muted">Find creators, explore communities, and follow the channels you love.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="#channels">Explore channels</a>
      <?php if (!$user): ?><a class="btn btn-secondary" href="register.php">Create account</a><?php endif; ?>
    </div>
  </div>
  <div class="hero-panel"><span class="live-pill"><i></i> STREAMLY COMMUNITY</span><div class="hero-symbol">▶</div><strong>Live starts here.</strong><p class="muted small">Follow channels to build your own feed.</p></div>
</section>

<section id="channels" class="section">
  <div class="section-heading">
    <div><p class="eyebrow">EXPLORE</p><h2>Channels</h2><p class="muted">Choose a category or search for a creator.</p></div>
    <span class="count"><?= count($channels) ?> CHANNEL<?= count($channels) === 1 ? '' : 'S' ?></span>
  </div>
  <form class="search-row" method="get" action="index.php#channels">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search channels..." aria-label="Search channels">
    <select name="category" aria-label="Category">
      <?php foreach (['All','Gaming','Sports','Music','Technology'] as $cat): ?>
        <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-primary" type="submit">Search</button>
    <?php if ($q !== '' || $category !== 'All'): ?><a class="btn btn-secondary" href="index.php#channels">Clear</a><?php endif; ?>
  </form>

  <?php if (!$channels): ?>
    <div class="empty-state"><div class="empty-icon">⌕</div><h3>No channels found</h3><p class="muted">Try another search or category.</p></div>
  <?php else: ?>
    <div class="channel-grid">
      <?php foreach ($channels as $channel): ?>
        <article class="channel-card">
          <div class="channel-art <?= e(art_class($channel['category'])) ?>">
            <span class="category-pill"><?= e(strtoupper($channel['category'])) ?></span>
            <span class="channel-emoji"><?= e(category_emoji($channel['category'])) ?></span>
            <?php if ((int)$channel['is_featured'] === 1): ?><span class="featured-pill">FEATURED</span><?php endif; ?>
          </div>
          <div class="channel-info">
            <div class="channel-avatar"><?= e(category_emoji($channel['category'])) ?></div>
            <div class="channel-text"><h3><?= e($channel['name']) ?></h3><p><?= e($channel['category']) ?> · <?= (int)$channel['follower_count'] ?> followers</p></div>
          </div>
          <p class="channel-description"><?= e($channel['description'] ?? '') ?></p>
          <?php if ($user): ?>
            <form method="post" action="follow.php" class="follow-form">
              <?= csrf_field() ?>
              <input type="hidden" name="channel_id" value="<?= (int)$channel['id'] ?>">
              <input type="hidden" name="action" value="<?= (int)$channel['is_following'] ? 'unfollow' : 'follow' ?>">
              <button class="btn <?= (int)$channel['is_following'] ? 'btn-following' : 'btn-primary' ?> btn-block" type="submit">
                <?= (int)$channel['is_following'] ? '✓ Following · Unfollow' : '+ Follow channel' ?>
              </button>
            </form>
          <?php else: ?>
            <a class="btn btn-primary btn-block" href="login.php?next=<?= urlencode('index.php#channels') ?>">+ Follow channel</a>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<section class="callout">
  <div><p class="eyebrow">YOUR COMMUNITY</p><h2>Make Streamly yours.</h2><p class="muted">Create an account to follow channels and see them in your dashboard.</p></div>
  <a class="btn btn-primary" href="<?= $user ? 'dashboard.php' : 'register.php' ?>"><?= $user ? 'Open dashboard' : 'Get started' ?></a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>