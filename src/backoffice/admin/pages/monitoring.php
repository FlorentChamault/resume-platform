<?php
// Onglet cv.example.com
$stats = get_visit_stats();
$timeseries = get_visits_per_day(30);
$countries = get_top_countries();
$visits = get_recent_visits(100);
$blocked_set = get_blocked_ip_set();
$blocked_ips = get_blocked_ips();
$game_plays = get_game_plays_count();

// Onglet bo.example.com
$login_stats = get_login_stats();
$login_timeseries = get_login_attempts_per_day(30);
$login_attempts = get_recent_login_attempts(100);
?>
<header class="d-flex pb-4 mb-4 border-bottom">
    <h2 class="align-items-center">Monitoring</h2>
</header>

<ul class="nav nav-tabs mb-4" id="monitoringTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="cv-tab" data-bs-toggle="tab" data-bs-target="#cv-pane" type="button" role="tab" aria-controls="cv-pane" aria-selected="true">
            <?= htmlspecialchars(preg_replace('#^https?://#', '', CV_BASE_URL)) ?>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="bo-tab" data-bs-toggle="tab" data-bs-target="#bo-pane" type="button" role="tab" aria-controls="bo-pane" aria-selected="false">
            <?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'bo') ?> <?php if ($login_stats['failed'] > 0): ?><span class="badge bg-danger ms-1"><?= $login_stats['failed'] ?></span><?php endif; ?>
        </button>
    </li>
</ul>

<div class="tab-content" id="monitoringTabsContent">

<div class="tab-pane fade show active" id="cv-pane" role="tabpanel" aria-labelledby="cv-tab">

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="h4 mb-0"><?= $stats['total'] ?></div>
                    <div class="text-muted small">Visites totales</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="h4 mb-0"><?= $stats['unique_ips'] ?></div>
                    <div class="text-muted small">IPs uniques</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="h4 mb-0"><?= $stats['today'] ?></div>
                    <div class="text-muted small">Visites aujourd'hui</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="h4 mb-0"><?= $stats['total_clicks'] ?></div>
                    <div class="text-muted small">Clics trackés</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Visites — 30 derniers jours</h6>
                </div>
                <div class="card-body">
                    <canvas id="visitsChart" height="90"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Par pays</h6>
                </div>
                <div class="card-body">
                    <?php if (empty($countries)): ?>
                    <p class="text-muted mb-0">Pas encore de données.</p>
                    <?php else: ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($countries as $c): ?>
                        <li class="d-flex justify-content-between border-bottom py-2">
                            <span><?= htmlspecialchars($c['country']) ?></span>
                            <strong><?= $c['count'] ?></strong>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Visites récentes</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date / heure</th>
                                <th>IP</th>
                                <th>Pays</th>
                                <th>Page</th>
                                <th>Clics</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="visits-body">
                            <?php if (empty($visits)): ?>
                            <tr><td colspan="6" class="text-muted">Aucune visite enregistrée pour le moment.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($visits as $visit): ?>
                            <tr>
                                <td><?= htmlspecialchars($visit->visited_at) ?></td>
                                <td><?= htmlspecialchars($visit->ip) ?></td>
                                <td><?= htmlspecialchars($visit->country ?? '—') ?></td>
                                <td><?= htmlspecialchars($visit->path) ?></td>
                                <td>
                                    <?php if (empty($visit->clicks)): ?>
                                    <span class="text-muted">—</span>
                                    <?php else: ?>
                                    <?php foreach ($visit->clicks as $click): ?>
                                    <span class="badge bg-secondary me-1"><?= htmlspecialchars($click) ?></span>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isset($blocked_set[$visit->ip])): ?>
                                    <span class="badge bg-danger">Bloquée</span>
                                    <?php else: ?>
                                    <button type="button" class="btn btn-outline-danger btn-sm block-ip-btn" data-ip="<?= htmlspecialchars($visit->ip) ?>">Bloquer</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 mb-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <div class="h4 mb-0">🦖 <?= $game_plays ?></div>
                    <div class="text-muted small">Parties de T-Rex jouées par des IPs bloquées</div>
                </div>
            </div>
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">IPs bloquées</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0" id="blocked-ips-list">
                        <?php if (empty($blocked_ips)): ?>
                        <li class="text-muted">Aucune IP bloquée.</li>
                        <?php endif; ?>
                        <?php foreach ($blocked_ips as $b): ?>
                        <li class="d-flex justify-content-between align-items-center border-bottom py-2" data-ip-row="<?= htmlspecialchars($b->ip) ?>">
                            <span>
                                <?= htmlspecialchars($b->ip) ?>
                                <?php if (!empty($b->reason)): ?>
                                <br><span class="text-muted small"><?= htmlspecialchars($b->reason) ?></span>
                                <?php endif; ?>
                            </span>
                            <button type="button" class="btn btn-outline-secondary btn-sm unblock-ip-btn" data-ip="<?= htmlspecialchars($b->ip) ?>">Débloquer</button>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="tab-pane fade" id="bo-pane" role="tabpanel" aria-labelledby="bo-tab">

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="h4 mb-0"><?= $login_stats['total'] ?></div>
                    <div class="text-muted small">Tentatives totales</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="h4 mb-0 <?= $login_stats['failed'] > 0 ? 'text-danger' : '' ?>"><?= $login_stats['failed'] ?></div>
                    <div class="text-muted small">Échecs</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="h4 mb-0"><?= $login_stats['unique_ips'] ?></div>
                    <div class="text-muted small">IPs uniques</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="h4 mb-0"><?= $login_stats['today'] ?></div>
                    <div class="text-muted small">Tentatives aujourd'hui</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tentatives de connexion — 30 derniers jours</h6>
                </div>
                <div class="card-body">
                    <canvas id="loginChart" height="70"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tentatives récentes</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date / heure</th>
                                <th>Email tenté</th>
                                <th>IP</th>
                                <th>Pays</th>
                                <th>Résultat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($login_attempts)): ?>
                            <tr><td colspan="5" class="text-muted">Aucune tentative enregistrée pour le moment.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($login_attempts as $attempt): ?>
                            <tr>
                                <td><?= htmlspecialchars($attempt->attempted_at) ?></td>
                                <td><?= htmlspecialchars($attempt->email) ?></td>
                                <td><?= htmlspecialchars($attempt->ip) ?></td>
                                <td><?= htmlspecialchars($attempt->country ?? '—') ?></td>
                                <td>
                                    <?php if ($attempt->success): ?>
                                    <span class="badge bg-success">Réussie</span>
                                    <?php else: ?>
                                    <span class="badge bg-danger">Échouée</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

