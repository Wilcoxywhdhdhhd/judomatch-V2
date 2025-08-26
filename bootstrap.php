<?php
// api/bootstrap.php - utilidades comunes (JSON store + auth por token propio)

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Authorization, Content-Type');
header('Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
header('Content-Type: application/json; charset=utf-8');

$baseDir = dirname(__DIR__);
$dataDir = $baseDir . '/api_data';
$uploadsDir = $baseDir . '/uploads';
if (!is_dir($dataDir)) { @mkdir($dataDir, 0775, true); }
if (!is_dir($uploadsDir)) { @mkdir($uploadsDir, 0775, true); }

function json_path($name) {
  global $dataDir;
  return $dataDir . '/' . $name . '.json';
}
function read_json($name, $fallback) {
  $p = json_path($name);
  if (!file_exists($p)) return $fallback;
  $txt = file_get_contents($p);
  $data = json_decode($txt, true);
  return $data === null ? $fallback : $data;
}
function write_json($name, $data) {
  $p = json_path($name);
  file_put_contents($p, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
function uid() { return substr(bin2hex(random_bytes(8)), 0, 12); }
function now_ts() { return (int)(microtime(true) * 1000); }

function get_auth_token() {
  $headers = function_exists('getallheaders') ? getallheaders() : [];
  $h = '';
  foreach ($headers as $k => $v) {
    if (strtolower($k) === 'authorization') { $h = $v; break; }
  }
  if (!$h) return null;
  if (stripos($h, 'Bearer ') === 0) return substr($h, 7);
  return $h;
}

function current_user_or_null() {
  $token = get_auth_token();
  if (!$token) return null;
  $tokens = read_json('tokens', []); // [{token,user_id,created_at}]
  foreach ($tokens as $t) {
    if ($t['token'] === $token) {
      $users = read_json('users', []);
      foreach ($users as $u) {
        if ($u['id'] === $t['user_id']) return $u;
      }
    }
  }
  return null;
}

function require_auth() {
  $u = current_user_or_null();
  if (!$u) { http_response_code(401); echo json_encode(['error'=>'unauthorized']); exit; }
  return $u;
}

function read_json_body() {
  $raw = file_get_contents('php://input');
  if (!$raw) return [];
  $data = json_decode($raw, true);
  return is_array($data) ? $data : [];
}
