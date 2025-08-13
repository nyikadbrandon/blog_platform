<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../templates/helpers.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Post.php';
require_once __DIR__ . '/../classes/Taxonomy.php';

if (!Auth::check()) { set_flash('error','Please sign in.'); redirect('login.php'); }

if (is_post()) {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $format = $_POST['format'] ?? 'html';
    $content_html = $format === 'html' ? sanitize_html($_POST['content_html'] ?? '') : '';
    $blocks_json = $format === 'blocks' ? ($_POST['blocks_json'] ?? '') : null;
    list($featured, $uerr) = handle_upload('featured');
    if ($uerr) { set_flash('error',$uerr); }
    if ($title && ($content_html || $blocks_json)) {
        $post_id = Post::create(Auth::user()['id'], $title, $content_html, $format, $blocks_json, $featured);
        if ($post_id) {
            // Categories & tags
            $cat_ids = Taxonomy::upsertTerms('category', explode(',', $_POST['categories'] ?? ''));
            $tag_ids = Taxonomy::upsertTerms('tag', explode(',', $_POST['tags'] ?? ''));
            Taxonomy::attach($post_id, array_merge($cat_ids, $tag_ids));
            set_flash('success','Post created.'); redirect('index.php');
        } else set_flash('error','Failed to create post.');
    } else set_flash('error','Please fill in the required fields.');
}

include __DIR__ . '/../templates/header.php';
?>
<section class="card">
  <h1>Write a new post</h1>
  <form method="post" enctype="multipart/form-data">
    <?php csrf_field(); ?>
    <label>Title</label><input class="input" name="title" required>

    <label>Featured image</label>
    <input class="input" type="file" name="featured" accept="image/*">

    <label>Format</label>
    <select name="format" class="input" onchange="document.getElementById('htmlFields').style.display=this.value==='html'?'block':'none';document.getElementById('blockFields').style.display=this.value==='blocks'?'block':'none';">
      <option value="html" selected>Rich Text (WYSIWYG)</option>
      <option value="blocks">Blocks JSON</option>
    </select>

    <div id="htmlFields">
      <label>Content</label>
      <textarea class="input" id="editor" name="content_html" data-autosize></textarea>
    </div>

    <div id="blockFields" style="display:none">
      <label>Blocks JSON</label>
      <textarea class="input" name="blocks_json" rows="10" placeholder='[
  {"type":"heading","data":{"level":2,"text":"Hello"}},
  {"type":"paragraph","data":{"text":"Intro paragraph"}},
  {"type":"image","data":{"src":"/uploads/example.jpg","alt":"Alt text"}},
  {"type":"list","data":{"items":["One","Two"]}},
  {"type":"quote","data":{"text":"Wisdom","cite":"Author"}}
]'></textarea>
      <p class="post-meta">Tip: upload images first using the featured image field (or directly to /uploads/) and reference their URL in blocks.</p>
    </div>

    <label>Categories (comma-separated)</label>
    <input class="input" name="categories" placeholder="Design, Tutorials">

    <label>Tags (comma-separated)</label>
    <input class="input" name="tags" placeholder="php, mysql, tips">

    <button class="button" type="submit">Publish</button>
  </form>
</section>
<script>
if (window.tinymce) {
  tinymce.init({ selector:'#editor', menubar:false, plugins:'link lists code image', toolbar:'undo redo | bold italic underline | bullist numlist | link image | code', height:360 });
}
</script>
<?php include __DIR__ . '/../templates/footer.php'; ?>
