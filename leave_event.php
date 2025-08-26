<?php
require __DIR__ . '/bootstrap.php';
$me = require_auth();
$eventId = $_GET['event_id'] ?? '';
if ($eventId === '') { http_response_code(400); echo json_encode(['error'=>'event_id requerido']); exit; }
$mem = read_json('memberships', []);
$mem = array_values(array_filter($mem, function($m) use ($eventId,$me){ return !($m['event_id']===$eventId && $m['user_id']===$me['id']); }));
write_json('memberships', $mem);
echo json_encode(['ok'=>true]);
