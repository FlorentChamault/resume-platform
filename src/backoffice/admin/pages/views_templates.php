<?php
$available_templates = get_available_templates_bo();
$active_template = get_active_template();

$template_labels = [
    'kards' => 'Kards',
    'freemo' => 'Freemo',
    'terminal' => 'Terminal',
];
?>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Templates</h6>
        </div>
        <div class="card-body">
            <p class="text-muted">Choisissez le design affiché sur le front (<?= htmlspecialchars(CV_BASE_URL) ?>). Le changement est immédiat pour tous les visiteurs.</p>
            <div class="row">
                <?php foreach ($available_templates as $slug): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 <?= $slug === $active_template ? 'border-primary' : '' ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <?= htmlspecialchars($template_labels[$slug] ?? ucfirst($slug)) ?>
                                <?php if ($slug === $active_template): ?>
                                <span class="badge bg-primary">Actif</span>
                                <?php endif; ?>
                            </h5>
                            <div class="mt-auto pt-3">
                                <a class="btn btn-outline-secondary btn-sm" href="<?= htmlspecialchars(CV_BASE_URL) ?>/?template_preview=<?= urlencode($slug) ?>" target="_blank" rel="noopener">
                                    <i class="fas fa-eye"></i> Prévisualiser
                                </a>
                                <?php if ($slug !== $active_template): ?>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="template" value="<?= htmlspecialchars($slug) ?>">
                                    <button type="submit" class="btn btn-primary btn-sm" name="set_active_template">Définir comme actif</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
