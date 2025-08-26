<?php
require __DIR__ . '/bootstrap.php';
$me = require_auth();
$matches = read_json('matches', []);
$out = [];
foreach ($matches as $m) {
  if ($m['a_id']===$me['id'] || $m['b_id']===$me['id']) $out[] = $m;
}
usort($out, function($a,$b){ return $b['created_at'] <=> $a['created_at']; });
echo json_encode($out);
