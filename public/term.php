<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../templates/helpers.php';
require_once __DIR__ . '/../classes/Post.php';
require_once __DIR__ . '/../classes/DB.php';

$term_id = (int)($_GET['id'] ?? 0);
$db = DB::get();
$name = 'Category/Tag';
$stmt = $db->prepare("SELECT name FROM terms WHERE id=?");
$stmt->bind_param('i',$term_id); $stmt->execute();
if ($row = $stmt->get_result()->fetch_assoc()) $name = $row['name'];

$page = max(1,(int)($_GET['page'] ?? 1));
$perPage = 10;
$total = Post::count(null, $term_id);
$posts = Post::all(page:$page, perPage:$perPage, q:null, term_id:$term_id);
$pages = max(1, ceil($total / $perPage));
include __DIR__ . '/../templates/header.php';
?>
<section class="card">
  <h1>Posts in <?= e($name) ?></h1>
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
  <div style="margin-top:12px;">
    <?php if ($page > 1): ?><a class="button secondary" href="?id=<?= $term_id ?>&page=<?= $page-1 ?>">← Newer</a><?php endif; ?>
    <?php if ($page < $pages): ?><a class="button secondary" href="?id=<?= $term_id ?>&page=<?= $page+1 ?>">Older →</a><?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/../templates/footer.php'; ?>
