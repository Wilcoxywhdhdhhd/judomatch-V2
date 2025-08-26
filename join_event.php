<?php
require __DIR__ . '/bootstrap.php';
$me = require_auth();
$eventId = $_GET['event_id'] ?? '';
if ($eventId === '') { http_response_code(400); echo json_encode(['error'=>'event_id requerido']); exit; }
$mem = read_json('memberships', []);
$exists = false;
foreach ($mem as $m) { if ($m['event_id']===$eventId && $m['user_id']===$me['id']) { $exists=true; break; } }
if (!$exists) { $mem[] = ['event_id'=>$eventId, 'user_id'=>$me['id']]; write_json('memberships',$mem); }
echo json_encode(['ok'=>true]);
