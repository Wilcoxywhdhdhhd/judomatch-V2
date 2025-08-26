<?php
require __DIR__ . '/bootstrap.php';

$body = read_json_body();
$name = isset($body['name']) ? trim($body['name']) : '';
$isAdmin = !empty($body['isAdmin']);
$cat = isset($body['cat']) ? trim($body['cat']) : '';

if ($name === '') { http_response_code(400); echo json_encode(['error'=>'name requerido']); exit; }

$users = read_json('users', []);
$user = null;
foreach ($users as $u) {
  if (strtolower($u['name']) === strtolower($name)) { $user = $u; break; }
}
if (!$user) {
  $user = [
    'id' => uid(), 'name' => $name, 'is_admin' => $isAdmin ? 1 : 0,
    'belt' => '—', 'cat' => $cat, 'club' => '', 'bio' => '',
    'photo_url' => null, 'created_at' => now_ts()
  ];
  $users[] = $user; write_json('users', $users);
} else {
  $user['is_admin'] = $isAdmin ? 1 : 0;
  // update back
  foreach ($users as &$uu) { if ($uu['id'] === $user['id']) { $uu = $user; break; } }
  write_json('users', $users);
}

$tokens = read_json('tokens', []);
$token = uid() . uid();
$tokens[] = ['token' => $token, 'user_id' => $user['id'], 'created_at' => now_ts()];
write_json('tokens', $tokens);

echo json_encode(['token'=>$token, 'user'=>$user]);
