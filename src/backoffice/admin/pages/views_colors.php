<?php
$colors = get_site_colors();

// key => [clé JS pour le payload postMessage, libellé, description]
$fields = [
    'Accent' => [
        'color_accent' => ['accent', 'Accent', 'Liens, tags, titres de poste'],
        'color_accent_hover' => ['accentHover', 'Accent (survol)', 'États hover/actifs'],
    ],
    'Textes' => [
        'color_dark' => ['dark', 'Texte foncé', 'Titres, boutons, rubans'],
        'color_muted' => ['muted', 'Texte secondaire', 'Dates, sous-titres, texte discret'],
        'color_light' => ['light', 'Texte clair', 'Texte sur fond foncé'],
    ],
    'Fonds' => [
        'color_bg' => ['bg', 'Fond sombre', 'Body, Hero, Skills'],
        'color_bg_light' => ['bgLight', 'Fond clair (sections grises)', 'Changelog'],
    ],
    'Détails' => [
        'color_border' => ['border', 'Bordures', 'Séparateurs discrets'],
    ],
];
?>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Couleurs du CV</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-3">
                    <form method="post" id="colors-form">
                        <?php foreach ($fields as $group_label => $group_fields): ?>
                        <div class="mb-3">
                            <div class="text-uppercase text-muted small fw-bold mb-2"><?= htmlspecialchars($group_label) ?></div>
                            <?php foreach ($group_fields as $key => [$js_key, $label, $desc]): ?>
                            <div class="mb-3 d-flex align-items-center gap-2">
                                <input class="form-control form-control-color flex-shrink-0" style="width: 3.2rem;" id="<?= $key ?>" name="<?= $key ?>" type="color" value="<?= htmlspecialchars($colors[$key]) ?>" data-js-key="<?= $js_key ?>">
                                <div>
                                    <label class="form-label mb-0 d-block" for="<?= $key ?>"><?= htmlspecialchars($label) ?></label>
                                    <div class="form-text lh-1"><?= htmlspecialchars($desc) ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endforeach; ?>
                        <div class="form-text mb-3">L'aperçu à droite se met à jour immédiatement. Rien n'est appliqué au vrai site tant que tu n'as pas cliqué sur Enregistrer.</div>
                        <button type="submit" class="btn btn-primary" name="save_colors">Enregistrer</button>
                        <button type="button" class="btn btn-outline-secondary" id="reset-preview">Annuler l'aperçu</button>
                    </form>
                </div>
                <div class="col-lg-9">
                    <iframe id="cv-preview" src="<?= CV_BASE_URL ?>/?admin_preview=1" style="width:100%; height:80vh; border:1px solid #ddd; border-radius:6px;"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var frame = document.getElementById('cv-preview');
    var inputs = Array.prototype.slice.call(document.querySelectorAll('#colors-form input[type="color"]'));
    var initial = {};
    inputs.forEach(function (input) { initial[input.id] = input.value; });

    function sendPreview() {
        var colors = {};
        inputs.forEach(function (input) { colors[input.dataset.jsKey] = input.value; });
        frame.contentWindow.postMessage({ type: 'cv-color-preview', colors: colors }, <?= json_encode(CV_BASE_URL) ?>);
    }

    inputs.forEach(function (input) {
        input.addEventListener('input', sendPreview);
    });

    // Renvoie les couleurs courantes dès que l'iframe (re)charge, sinon un
    // rechargement (navigation interne dans la preview) repart des
    // couleurs enregistrées et perd l'aperçu en cours.
    frame.addEventListener('load', sendPreview);

    document.getElementById('reset-preview').addEventListener('click', function () {
        inputs.forEach(function (input) { input.value = initial[input.id]; });
        sendPreview();
    });
})();
</script>
