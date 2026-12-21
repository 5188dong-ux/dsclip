<?php
// dsclip — 阅后即焚留言板，serv00 PHP 版接口
// GET  /api/clip.php?name=xxx  -> { exists: true, text: "..." } 或 { exists: false }
// POST /api/clip.php {name,text} -> { ok: true }
//
// 存储：public_html/data/notes.php（一个 PHP 文件，直接访问只会被执行、输出为空）

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header('X-Frame-Options: DENY');

const DATA_DIR  = __DIR__ . '/../data';
const DATA_FILE = __DIR__ . '/../data/notes.php';
const VALID     = '/^[a-z0-9-]{1,40}$/';
const MAX_CHARS = 100000;

function out($payload, $code = 200) {
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function loadNotes() {
    if (!is_file(DATA_FILE)) return [];
    $raw = file_get_contents(DATA_FILE);
    if ($raw === false) return [];
    $pos = strpos($raw, "\n");
    if ($pos === false) return [];
    $arr = json_decode(substr($raw, $pos + 1), true);
    return is_array($arr) ? $arr : [];
}

function saveNotes($notes) {
    if (!is_dir(DATA_DIR)) @mkdir(DATA_DIR, 0755, true);
    if (!is_dir(DATA_DIR)) return false;
    $content = "<?php exit; ?>\n" . json_encode($notes, JSON_UNESCAPED_UNICODE);
    return file_put_contents(DATA_FILE, $content, LOCK_EX) !== false;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $body = json_decode(file_get_contents('php://input'), true);
        if (!is_array($body)) $body = [];
        $name = strtolower((string)($body['name'] ?? ''));
        $text = (string)($body['text'] ?? '');
        if (!preg_match(VALID, $name)) out(['error' => 'bad_name'], 400);
        if (trim($text) === '') out(['error' => 'empty'], 400);
        if (mb_strlen($text, 'UTF-8') > MAX_CHARS) out(['error' => 'too_long'], 413);
        $notes = loadNotes();
        $notes[$name] = $text;
        if (!saveNotes($notes)) out(['error' => 'server_error'], 500);
        out(['ok' => true]);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $name = strtolower((string)($_GET['name'] ?? ''));
        if (!preg_match(VALID, $name)) out(['error' => 'bad_name'], 400);
        $notes = loadNotes();
        if (!isset($notes[$name])) out(['exists' => false]);
        $text = $notes[$name];
        unset($notes[$name]);          // 阅后即焚
        saveNotes($notes);
        out(['exists' => true, 'text' => (string)$text]);
    }

    header('Allow: GET, POST');
    out(['error' => 'method_not_allowed'], 405);
} catch (Throwable $e) {
    out(['error' => 'server_error', 'detail' => $e->getMessage()], 500);
}
