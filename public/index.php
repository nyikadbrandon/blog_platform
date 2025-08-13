<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../templates/helpers.php';
require_once __DIR__ . '/../classes/Post.php';

$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$total = Post::count($q ?: null);
$posts = Post::all($page, $perPage, $q ?: null);
$pages = max(1, ceil($total / $perPage));

include __DIR__ . '/../templates/header.php';
?>
<section class="card">
  <h1>Latest Posts <?= $q ? '— results for “'.e($q).'”' : '' ?></h1>
  <div class="grid">
    <?php foreach ($posts as $post): ?>
      <article class="card post-card">
        <img class="thumb" src="<?= e($post['featured_image'] ?: (BASE_URL.'assets/logo.jpg')) ?>" alt="thumb">
        <div>
          <h2><a href="<?= e(BASE_URL) ?>post_view.php?slug=<?= e($post['slug']) ?>"><?= e($post['title']) ?></a></h2>
          <div class="post-meta">By <?= e($post['username']) ?> · <?= e(date('M j, Y', strtotime($post['created_at']))) ?></div>
          <p><?= e(mb_strimwidth(strip_tags($post['content_html']), 0, 200, '…')) ?></p>
          <a class="button secondary" href="<?= e(BASE_URL) ?>post_view.php?slug=<?= e($post['slug']) ?>">Read</a>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if (empty($posts)): ?>
      <p>No posts yet.</p>
    <?php endif; ?>
  </div>
  <div style="margin-top:12px;">
    <?php if ($page > 1): ?><a class="button secondary" href="?q=<?= urlencode($q) ?>&page=<?= $page-1 ?>">← Newer</a><?php endif; ?>
    <?php if ($page < $pages): ?><a class="button secondary" href="?q=<?= urlencode($q) ?>&page=<?= $page+1 ?>">Older →</a><?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/../templates/footer.php'; ?>
