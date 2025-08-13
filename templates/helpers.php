<?php
// templates/helpers.php
require_once __DIR__ . '/../config/config.php';
function e($s){return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');}
function redirect($path){ $t=rtrim(BASE_URL,'/').'/'.ltrim($path,'/'); header('Location: '.$t); exit; }
function is_post(){ return $_SERVER['REQUEST_METHOD']==='POST'; }

// CSRF
function csrf_token(){ if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(){ echo '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf(){ if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf']??'', $_POST['csrf'])) { http_response_code(403); exit('Bad CSRF'); }}

// Flash
function set_flash($k,$m){ $_SESSION['flash'][$k]=$m; }
function get_flash($k){ if(!empty($_SESSION['flash'][$k])){ $m=$_SESSION['flash'][$k]; unset($_SESSION['flash'][$k]); return $m;} return null; }

// Very light HTML sanitizer for rich text output (allow a safe subset)
function sanitize_html($html){
    // allow some tags and attributes
    $allowed = '<p><br><strong><em><u><ol><ul><li><blockquote><a><h1><h2><h3><h4><h5><h6><img><code><pre><hr>';
    $clean = strip_tags($html, $allowed);
    // remove javascript: from href/src
$clean = preg_replace("#(href|src)=['\"]\s*javascript:[^'\"]*['\"]#i", '$1="#"', $clean);
    return $clean;
}

// Upload helper
function handle_upload($field){
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return [null,null];
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) return [null,'Upload error'];
    if ($f['size'] > MAX_UPLOAD_BYTES) return [null,'File too large (max 2MB)'];
    $mime = mime_content_type($f['tmp_name']);
    if (!in_array($mime, ['image/jpeg','image/png','image/webp'])) return [null,'Invalid image type'];
    $ext = $mime==='image/png' ? 'png' : ($mime==='image/webp' ? 'webp' : 'jpg');
    $name = bin2hex(random_bytes(8)).'.'.$ext;
    $dest = UPLOAD_DIR . $name;
    if (!move_uploaded_file($f['tmp_name'], $dest)) return [null,'Failed to move upload'];
    return [UPLOAD_URL.$name, null];
}
?>