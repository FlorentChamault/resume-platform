<?php $colors = get_site_colors(); ?>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Couleurs du CV</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-3">
                    <form method="post" id="colors-form">
                        <div class="mb-3">
                            <label class="form-label" for="color_accent">Accent (liens, titres, tags)</label>
                            <input class="form-control form-control-color w-100" id="color_accent" name="color_accent" type="color" value="<?= htmlspecialchars($colors['color_accent']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="color_dark">Texte / fond foncé (boutons, rubans)</label>
                            <input class="form-control form-control-color w-100" id="color_dark" name="color_dark" type="color" value="<?= htmlspecialchars($colors['color_dark']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="color_bg">Fond sombre (Skills, Hero...)</label>
                            <input class="form-control form-control-color w-100" id="color_bg" name="color_bg" type="color" value="<?= htmlspecialchars($colors['color_bg']) ?>">
                        </div>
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
    var inputs = {
        accent: document.getElementById('color_accent'),
        dark: document.getElementById('color_dark'),
        bg: document.getElementById('color_bg')
    };
    var initial = {
        accent: inputs.accent.value,
        dark: inputs.dark.value,
        bg: inputs.bg.value
    };

    function sendPreview() {
        frame.contentWindow.postMessage({
            type: 'cv-color-preview',
            colors: {
                accent: inputs.accent.value,
                dark: inputs.dark.value,
                bg: inputs.bg.value
            }
        }, <?= json_encode(CV_BASE_URL) ?>);
    }

    Object.values(inputs).forEach(function (input) {
        input.addEventListener('input', sendPreview);
    });

    // Renvoie les couleurs courantes dès que l'iframe (re)charge, sinon un
    // rechargement (navigation interne dans la preview) repart des
    // couleurs enregistrées et perd l'aperçu en cours.
    frame.addEventListener('load', sendPreview);

    document.getElementById('reset-preview').addEventListener('click', function () {
        inputs.accent.value = initial.accent;
        inputs.dark.value = initial.dark;
        inputs.bg.value = initial.bg;
        sendPreview();
    });
})();
</script>
