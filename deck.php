<?php
require __DIR__ . '/bootstrap.php';
$me = require_auth();
$scope = ($_GET['scope'] ?? 'global') === 'event' ? 'event' : 'global';
$eventId = $_GET['eventId'] ?? null;

$users = array_values(array_filter(read_json('users', []), function($u) use ($me){ return $u['id'] !== $me['id']; }));
$pool = $users;
if ($scope === 'event') {
  if (!$eventId) { http_response_code(400); echo json_encode(['error'=>'eventId requerido']); exit; }
  $mem = read_json('memberships', []);
  $ids = [];
  foreach ($mem as $m) { if ($m['event_id']===$eventId) $ids[$m['user_id']] = true; }
  unset($ids[$me['id']]);
  $pool = array_values(array_filter($users, function($u) use ($ids){ return !empty($ids[$u['id']]); }));
}

$likes = read_json('likes', []);
$seenIds = [];
foreach ($likes as $l) {
  if ($l['liker_id']===$me['id'] && $l['scope']===$scope && (($scope==='global' && empty($l['event_id'])) || ($l['event_id'] === $eventId))) {
    $seenIds[$l['target_id']] = true;
  }
}
$deck = array_values(array_filter($pool, function($u) use ($seenIds){ return empty($seenIds[$u['id']]); }));

echo json_encode($deck);
