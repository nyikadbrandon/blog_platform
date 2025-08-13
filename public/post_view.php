<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../templates/helpers.php';
require_once __DIR__ . '/../classes/Post.php';
require_once __DIR__ . '/../classes/Comment.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Taxonomy.php';

$slug = $_GET['slug'] ?? '';

// Handle new comment
if (is_post() && ($_POST['action'] ?? '') === 'comment') {
    verify_csrf();
    if (!Auth::check()) { set_flash('error','Sign in to comment'); redirect('login.php'); }
    $p = Post::findBySlug($slug);
    if ($p) { Comment::create(Auth::user()['id'], $p['id'], trim($_POST['body'] ?? '')); set_flash('success','Comment added.'); redirect('post_view.php?slug='.urlencode($slug)); }
}

$post = Post::findBySlug($slug);
if (!$post) { http_response_code(404); exit('Post not found.'); }
$cats = Taxonomy::forPost($post['id'],'category');
$tags = Taxonomy::forPost($post['id'],'tag');

include __DIR__ . '/../templates/header.php';
?>
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../templates/helpers.php';
require_once __DIR__ . '/../classes/Post.php';
require_once __DIR__ . '/../classes/Comment.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Taxonomy.php';

$slug = $_GET['slug'] ?? '';
$post = Post::findBySlug($slug);
if (!$post) { http_response_code(404); exit('Post not found.'); }
$cats = Taxonomy::forPost($post['id'],'category');
$tags = Taxonomy::forPost($post['id'],'tag');

include __DIR__ . '/../templates/header.php';
?>
<article class="card">
  <h1><?= e($post['title']) ?></h1>
  <div class="post-meta">By <?= e($post['username']) ?> · <?= e(date('M j, Y', strtotime($post['created_at']))) ?></div>
  <?php if ($post['featured_image']): ?><p><img src="<?= e($post['featured_image']) ?>" alt="featured" style="max-width:100%;border-radius:10px"></p><?php endif; ?>
  <div>
    <?php if ($post['content_format']==='blocks'): ?>
      <?= Post::renderBlocks($post['content_blocks']) ?>
    <?php else: ?>
      <?= sanitize_html($post['content_html']) ?>
    <?php endif; ?>
  </div>
  <div class="post-meta">
    <?php foreach ($cats as $c): ?><a class="chip" href="term.php?id=<?= (int)$c['id'] ?>">#<?= e($c['name']) ?></a> <?php endforeach; ?>
    <?php foreach ($tags as $t): ?><a class="chip" href="term.php?id=<?= (int)$t['id'] ?>">#<?= e($t['name']) ?></a> <?php endforeach; ?>
  </div>
  <?php if (Auth::check() && Auth::user()['id'] == $post['user_id']): ?>
    <div class="post-actions">
      <a class="button secondary" href="post_edit.php?id=<?= (int)$post['id'] ?>">Edit</a>
      <form method="post" action="post_delete.php" onsubmit="return confirm('Delete this post?');" style="display:inline">
        <?php csrf_field(); ?>
        <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
        <button class="button danger" type="submit">Delete</button>
      </form>
    </div>
  <?php endif; ?>
</article>

<?php
// Comments
require_once __DIR__ . '/../classes/Comment.php';
$comments = Comment::forPost($post['id']);
?>
<section class="card">
  <h2>Comments (<?= count($comments) ?>)</h2>
  <?php foreach ($comments as $c): ?>
    <div class="comment">
      <div class="meta">By <?= e($c['username']) ?> · <?= e(date('M j, Y H:i', strtotime($c['created_at']))) ?></div>
      <div><?= nl2br(e($c['body'])) ?></div>
      <?php if (Auth::check() && Auth::user()['id'] == $c['user_id']): ?>
        <form method="post" action="comment_delete.php" onsubmit="return confirm('Delete this comment?');">
          <?php csrf_field(); ?>
          <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <input type="hidden" name="slug" value="<?= e($slug) ?>">
          <button class="button danger" type="submit">Delete</button>
        </form>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <h3>Leave a comment</h3>
  <?php if (Auth::check()): ?>
    <form method="post" action="">
      <?php csrf_field(); ?>
      <input type="hidden" name="action" value="comment">
      <label>Your comment</label>
      <textarea class="input" name="body" data-autosize required></textarea>
      <button class="button" type="submit">Post Comment</button>
    </form>
  <?php else: ?>
    <p><a href="login.php">Sign in</a> to comment.</p>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/../templates/footer.php'; ?>
