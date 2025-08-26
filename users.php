<?php
require __DIR__ . '/bootstrap.php';
$me = require_auth();
$idsStr = $_GET['ids'] ?? '';
$ids = array_filter(array_map('trim', explode(',', $idsStr)));
if (empty($ids)) { echo json_encode([]); exit; }
$users = read_json('users', []);
$out = [];
foreach ($users as $u) { if (in_array($u['id'], $ids)) $out[] = $u; }
echo json_encode($out);
