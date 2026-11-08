<?php $profile = get_profile()[0] ?? null; ?>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Profile</h6>
        </div>
        <div class="card-body">
            <?php if ($profile): ?>
            <form method="post" enctype="multipart/form-data">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="full_name">Nom &amp; Prénom</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->full_name ?? '') ?>" id="full_name" name="full_name" type="text">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="born_date">Date de naissance</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->born_date ?? '') ?>" id="born_date" name="born_date" type="date">
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <div class="col-auto">
                        <img src="<?= CV_BASE_URL ?>/<?= htmlspecialchars($profile->photo ?: 'images/profile-pic.jpg') ?>" width="80" height="80" class="rounded-circle" style="object-fit: cover;" alt="Photo actuelle">
                    </div>
                    <div class="col">
                        <label class="form-label" for="photo">Photo de profil</label>
                        <input class="form-control" id="photo" name="photo" type="file" accept="image/*">
                        <div class="form-text" id="photo-help">Laisser vide pour garder la photo actuelle. Redimensionnée automatiquement avant l'envoi.</div>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <div class="col-auto">
                        <?php if (!empty($profile->hero_photo)): ?>
                        <img src="<?= CV_BASE_URL ?>/<?= htmlspecialchars($profile->hero_photo) ?>" width="120" height="80" style="object-fit: cover; border-radius: 4px;" alt="Photo de fond actuelle">
                        <?php else: ?>
                        <div class="text-muted small border rounded d-flex align-items-center justify-content-center" style="width:120px; height:80px;">Défaut</div>
                        <?php endif; ?>
                    </div>
                    <div class="col">
                        <label class="form-label" for="hero_photo">Photo de fond (section Hero)</label>
                        <input class="form-control" id="hero_photo" name="hero_photo" type="file" accept="image/*">
                        <div class="form-text" id="hero_photo-help">Fond de la 1ère section du CV (templates Kards et Freemo uniquement). Laisser vide pour garder la photo actuelle.</div>
                        <?php if (!empty($profile->hero_photo)): ?>
                        <div class="form-check mt-1">
                            <input class="form-check-input" type="checkbox" id="remove_hero_photo" name="remove_hero_photo" value="1">
                            <label class="form-check-label" for="remove_hero_photo">Retirer la photo (revenir au fond par défaut du template)</label>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label" for="title">Job title 1</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->title ?? '') ?>" id="title" name="title" type="text">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="title2">Job title 2</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->title2 ?? '') ?>" id="title2" name="title2" type="text">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="title3">Job title 3</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->title3 ?? '') ?>" id="title3" name="title3" type="text">
                    </div>
                </div>

                <hr class="my-4">

                <div class="row mb-3">
                    <div class="col-12">
                        <label class="form-label" for="introduction">Introduction</label>
                        <textarea class="form-control" rows="6" id="introduction" name="introduction"><?= htmlspecialchars(trim($profile->introduction ?? '')) ?></textarea>
                        <div class="form-text">Le HTML basique (ex: &lt;br&gt; pour un saut de ligne) est affiché tel quel sur le site.</div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <label class="form-label" for="p_description">Profile description</label>
                        <textarea class="form-control" rows="4" id="p_description" name="p_description"><?= htmlspecialchars(trim($profile->p_description ?? '')) ?></textarea>
                        <div class="form-text">Le HTML basique (ex: &lt;br&gt; pour un saut de ligne) est affiché tel quel sur le site.</div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <label class="form-label" for="news">News</label>
                        <textarea class="form-control" rows="2" id="news" name="news"><?= htmlspecialchars(trim($profile->news ?? '')) ?></textarea>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->email ?? '') ?>" id="email" name="email" type="email">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Téléphone</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->phone ?? '') ?>" id="phone" name="phone" type="text">
                    </div>
                </div>

                <hr class="my-4">

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label" for="social_network1">LinkedIn</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->social_network1 ?? '') ?>" id="social_network1" name="social_network1" type="text">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="social_network2">Instagram</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->social_network2 ?? '') ?>" id="social_network2" name="social_network2" type="text">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="social_network3">Autre</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->social_network3 ?? '') ?>" id="social_network3" name="social_network3" type="text">
                    </div>
                </div>

                <button class="btn btn-primary btn-lg" name="update_profile" type="submit">Update</button>
            </form>
            <?php else: ?>
            <p class="text-muted">Aucun profil en base.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Une vraie photo (souvent 3-15 Mo, dimensions énormes) dépasse la limite
// par défaut du proxy en amont bien avant PHP -> on la redimensionne côté
// navigateur (max 1000px, réencodée en JPEG) avant l'envoi. Ça retire au
// passage les métadonnées EXIF/GPS de la photo d'origine.
(function () {
    function resizeImageFile(file, maxDim, quality) {
        return new Promise(function (resolve, reject) {
            var img = new Image();
            var url = URL.createObjectURL(file);
            img.onload = function () {
                URL.revokeObjectURL(url);
                var scale = Math.min(1, maxDim / Math.max(img.width, img.height));
                var w = Math.round(img.width * scale);
                var h = Math.round(img.height * scale);
                var canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                canvas.toBlob(function (blob) {
                    if (!blob) { reject(new Error('resize failed')); return; }
                    resolve(blob);
                }, 'image/jpeg', quality);
            };
            img.onerror = reject;
            img.src = url;
        });
    }

    function wireResize(inputId, helpId, filename, maxDim) {
        var input = document.getElementById(inputId);
        var help = document.getElementById(helpId);
        if (!input) return;

        input.addEventListener('change', function () {
            var file = input.files[0];
            if (!file) return;

            help.textContent = 'Redimensionnement en cours...';
            resizeImageFile(file, maxDim, 0.85).then(function (blob) {
                var resized = new File([blob], filename, { type: 'image/jpeg' });
                var dt = new DataTransfer();
                dt.items.add(resized);
                input.files = dt.files;
                help.textContent = 'Prêt à l\'envoi (' + Math.round(blob.size / 1024) + ' Ko, redimensionnée).';
            }).catch(function () {
                help.textContent = 'Redimensionnement impossible, envoi du fichier original (peut échouer si trop volumineux).';
            });
        });
    }

    wireResize('photo', 'photo-help', 'profile.jpg', 1000);
    wireResize('hero_photo', 'hero_photo-help', 'hero.jpg', 1920);
})();
</script>
