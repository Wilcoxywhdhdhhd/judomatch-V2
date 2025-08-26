<?php
require __DIR__ . '/bootstrap.php';
$me = require_auth();
$body = read_json_body();
$targetId = $body['targetId'] ?? '';
$scope = ($body['scope'] ?? 'global') === 'event' ? 'event' : 'global';
$eventId = $body['eventId'] ?? null;
$action = $body['action'] ?? 'like';
if ($targetId === '') { http_response_code(400); echo json_encode(['error'=>'targetId requerido']); exit; }

$likes = read_json('likes', []);
$exists = false;
foreach ($likes as $l) {
  if ($l['liker_id']===$me['id'] && $l['target_id']===$targetId && $l['scope']===$scope && (($scope==='global' && empty($l['event_id'])) || ($l['event_id']===$eventId))) {
    $exists = true; break;
  }
}
if (!$exists) {
  $likes[] = ['liker_id'=>$me['id'], 'target_id'=>$targetId, 'scope'=>$scope, 'event_id'=> $scope==='event' ? $eventId : null, 'created_at'=> now_ts(), 'action'=>$action];
  write_json('likes', $likes);
}

$isMatch = false;
if ($action === 'like') {
  foreach ($likes as $l) {
    if ($l['liker_id']===$targetId && $l['target_id']===$me['id'] && $l['scope']===$scope && (($scope==='global' && empty($l['event_id'])) || ($l['event_id']===$eventId))) {
      $isMatch = true; break;
    }
  }
  if ($isMatch) {
    $matches = read_json('matches', []);
    $a = $me['id']; $b = $targetId; $a1 = strcmp($a,$b) < 0 ? $a : $b; $b1 = strcmp($a,$b) < 0 ? $b : $a;
    $existsM = false;
    foreach ($matches as $m) {
      if ($m['a_id']===$a1 && $m['b_id']===$b1 && $m['scope']===$scope && (($scope==='global' && empty($m['event_id'])) || ($m['event_id']===$eventId))) { $existsM = true; break; }
    }
    if (!$existsM) {
      $matches[] = ['id'=>uid(),'a_id'=>$a1,'b_id'=>$b1,'scope'=>$scope,'event_id'=> $scope==='event' ? $eventId : null,'created_at'=> now_ts()];
      write_json('matches', $matches);
    }
  }
}

echo json_encode(['ok'=>true, 'match'=>$isMatch]);
