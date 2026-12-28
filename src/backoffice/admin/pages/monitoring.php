<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$stats = get_visit_stats();
$per_day = get_visits_per_day(30);
$blocked = get_blocked_ips();
$blocked_set = array_flip(array_column($blocked, 'ip'));
$own_ip = get_client_ip();

detail_open('Visites du site', 'Nombres depuis le début, puis détail des 30 derniers jours.');
figures([
    'visites' => $stats['total'], "aujourd'hui" => $stats['today'], 'adresses IP uniques' => $stats['unique_ips'],
    'clics suivis' => $stats['total_clicks'], 'parties de T-Rex jouées par des IP bloquées' => get_game_plays_count(),
]);
day_chart($per_day['labels'], ['Visites' => $per_day['counts']]);
?>
<div class="paire">
<div><h2>Pays</h2><ul class="ex">
<?php $countries = get_top_countries(); foreach ($countries as $c): ?><li><?= e($c['country']) ?><span><?= (int) $c['count'] ?></span></li><?php endforeach; ?>
<?php if (!$countries): ?><li>Aucune visite pour le moment.</li><?php endif; ?>
</ul></div>
<div><h2>Adresses bloquées</h2><ul class="ex">
<?php foreach ($blocked as $b): ?>
<li><span><?= e($b->ip) ?><?php if ($b->reason): ?><br><small><?= e($b->reason) ?></small><?php endif; ?></span><form method="post"><input type="hidden" name="ip" value="<?= e($b->ip) ?>"><button class="x" name="unblock_ip" value="1" aria-label="Débloquer <?= e($b->ip) ?>">Débloquer</button></form></li>
<?php endforeach; ?>
<?php if (!$blocked): ?><li>Aucune adresse bloquée.</li><?php endif; ?>
</ul></div>
</div>
<h2>100 dernières visites</h2>
<div class="scroll" tabindex="0" role="region" aria-label="Dernières visites"><table>
<thead><tr><th>Date</th><th>IP</th><th>Pays</th><th>Page</th><th>Clics</th><th>Action</th></tr></thead><tbody>
<?php $visits = get_recent_visits(100); foreach ($visits as $v): ?>
<tr><td><?= e(fr_date($v->visited_at, true)) ?></td><td><?= e($v->ip) ?></td><td><?= e($v->country ?? 'Inconnu') ?></td><td><?= e($v->path) ?></td><td><?= e(implode(', ', $v->clicks)) ?></td><td><?php
if (isset($blocked_set[$v->ip])) { echo 'Bloquée'; }
elseif ($v->ip === $own_ip) { echo 'Toi'; }
else { ?><form method="post" data-confirm="Bloquer <?= e($v->ip) ?> ?" data-detail="Elle ne pourra plus ouvrir le site ni se connecter ici. Tu peux la débloquer à tout moment." data-ok="Bloquer"><input type="hidden" name="block_ip" value="1"><input type="hidden" name="ip" value="<?= e($v->ip) ?>"><button class="s" aria-label="Bloquer <?= e($v->ip) ?>">Bloquer</button></form><?php } ?></td></tr>
<?php endforeach; ?>
<?php if (!$visits): ?><tr><td colspan="6">Aucune visite pour le moment.</td></tr><?php endif; ?>
</tbody></table></div>
<?php detail_close();
