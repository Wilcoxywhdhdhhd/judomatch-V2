<?php
require __DIR__ . '/bootstrap.php';

$me = require_auth();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $events = read_json('events', []);
  $memberships = read_json('memberships', []);
  $counts = [];
  foreach ($memberships as $m) { $counts[$m['event_id']] = ($counts[$m['event_id']] ?? 0) + 1; }
  usort($events, function($a,$b){
    $aKey = ($a['date'] ? 0 : 1) . '_' . ($a['date'] ?? '');
    $bKey = ($b['date'] ? 0 : 1) . '_' . ($b['date'] ?? '');
    return strcmp($aKey, $bKey);
  });
  $out = [];
  foreach ($events as $e) { $e['members'] = $counts[$e['id']] ?? 0; $out[] = $e; }
  echo json_encode($out); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (empty($me['is_admin'])) { http_response_code(403); echo json_encode(['error'=>'Solo admin']); exit; }
  $body = read_json_body();
  $name = trim($body['name'] ?? '');
  if ($name === '') { http_response_code(400); echo json_encode(['error'=>'name requerido']); exit; }
  $ev = [
    'id'=> uid(), 'name'=>$name,
    'date'=> $body['date'] ?? null, 'place'=>$body['place'] ?? null,
    'description'=>$body['description'] ?? null, 'creator_id'=>$me['id'], 'created_at'=> now_ts()
  ];
  $events = read_json('events', []); $events[] = $ev; write_json('events', $events);
  echo json_encode($ev); exit;
}

http_response_code(405); echo json_encode(['error'=>'method_not_allowed']);
