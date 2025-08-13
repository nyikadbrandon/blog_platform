<?php
// classes/Taxonomy.php
require_once __DIR__ . '/DB.php';
class Taxonomy {
    public static function upsertTerms($type, $names){
        // $type: 'category' | 'tag'
        $db = DB::get();
        $ids = [];
        foreach ($names as $name){
            $name = trim($name);
            if ($name==='') continue;
            $slug = self::slugify($name);
            // Insert or get id
            $stmt = $db->prepare("INSERT INTO terms (type,name,slug) VALUES (?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name)");
            $stmt->bind_param('sss',$type,$name,$slug); $stmt->execute();
            $id = $db->insert_id;
            if (!$id){
                // fetch existing
                $stmt2=$db->prepare("SELECT id FROM terms WHERE slug=? AND type=? LIMIT 1");
                $stmt2->bind_param('ss',$slug,$type); $stmt2->execute();
                $id_row=$stmt2->get_result()->fetch_assoc();
                $id=(int)$id_row['id'];
            }
            $ids[]=$id;
        }
        return $ids;
    }
    public static function attach($post_id, $term_ids){
        $db = DB::get();
        foreach ($term_ids as $tid){
            $stmt=$db->prepare("INSERT IGNORE INTO post_terms (post_id, term_id) VALUES (?,?)");
            $stmt->bind_param('ii',$post_id,$tid); $stmt->execute();
        }
    }
    public static function forPost($post_id, $type){
        $db = DB::get();
        $stmt=$db->prepare("SELECT t.* FROM terms t JOIN post_terms pt ON pt.term_id=t.id WHERE pt.post_id = ? AND t.type=? ORDER BY t.name");
        $stmt->bind_param('is',$post_id,$type); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public static function getAll($type){
        $db = DB::get();
        $stmt=$db->prepare("SELECT * FROM terms WHERE type=? ORDER BY name");
        $stmt->bind_param('s',$type); $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public static function slugify($text){
        $text = preg_replace('~[^\pL\d]+~u','-',$text);
        $text = trim($text,'-');
        $text = iconv('utf-8','us-ascii//TRANSLIT',$text);
        $text = strtolower($text);
        $text = preg_replace('~[^-a-z0-9]+~','',$text);
        return $text ?: 'term';
    }
}
?>
