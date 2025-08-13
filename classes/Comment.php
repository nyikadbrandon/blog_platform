<?php
require_once __DIR__ . '/DB.php';
class Comment {
    public static function create($user_id,$post_id,$body){
        $db=DB::get();
        $stmt=$db->prepare("INSERT INTO comments (post_id,user_id,body,created_at) VALUES (?,?,?,NOW())");
        $stmt->bind_param('iis',$post_id,$user_id,$body); $stmt->execute(); return true;
    }
    public static function forPost($post_id){
        $db=DB::get();
        $stmt=$db->prepare("SELECT c.*, u.username FROM comments c JOIN users u ON u.id=c.user_id WHERE post_id=? ORDER BY c.created_at ASC");
        $stmt->bind_param('i',$post_id); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public static function delete($id,$user_id){
        $db=DB::get(); $stmt=$db->prepare("DELETE FROM comments WHERE id=? AND user_id=?");
        $stmt->bind_param('ii',$id,$user_id); $stmt->execute();
        return $stmt->affected_rows>0;
    }
}
?>