</div>

<script src="vendor/chart.js/Chart.min.js"></script>
<script>
var visitsChart = new Chart(document.getElementById('visitsChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($timeseries['labels']) ?>,
        datasets: [{
            label: 'Visites',
            data: <?= json_encode($timeseries['counts']) ?>,
            borderColor: '#4e73df',
            backgroundColor: 'rgba(78, 115, 223, 0.1)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        scales: {
            yAxes: [{ ticks: { beginAtZero: true, precision: 0 } }]
        },
        legend: { display: false }
    }
});

// Le canvas du 2e onglet est caché au chargement (display:none tant que
// l'onglet n'est pas actif) -> Chart.js calculerait des dimensions nulles
// si on l'initialisait tout de suite. On le crée seulement à l'ouverture
// de l'onglet, une seule fois.
var loginChart = null;
document.getElementById('bo-tab').addEventListener('shown.bs.tab', function () {
    if (loginChart) return;
    loginChart = new Chart(document.getElementById('loginChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($login_timeseries['labels']) ?>,
            datasets: [
                {
                    label: 'Réussies',
                    data: <?= json_encode($login_timeseries['success']) ?>,
                    backgroundColor: '#1cc88a'
                },
                {
                    label: 'Échouées',
                    data: <?= json_encode($login_timeseries['failed']) ?>,
                    backgroundColor: '#e74a3b'
                }
            ]
        },
        options: {
            scales: {
                xAxes: [{ stacked: true }],
                yAxes: [{ stacked: true, ticks: { beginAtZero: true, precision: 0 } }]
            }
        }
    });
});

function wireBlockButtons() {
    document.querySelectorAll('.block-ip-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!confirm('Bloquer ' + btn.dataset.ip + ' ?')) return;
            fetch('ajax/block_ip.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'ip=' + encodeURIComponent(btn.dataset.ip)
            }).then(function (res) {
                if (res.ok) window.location.reload();
            });
        });
    });
    document.querySelectorAll('.unblock-ip-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!confirm('Débloquer ' + btn.dataset.ip + ' ?')) return;
            fetch('ajax/unblock_ip.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'ip=' + encodeURIComponent(btn.dataset.ip)
            }).then(function (res) {
                if (res.ok) window.location.reload();
            });
        });
    });
}
wireBlockButtons();
</script>
