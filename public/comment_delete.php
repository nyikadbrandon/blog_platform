<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../templates/helpers.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Comment.php';
if (!Auth::check()) { set_flash('error','Please sign in.'); redirect('login.php'); }
if (is_post()) { verify_csrf(); $id=(int)($_POST['id']??0); $slug=$_POST['slug']??''; if ($id) { Comment::delete($id, Auth::user()['id']); set_flash('success','Comment deleted.'); } redirect('post_view.php?slug='.urlencode($slug)); }
redirect('index.php');
