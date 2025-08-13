<?php
// classes/Post.php
require_once __DIR__ . '/DB.php';

class Post {
    public static function create($user_id, $title, $content_html, $format, $blocks_json, $featured_img) {
        $db = DB::get();
        $slug = self::slugify($title);
        $base = $slug; $i = 1;
        while (self::findBySlug($slug)) { $slug = $base . '-' . $i++; }
        $stmt = $db->prepare("INSERT INTO posts (user_id, title, slug, content_html, content_format, content_blocks, featured_image, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->bind_param('issssss', $user_id, $title, $slug, $content_html, $format, $blocks_json, $featured_img);
        $ok = $stmt->execute();
        return $ok ? $db->insert_id : false;
    }

    public static function update($id, $user_id, $title, $content_html, $format, $blocks_json, $featured_img = null) {
        $db = DB::get();
        if ($featured_img) {
            $stmt = $db->prepare("UPDATE posts SET title=?, content_html=?, content_format=?, content_blocks=?, featured_image=?, updated_at=NOW() WHERE id=? AND user_id=?");
            $stmt->bind_param('sssssis', $title, $content_html, $format, $blocks_json, $featured_img, $id, $user_id);
        } else {
            $stmt = $db->prepare("UPDATE posts SET title=?, content_html=?, content_format=?, content_blocks=?, updated_at=NOW() WHERE id=? AND user_id=?");
            $stmt->bind_param('ssssii', $title, $content_html, $format, $blocks_json, $id, $user_id);
        }
        $stmt->execute();
        return $stmt->affected_rows >= 0;
    }

    public static function delete($id, $user_id) {
        $db = DB::get();
        $stmt = $db->prepare("DELETE FROM posts WHERE id=? AND user_id=?");
        $stmt->bind_param('ii', $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public static function all($page = 1, $perPage = 10, $q = null, $term_id = null) {
        $db = DB::get();
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT DISTINCT p.*, u.username FROM posts p JOIN users u ON u.id = p.user_id";
        $conds = [];
        $types = '';
        $params = [];

        if ($term_id) {
            $sql .= " JOIN post_terms pt ON pt.post_id = p.id";
            $conds[] = "pt.term_id = ?";
            $types .= 'i'; $params[] = $term_id;
        }
        if ($q) {
            $conds[] = "(p.title LIKE CONCAT('%',?,'%') OR p.content_html LIKE CONCAT('%',?,'%'))";
            $types .= 'ss'; $params[] = $q; $params[] = $q;
        }
        if ($conds) { $sql .= " WHERE " . implode(" AND ", $conds); }
        $sql .= " ORDER BY p.created_at DESC LIMIT ?, ?";
        $types .= 'ii'; $params[] = $offset; $params[] = $perPage;

        $stmt = $db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public static function count($q = null, $term_id = null) {
        $db = DB::get();
        $sql = "SELECT COUNT(DISTINCT p.id) as c FROM posts p";
        $conds = [];
        $types = '';
        $params = [];
        if ($term_id) {
            $sql .= " JOIN post_terms pt ON pt.post_id = p.id";
            $conds[] = "pt.term_id = ?"; $types .= 'i'; $params[] = $term_id;
        }
        if ($q) {
            $conds[] = "(p.title LIKE CONCAT('%',?,'%') OR p.content_html LIKE CONCAT('%',?,'%'))";
            $types .= 'ss'; $params[] = $q; $params[] = $q;
        }
        if ($conds) { $sql .= " WHERE " . implode(" AND ", $conds); }
        $stmt = $db->prepare($sql);
        if ($types) { $stmt->bind_param($types, ...$params); }
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)$row['c'];
    }

    public static function findBySlug($slug) {
        $db = DB::get();
        $stmt = $db->prepare("SELECT p.*, u.username FROM posts p JOIN users u ON u.id=p.user_id WHERE slug=? LIMIT 1");
        $stmt->bind_param('s', $slug);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public static function findById($id) {
        $db = DB::get();
        $stmt = $db->prepare("SELECT * FROM posts WHERE id=? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public static function slugify($text) {
        $text = preg_replace('~[^\pL\d]+~u','-',$text);
        $text = trim($text,'-');
        $text = iconv('utf-8','us-ascii//TRANSLIT',$text);
        $text = strtolower($text);
        $text = preg_replace('~[^-a-z0-9]+~','', $text);
        return $text ?: 'post';
    }

    public static function renderBlocks($json) {
        $blocks = json_decode($json, true);
        if (!$blocks || !is_array($blocks)) return '<p></p>';
        $out = '';
        foreach ($blocks as $b) {
            $type = $b['type'] ?? 'paragraph';
            $data = $b['data'] ?? [];
            switch ($type) {
                case 'heading':
                    $level = max(1, min(6, intval($data['level'] ?? 2)));
                    $text = htmlspecialchars($data['text'] ?? '', ENT_QUOTES, 'UTF-8');
                    $out .= "<h{$level}>{$text}</h{$level}>";
                    break;
                case 'image':
                    $src = htmlspecialchars($data['src'] ?? '', ENT_QUOTES, 'UTF-8');
                    $alt = htmlspecialchars($data['alt'] ?? '', ENT_QUOTES, 'UTF-8');
                    $out .= "<figure><img src='{$src}' alt='{$alt}'><figcaption>" . ($alt) . "</figcaption></figure>";
                    break;
                case 'quote':
                    $text = htmlspecialchars($data['text'] ?? '', ENT_QUOTES, 'UTF-8');
                    $cite = htmlspecialchars($data['cite'] ?? '', ENT_QUOTES, 'UTF-8');
                    $out .= "<blockquote><p>{$text}</p>" . ($cite?"<cite>{$cite}</cite>":'') . "</blockquote>";
                    break;
                case 'list':
                    $items = $data['items'] ?? [];
                    $out .= '<ul>';
                    foreach ($items as $it) {
                        $out .= '<li>' . htmlspecialchars($it, ENT_QUOTES, 'UTF-8') . '</li>';
                    }
                    $out .= '</ul>';
                    break;
                case 'paragraph':
                default:
                    $text = htmlspecialchars($data['text'] ?? '', ENT_QUOTES, 'UTF-8');
                    $out .= "<p>{$text}</p>";
            }
        }
        return $out;
    }
}
?>
