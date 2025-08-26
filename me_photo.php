<?php
require __DIR__ . '/bootstrap.php';

$me = require_auth();

// upload multipart
if (!isset($_FILES['photo'])) { http_response_code(400); echo json_encode(['error'=>'photo requerida']); exit; }

$f = $_FILES['photo'];
$ext = pathinfo($f['name'] ?? 'jpg', PATHINFO_EXTENSION);
$ext = $ext ? $ext : 'jpg';
$fname = time() . '_' . uid() . '.' . $ext;
$dest = $uploadsDir . '/' . $fname;
if (!move_uploaded_file($f['tmp_name'], $dest)) { http_response_code(500); echo json_encode(['error'=>'upload_fail']); exit; }
$rel = '/uploads/' . $fname;

$users = read_json('users', []);
foreach ($users as &$u) {
  if ($u['id'] === $me['id']) { $u['photo_url'] = $rel; $me = $u; break; }
}
write_json('users', $users);

echo json_encode(['photo_url'=>$rel]);
