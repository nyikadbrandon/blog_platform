<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../templates/helpers.php';
require_once __DIR__ . '/../classes/Auth.php';

if (is_post()) {
    verify_csrf();
    $res = Auth::login($_POST['login'] ?? '', $_POST['password'] ?? '');
    if ($res['ok']) { set_flash('success','Welcome back!'); redirect('index.php'); }
    else { set_flash('error',$res['error']); }
}
include __DIR__ . '/../templates/header.php';
?>
<section class="card">
  <h1>Sign in</h1>
  <form method="post">
    <?php csrf_field(); ?>
    <label>Username or Email</label><input class="input" name="login" required>
    <label>Password</label><input class="input" type="password" name="password" required>
    <button class="button">Sign In</button>
  </form>
</section>
<?php include __DIR__ . '/../templates/footer.php'; ?>
