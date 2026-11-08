<?php
$seo = get_seo_settings();
$profile = get_profile()[0] ?? null;
$default_title = ($profile->full_name ?? 'Your Name') . ' — CV';
?>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">SEO</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6">
                    <form method="post" id="seo-form">
                        <div class="mb-3">
                            <label class="form-label" for="seo_meta_description">Meta description (page d'accueil)</label>
                            <textarea class="form-control" id="seo_meta_description" name="seo_meta_description" rows="3" maxlength="300"><?= htmlspecialchars($seo['seo_meta_description']) ?></textarea>
                            <div class="form-text">Vide = retombe sur le titre du poste (Profile). ~155-160 caractères recommandés, Google tronque au-delà.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="seo_og_image">Image de partage (Open Graph)</label>
                            <input class="form-control" id="seo_og_image" name="seo_og_image" type="text" value="<?= htmlspecialchars($seo['seo_og_image']) ?>" placeholder="uploads/profile/xxx.jpg">
                            <div class="form-text">Vide = photo de profil actuelle. Chemin relatif au site (comme les autres images), ou URL complète.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="seo_twitter_handle">Compte Twitter/X</label>
                            <input class="form-control" id="seo_twitter_handle" name="seo_twitter_handle" type="text" value="<?= htmlspecialchars($seo['seo_twitter_handle']) ?>" placeholder="@your-account">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="seo_google_verification">Balise de vérification Google Search Console</label>
                            <input class="form-control" id="seo_google_verification" name="seo_google_verification" type="text" value="<?= htmlspecialchars($seo['seo_google_verification']) ?>" placeholder="contenu de la balise meta fourni par Google">
                            <div class="form-text">Depuis Search Console : méthode "balise HTML", coller uniquement la valeur de l'attribut content.</div>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="seo_robots_index" name="seo_robots_index" <?= $seo['seo_robots_index'] === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="seo_robots_index">Autoriser l'indexation par les moteurs de recherche</label>
                        </div>
                        <div class="form-text mb-3">Décocher pendant les tests pour empêcher tout le site d'être indexé (utile en préprod). À laisser coché en temps normal.</div>
                        <button type="submit" class="btn btn-primary" name="save_seo">Enregistrer</button>
                    </form>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Aperçu résultat de recherche</label>
                    <div class="p-3 border rounded" style="background:#fff; font-family: arial, sans-serif;">
                        <div style="color:#1a0dab; font-size:18px; line-height:1.3;" id="serp-title"><?= htmlspecialchars($default_title) ?></div>
                        <div style="color:#006621; font-size:14px;"><?= htmlspecialchars(CV_BASE_URL) ?></div>
                        <div style="color:#545454; font-size:13px; line-height:1.4;" id="serp-description"><?= htmlspecialchars($seo['seo_meta_description'] ?: ($profile->title ?? '')) ?></div>
                    </div>
                    <div class="form-text mt-2">Simulation approximative — le rendu réel dépend de Google.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('seo_meta_description').addEventListener('input', function (e) {
    document.getElementById('serp-description').textContent = e.target.value || <?= json_encode($profile->title ?? '') ?>;
});
</script>
