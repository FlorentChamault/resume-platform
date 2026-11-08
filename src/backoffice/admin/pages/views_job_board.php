<?php
$selected_id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$selected_posting = $selected_id ? get_job_posting($selected_id) : null;

// Bookmarklet : POST reçu par quick_add_job.php, stocké en session, on
// l'injecte ici dans la modale d'ajout puis on vide la session (lecture
// unique, comme un flash message).
$quick_add = $_SESSION['quick_add_job'] ?? null;
unset($_SESSION['quick_add_job']);

$bookmarklet_js = 'javascript:(function(){var f=document.createElement("form");'
    . 'f.method="POST";f.target="_blank";'
    . 'f.action="' . rtrim(BO_BASE_URL, '/') . '/quick_add_job.php";'
    . 'function a(n,v){var i=document.createElement("input");i.type="hidden";i.name=n;i.value=v;f.appendChild(i);}'
    . 'a("url",location.href);a("title",document.title);a("text",document.body.innerText.slice(0,20000));'
    . 'document.body.appendChild(f);f.submit();f.remove();'
    . '})();';
?>

<?php if ($selected_posting): ?>
<div class="col-xl-9 col-lg-11">
    <a href="index.php?page=views_job_board" class="d-inline-block mb-3">&larr; Retour au board</a>

    <?php
        $matched = match_job_posting_skills($selected_posting->title . ' ' . $selected_posting->description);
        $matched_by_group = [];
        foreach ($matched as $skill) {
            $matched_by_group[$skill->name_group][] = $skill;
        }
        $matched_names = array_map(fn($s) => mb_strtolower($s->skill_name), $matched);
        $required = extract_required_skills($selected_posting->description);
        $matched_ids = array_map(fn($s) => (int) $s->id_skill, $matched);
        $suggested = suggest_experiences_for_skills($matched_ids);
        $total_skills = count_total_skills();
        $linked_cv_profile = null;
        if (!empty($selected_posting->cv_profile_id)) {
            foreach (get_all_cv_profiles() as $p) {
                if ($p->id_profile == $selected_posting->cv_profile_id) { $linked_cv_profile = $p; break; }
            }
        }
    ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary"><?= htmlspecialchars($selected_posting->title) ?> — <?= htmlspecialchars($selected_posting->company) ?></h6>
            <span class="badge bg-info"><?= count($matched) ?>/<?= $total_skills ?> compétences détectées</span>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-8">
                    <p class="mb-1 text-muted small">
                        <?= htmlspecialchars($selected_posting->location ?: '') ?>
                        <?php if (!empty($selected_posting->source)): ?> &middot; <?= htmlspecialchars($selected_posting->source) ?><?php endif; ?>
                        <?php if (!empty($selected_posting->url)): ?> &middot; <a href="<?= htmlspecialchars($selected_posting->url) ?>" target="_blank" rel="noopener">Voir l'annonce &rarr;</a><?php endif; ?>
                    </p>
                    <p class="mb-0">
                        <span class="badge bg-secondary">Repérée : <?= htmlspecialchars($selected_posting->found_at ?? '—') ?></span>
                        <?php if (!empty($selected_posting->applied_at)): ?><span class="badge bg-secondary">Postulée : <?= htmlspecialchars($selected_posting->applied_at) ?></span><?php endif; ?>
                        <?php if (!empty($selected_posting->deadline)): ?><span class="badge bg-warning text-dark">Échéance : <?= htmlspecialchars($selected_posting->deadline) ?></span><?php endif; ?>
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <form method="post" class="d-inline">
                        <input type="hidden" name="id_posting" value="<?= $selected_posting->id_posting ?>">
                        <select class="form-select form-select-sm d-inline-block" style="width:auto;" name="status" onchange="this.form.submit()">
                            <?php foreach (JOB_STATUSES as $key => $label): ?>
                            <option value="<?= $key ?>" <?= $selected_posting->status === $key ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="update_job_status" class="visually-hidden">Mettre à jour</button>
                    </form>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-7">
                    <h6>Description</h6>
                    <p style="white-space: pre-wrap;"><?= htmlspecialchars($selected_posting->description ?: '(aucune description)') ?></p>

                    <?php if (!empty($selected_posting->notes)): ?>
                    <h6>Notes</h6>
                    <p style="white-space: pre-wrap;"><?= htmlspecialchars($selected_posting->notes) ?></p>
                    <?php endif; ?>
                </div>
                <div class="col-md-5">
                    <h6>Compétences requises par l'annonce</h6>
                    <?php if (empty($required)): ?>
                    <p class="text-muted small">Aucune section "Requirements" / "Compétences requises" détectée dans le texte collé — vérifie la description ci-contre.</p>
                    <?php else: ?>
                    <ul class="small">
                        <?php foreach ($required as $line): ?>
                        <?php
                            $line_lower = mb_strtolower($line);
                            $is_matched = false;
                            foreach ($matched_names as $name) {
                                if (mb_strpos($line_lower, $name) !== false) { $is_matched = true; break; }
                            }
                        ?>
                        <li class="<?= $is_matched ? 'text-success' : '' ?>">
                            <?= $is_matched ? '<i class="fas fa-check"></i> ' : '' ?><?= htmlspecialchars($line) ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="form-text">En vert : déjà présent dans ton profil (voir ci-dessous).</div>
                    <?php endif; ?>

                    <h6 class="mt-3">Compétences de ton profil qui matchent</h6>
                    <?php if (empty($matched_by_group)): ?>
                    <p class="text-muted small">Aucune compétence de ton profil détectée dans le texte de l'annonce.</p>
                    <?php else: ?>
                    <?php foreach ($matched_by_group as $group_name => $group_skills): ?>
                    <p class="mb-1"><strong class="small text-muted text-uppercase"><?= htmlspecialchars($group_name) ?></strong><br>
                        <?= htmlspecialchars(implode(', ', array_map(fn($s) => $s->skill_name, $group_skills))) ?>
                    </p>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if (!empty($suggested)): ?>
                    <h6 class="mt-3">Expériences suggérées</h6>
                    <ul class="small mb-0">
                        <?php foreach (array_slice($suggested, 0, 6) as $exp): ?>
                        <li><?= htmlspecialchars($exp->job_title) ?> — <?= htmlspecialchars($exp->company_name) ?> (<?= $exp->match_count ?> skill<?= $exp->match_count > 1 ? 's' : '' ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>

                    <hr>
                    <?php if ($linked_cv_profile): ?>
                    <p class="mb-2"><strong>CV ciblé :</strong> <?= htmlspecialchars($linked_cv_profile->name) ?></p>
                    <a class="btn btn-sm btn-outline-primary" href="<?= CV_BASE_URL ?>/?profile=<?= htmlspecialchars($linked_cv_profile->slug) ?>" target="_blank">Prévisualiser</a>
                    <a class="btn btn-sm btn-outline-primary" href="<?= CV_BASE_URL ?>/export.php?profile=<?= htmlspecialchars($linked_cv_profile->slug) ?>" target="_blank">Télécharger le PDF</a>
                    <a class="btn btn-sm btn-outline-secondary" href="index.php?page=views_cv_profiles">Affiner ce profil</a>
                    <?php else: ?>
                    <form method="post">
                        <input type="hidden" name="id_posting" value="<?= $selected_posting->id_posting ?>">
                        <button type="submit" name="generate_cv_profile" class="btn btn-primary btn-sm">Générer un CV ciblé</button>
                    </form>
                    <div class="form-text">Compétences détectées + formation + les 5 expériences les plus pertinentes. Affinable ensuite via CV Profiles.</div>
                    <?php endif; ?>
                </div>
            </div>

            <hr>
            <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPosting<?= $selected_posting->id_posting ?>">Modifier</button>
            <form method="post" class="d-inline" onsubmit="return confirm('Supprimer cette annonce ?');">
                <input type="hidden" name="id_posting" value="<?= $selected_posting->id_posting ?>">
                <button type="submit" name="delete_job_posting" class="btn btn-outline-danger btn-sm">Supprimer</button>
            </form>
        </div>
    </div>
</div>
<?php
$item = $selected_posting;
$modal_id = 'editPosting' . $selected_posting->id_posting;
include '_job_posting_form.php';
?>

<?php else: ?>

<div class="col-xl-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="m-0">Job Board</h4>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPosting">+ Ajouter une offre</button>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-2" role="button" data-bs-toggle="collapse" data-bs-target="#bookmarkletHelp">
            <i class="fas fa-bookmark"></i> Capturer une annonce en 1 clic (LinkedIn, Indeed, Google Jobs...) — cliquer pour déplier
        </div>
        <div class="collapse" id="bookmarkletHelp">
            <div class="card-body">
                <p class="small">Depuis n'importe quelle annonce (LinkedIn, Indeed, Google Jobs...), un clic sur ce bouton ouvre ce Job Board avec le titre de la page et son texte visible pré-remplis dans le formulaire d'ajout — il ne reste qu'à trier/compléter (entreprise, lieu...) avant d'enregistrer. Reste connecté au bo dans un onglet avant de capturer, sinon la capture est perdue.</p>

                <p class="fw-bold mb-1">Sur ordinateur</p>
                <p class="small">Glisse ce bouton dans ta barre de favoris :</p>
                <a href="<?= htmlspecialchars($bookmarklet_js) ?>" class="btn btn-secondary mb-3" onclick="alert('Glisse ce bouton dans ta barre de favoris plutôt que de cliquer dessus ici.'); return false;">★ + Ajouter au Job Board</a>

                <p class="fw-bold mb-1">Sur iPad / iPhone (Safari)</p>
                <p class="small">Safari refuse d'ajouter ce bouton directement aux favoris ("pas autorisé"). Il faut passer par un favori existant :</p>
                <ol class="small">
                    <li>Ajoute n'importe quelle page aux favoris (icône <i class="fas fa-share"></i> Partager &rarr; Ajouter aux favoris).</li>
                    <li>Ouvre tes favoris &rarr; <strong>Modifier</strong> &rarr; sélectionne celui que tu viens de créer.</li>
                    <li>Dans le champ <strong>Adresse</strong>, efface tout et colle le code ci-dessous (bouton Copier).</li>
                    <li>Renomme-le si besoin en "+ Ajouter au Job Board", enregistre.</li>
                    <li>Depuis une annonce, ouvre tes favoris et tape dessus pour capturer.</li>
                </ol>
                <div class="input-group mb-2" style="max-width: 500px;">
                    <input type="text" class="form-control form-control-sm" id="bookmarkletCode" value="<?= htmlspecialchars($bookmarklet_js) ?>" readonly onclick="this.select();">
                    <button class="btn btn-outline-secondary btn-sm" type="button" id="copyBookmarkletBtn">Copier</button>
                </div>
                <script>
                document.getElementById('copyBookmarkletBtn').addEventListener('click', function () {
                    var input = document.getElementById('bookmarkletCode');
                    var btn = this;
                    function done() { btn.textContent = 'Copié !'; setTimeout(function () { btn.textContent = 'Copier'; }, 1500); }
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(input.value).then(done).catch(function () {
                            input.select();
                            document.execCommand('copy');
                            done();
                        });
                    } else {
                        input.select();
                        document.execCommand('copy');
                        done();
                    }
                });
                </script>
            </div>
        </div>
    </div>

    <?php $postings = get_job_postings(); ?>
    <div class="row">
        <?php foreach (JOB_STATUSES as $status_key => $status_label): ?>
        <?php $column = array_values(array_filter($postings, fn($p) => $p->status === $status_key)); ?>
        <div class="col board-column mb-3">
            <h6 class="text-uppercase text-muted small"><?= htmlspecialchars($status_label) ?> <span class="badge bg-light text-dark"><?= count($column) ?></span></h6>
            <?php foreach ($column as $posting): ?>
            <?php
                $m = match_job_posting_skills($posting->title . ' ' . $posting->description);
                $next_status = JOB_STATUS_NEXT[$posting->status] ?? null;
            ?>
            <div class="card mb-2 shadow-sm">
                <div class="card-body p-2">
                    <a href="index.php?page=views_job_board&id=<?= $posting->id_posting ?>" class="d-block fw-bold small text-decoration-none"><?= htmlspecialchars($posting->title) ?></a>
                    <div class="small text-muted"><?= htmlspecialchars($posting->company) ?></div>
                    <span class="badge bg-info mt-1"><?= count($m) ?>/<?= count_total_skills() ?></span>
                    <?php if ($next_status): ?>
                    <form method="post" class="d-inline float-end">
                        <input type="hidden" name="id_posting" value="<?= $posting->id_posting ?>">
                        <input type="hidden" name="status" value="<?= $next_status ?>">
                        <button type="submit" name="update_job_status" class="btn btn-sm btn-outline-success py-0 px-1" title="Avancer : <?= htmlspecialchars(JOB_STATUSES[$next_status]) ?>">&rarr;</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php $item = null; $modal_id = 'addPosting'; include '_job_posting_form.php'; ?>

<?php if ($quick_add): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('title_addPosting').value = <?= json_encode($quick_add['title'] ?? '') ?>;
    document.getElementById('url_addPosting').value = <?= json_encode($quick_add['url'] ?? '') ?>;
    document.getElementById('description_addPosting').value = <?= json_encode($quick_add['text'] ?? '') ?>;
    new bootstrap.Modal(document.getElementById('addPosting')).show();
});
</script>
<?php endif; ?>

<style>
.board-column { min-width: 240px; }
</style>

<?php endif; ?>
