<?php
require __DIR__ . '/bootstrap.php';
$me = require_auth();
$events = read_json('events', []);
$mem = read_json('memberships', []);
$myIds = [];
foreach ($mem as $m) { if ($m['user_id']===$me['id']) $myIds[$m['event_id']] = true; }
$out = [];
foreach ($events as $e) { if (!empty($myIds[$e['id']])) $out[] = $e; }
usort($out, function($a,$b){
  $aKey = ($a['date'] ? 0 : 1) . '_' . ($a['date'] ?? '');
  $bKey = ($b['date'] ? 0 : 1) . '_' . ($b['date'] ?? '');
  return strcmp($aKey, $bKey);
});
echo json_encode($out);
