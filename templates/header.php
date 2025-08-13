<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Taxonomy.php';
$cats = Taxonomy::getAll('category');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>assets/css/style.css">
  <link rel="icon" href="<?= e(BASE_URL) ?>assets/logo.jpg">
</head>
<body>
<header class="site-header">
  <nav class="nav">
    <a class="brand" href="<?= e(BASE_URL) ?>">
      <img src="<?= e(BASE_URL) ?>assets/logo.jpg" alt="logo" class="logo">
      <span>ModernBlog</span>
    </a>
    <form class="search" method="get" action="<?= e(BASE_URL) ?>index.php">
      <input class="input" type="search" name="q" placeholder="Search posts..." value="<?= e($_GET['q'] ?? '') ?>">
    </form>
    <ul>
      <?php if (Auth::check()): ?>
        <li><a href="<?= e(BASE_URL) ?>post_create.php">New Post</a></li>
        <li><span class="welcome">Hi, <?= e(Auth::user()['username']) ?></span></li>
        <li><a href="<?= e(BASE_URL) ?>logout.php">Logout</a></li>
      <?php else: ?>
        <li><a href="<?= e(BASE_URL) ?>register.php">Sign Up</a></li>
        <li><a href="<?= e(BASE_URL) ?>login.php">Sign In</a></li>
      <?php endif; ?>
    </ul>
  </nav>
  <div class="catbar">
    <?php foreach ($cats as $c): ?>
      <a class="chip" href="<?= e(BASE_URL) ?>term.php?id=<?= (int)$c['id'] ?>"><?= e($c['name']) ?></a>
    <?php endforeach; ?>
  </div>
  <?php if ($msg = get_flash('success')): ?><div class="flash success"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($msg = get_flash('error')): ?><div class="flash error"><?= e($msg) ?></div><?php endif; ?>
</header>
<main class="container">
