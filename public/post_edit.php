<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../templates/helpers.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Post.php';
require_once __DIR__ . '/../classes/Taxonomy.php';

if (!Auth::check()) { set_flash('error','Please sign in.'); redirect('login.php'); }

$id = (int)($_GET['id'] ?? 0);
$post = Post::findById($id);
if (!$post || $post['user_id'] !== Auth::user()['id']) { http_response_code(403); exit('Not allowed.'); }
$cats = implode(', ', array_map(fn($t)=>$t['name'], Taxonomy::forPost($id,'category')));
$tags = implode(', ', array_map(fn($t)=>$t['name'], Taxonomy::forPost($id,'tag')));

if (is_post()) {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $format = $_POST['format'] ?? 'html';
    $content_html = $format === 'html' ? sanitize_html($_POST['content_html'] ?? '') : '';
    $blocks_json = $format === 'blocks' ? ($_POST['blocks_json'] ?? '') : null;
    list($featured, $uerr) = handle_upload('featured');
    if ($uerr && $uerr!=='Upload error' && $uerr!=='File too large (max 2MB)') { /* ignore no-file */ }
    $updated = Post::update($id, Auth::user()['id'], $title, $content_html, $format, $blocks_json, $featured ?: null);
    if ($updated) {
        // reset terms: simple approach—delete and reattach
        $db = DB::get();
        $stmt=$db->prepare("DELETE FROM post_terms WHERE post_id=?"); $stmt->bind_param('i',$id); $stmt->execute();
        $cat_ids = Taxonomy::upsertTerms('category', explode(',', $_POST['categories'] ?? ''));
        $tag_ids = Taxonomy::upsertTerms('tag', explode(',', $_POST['tags'] ?? ''));
        Taxonomy::attach($id, array_merge($cat_ids, $tag_ids));
        set_flash('success','Post updated.');
        redirect('post_view.php?slug=' . urlencode($post['slug']));
    } else set_flash('error','Failed to update post.');
}

include __DIR__ . '/../templates/header.php';
?>
<section class="card">
  <h1>Edit post</h1>
  <form method="post" enctype="multipart/form-data">
    <?php csrf_field(); ?>
    <label>Title</label><input class="input" name="title" required value="<?= e($post['title']) ?>">

    <label>Replace Featured image (optional)</label>
    <input class="input" type="file" name="featured" accept="image/*">

    <label>Format</label>
    <select name="format" class="input" onchange="document.getElementById('htmlFields').style.display=this.value==='html'?'block':'none';document.getElementById('blockFields').style.display=this.value==='blocks'?'block':'none';">
      <option value="html" <?= $post['content_format']==='html'?'selected':'' ?>>Rich Text</option>
      <option value="blocks" <?= $post['content_format']==='blocks'?'selected':'' ?>>Blocks JSON</option>
    </select>

    <div id="htmlFields" style="display:<?= $post['content_format']==='html'?'block':'none' ?>">
      <label>Content</label>
      <textarea class="input" id="editor" name="content_html" data-autosize><?= e($post['content_html']) ?></textarea>
    </div>

    <div id="blockFields" style="display:<?= $post['content_format']==='blocks'?'block':'none' ?>">
      <label>Blocks JSON</label>
      <textarea class="input" name="blocks_json" rows="10"><?= e($post['content_blocks']) ?></textarea>
    </div>

    <label>Categories (comma-separated)</label>
    <input class="input" name="categories" value="<?= e($cats) ?>">

    <label>Tags (comma-separated)</label>
    <input class="input" name="tags" value="<?= e($tags) ?>">

    <button class="button" type="submit">Save Changes</button>
  </form>
</section>
<script>
if (window.tinymce) {
  tinymce.init({ selector:'#editor', menubar:false, plugins:'link lists code image', toolbar:'undo redo | bold italic underline | bullist numlist | link image | code', height:360 });
}
</script>
<?php include __DIR__ . '/../templates/footer.php'; ?>
