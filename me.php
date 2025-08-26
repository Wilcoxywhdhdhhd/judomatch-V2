<?php
require __DIR__ . '/bootstrap.php';

$me = require_auth();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  echo json_encode($me); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
  $body = read_json_body();
  $users = read_json('users', []);
  foreach ($users as &$u) {
    if ($u['id'] === $me['id']) {
      if (isset($body['name'])) $u['name'] = $body['name'];
      if (isset($body['belt'])) $u['belt'] = $body['belt'];
      if (isset($body['cat'])) $u['cat'] = $body['cat'];
      if (isset($body['club'])) $u['club'] = $body['club'];
      if (isset($body['bio'])) $u['bio'] = $body['bio'];
      $me = $u;
      break;
    }
  }
  write_json('users', $users);
  echo json_encode($me); exit;
}

http_response_code(405);
echo json_encode(['error'=>'method_not_allowed']);
