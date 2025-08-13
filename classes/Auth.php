<?php
// classes/Auth.php
require_once __DIR__ . '/DB.php';
class Auth {
    public static function register($username,$email,$password){
        $db = DB::get();
        $username = trim($username); $email = trim($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return ['ok'=>false,'error'=>'Invalid email'];
        if (strlen($username)<3) return ['ok'=>false,'error'=>'Username too short'];
        if (strlen($password)<6) return ['ok'=>false,'error'=>'Password too short'];
        $stmt=$db->prepare("SELECT id FROM users WHERE username=? OR email=? LIMIT 1");
        $stmt->bind_param('ss',$username,$email); $stmt->execute(); $stmt->store_result();
        if ($stmt->num_rows>0) return ['ok'=>false,'error'=>'Username or email exists'];
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt=$db->prepare("INSERT INTO users(username,email,password_hash,created_at) VALUES (?,?,?,NOW())");
        $stmt->bind_param('sss',$username,$email,$hash);
        $ok=$stmt->execute();
        return ['ok'=>$ok,'error'=>$ok?null:'Registration failed'];
    }
    public static function login($login,$password){
        $db = DB::get();
        $stmt=$db->prepare("SELECT id,username,email,password_hash FROM users WHERE username=? OR email=? LIMIT 1");
        $stmt->bind_param('ss',$login,$login); $stmt->execute();
        $u=$stmt->get_result()->fetch_assoc();
        if ($u && password_verify($password,$u['password_hash'])){
            session_regenerate_id(true);
            $_SESSION['user']=['id'=>(int)$u['id'],'username'=>$u['username'],'email'=>$u['email']];
            return ['ok'=>true];
        }
        return ['ok'=>false,'error'=>'Invalid credentials'];
    }
    public static function logout(){ $_SESSION=[]; session_destroy(); }
    public static function check(){ return !empty($_SESSION['user']); }
    public static function user(){ return $_SESSION['user']??null; }
}
?>
