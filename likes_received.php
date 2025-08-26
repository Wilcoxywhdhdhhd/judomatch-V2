<?php
require __DIR__ . '/bootstrap.php';
$me = require_auth();

// unmatched=1 por defecto → solo likes sin reciprocidad (útil para "quién te ha dado like")
$unmatched = isset($_GET['unmatched']) ? ($_GET['unmatched'] == '1') : true;

$likes = read_json('likes', []);
$out = [];

// Recoge likes donde yo soy el target
foreach ($likes as $l) {
  if ($l['target_id'] === $me['id']) {
    // ¿Existe reciprocal?
    $hasReciprocal = false;
    foreach ($likes as $r) {
      if (
        $r['liker_id'] === $l['target_id'] &&
        $r['target_id'] === $l['liker_id'] &&
        $r['scope'] === $l['scope'] &&
        (($r['scope'] === 'global' && empty($r['event_id'])) || ($r['event_id'] === ($l['event_id'] ?? null)))
      ) {
        $hasReciprocal = true; break;
      }
    }
    if (($unmatched && !$hasReciprocal) || (!$unmatched)) {
      $out[] = [
        'liker_id'  => $l['liker_id'],
        'scope'     => $l['scope'],
        'event_id'  => $l['event_id'] ?? null,
        'created_at'=> $l['created_at'] ?? 0
      ];
    }
  }
}

// Ordena por fecha desc
usort($out, function($a,$b){ return ($b['created_at'] ?? 0) <=> ($a['created_at'] ?? 0); });

echo json_encode($out);
