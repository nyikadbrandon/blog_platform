<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../templates/helpers.php';
require_once __DIR__ . '/../classes/Auth.php';

if (is_post()) {
    verify_csrf();
    $res = Auth::register($_POST['username'] ?? '', $_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($res['ok']) { set_flash('success','Registered! Please sign in.'); redirect('login.php'); }
    else { set_flash('error',$res['error']); }
}
include __DIR__ . '/../templates/header.php';
?>
<section class="card">
  <h1>Create your account</h1>
  <form method="post">
    <?php csrf_field(); ?>
    <label>Username</label><input class="input" name="username" required minlength="3">
    <label>Email</label><input class="input" type="email" name="email" required>
    <label>Password</label><input class="input" type="password" name="password" required minlength="6">
    <button class="button">Sign Up</button>
  </form>
</section>
<?php include __DIR__ . '/../templates/footer.php'; ?>
