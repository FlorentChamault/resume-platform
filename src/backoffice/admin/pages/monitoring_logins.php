<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$stats = get_login_stats();
$per_day = get_login_attempts_per_day(30);
$blocked_set = get_blocked_ip_set();

detail_open('Connexions au back-office', 'Nombres depuis le début, puis détail des 30 derniers jours.');
figures(['tentatives' => $stats['total'], 'échouées' => $stats['failed'], "aujourd'hui" => $stats['today'], 'adresses IP uniques' => $stats['unique_ips']]);
day_chart($per_day['labels'], ['Réussies' => $per_day['success'], 'Échouées' => $per_day['failed']]);
?>
<h2>100 dernières tentatives</h2>
<div class="scroll" tabindex="0" role="region" aria-label="Dernières tentatives"><table>
<thead><tr><th>Date</th><th>E-mail essayé</th><th>IP</th><th>Pays</th><th>Résultat</th></tr></thead><tbody>
<?php $attempts = get_recent_login_attempts(100); foreach ($attempts as $a): ?>
<tr><td><?= e(fr_date($a->attempted_at, true)) ?></td><td><?= e($a->email) ?></td><td><?= e($a->ip) ?></td><td><?= e($a->country ?? 'Inconnu') ?></td><td><?= $a->success ? 'Réussie' : '<span class="mal">Échouée</span>' ?><?= isset($blocked_set[$a->ip]) ? ', IP bloquée' : '' ?></td></tr>
<?php endforeach; ?>
<?php if (!$attempts): ?><tr><td colspan="5">Aucune tentative pour le moment.</td></tr><?php endif; ?>
</tbody></table></div>
<?php detail_close();
