<?php

// ============================================================
// Lecture
// ============================================================

function get_job_postings()
{
    global $db;
    return $db->query(
        "SELECT * FROM job_postings ORDER BY sort_order ASC, created_at DESC;"
    )->fetchAll(PDO::FETCH_OBJ);
}

function get_job_posting($id)
{
    global $db;
    $req = $db->prepare("SELECT * FROM job_postings WHERE id_posting = :id");
    $req->execute(['id' => $id]);
    $posting = $req->fetch(PDO::FETCH_OBJ);
    return $posting ?: null;
}

const JOB_STATUSES = [
    'to_apply' => 'À postuler',
    'applied' => 'Candidature envoyée',
    'interviewing' => 'Entretien',
    'offer' => 'Offre',
    'rejected' => 'Refusée',
    'withdrawn' => 'Abandonnée',
];

// Prochain statut "logique" pour le bouton -> sur une carte (parcours
// normal d'une candidature) ; refused/withdrawn/offer sont des sorties de
// pipeline, pas de "suivant" évident -> pas de bouton -> pour celles-ci.
const JOB_STATUS_NEXT = [
    'to_apply' => 'applied',
    'applied' => 'interviewing',
    'interviewing' => 'offer',
];

// ============================================================
// Matching mots-clés (déterministe, pas d'IA -> aucune dépendance externe)
// ============================================================

// Compare le texte d'une annonce à skills.skill_name. ~20% des skills en
// base sont au format "Nom (détails)" (ex: "Kubernetes (EKS, GKE, AKS,
// K3s)") -> une annonce qui dit juste "Kubernetes" ne matchait pas la
// chaîne complète. On teste donc aussi la partie avant la parenthèse en
// plus du nom complet (pas de split plus fin -> évite les faux positifs
// sur des fragments courts type "CI"). Retourne les skills trouvées,
// triées par niveau décroissant (même tri que get_skills() côté front).
function match_job_posting_skills($text)
{
    global $db;
    $all_skills = $db->query(
        "SELECT skills.*, skill_group.name_group, skill_group.order_group
         FROM skills
         JOIN skill_group ON skill_group.id_skill_group = skills.skill_id_group;"
    )->fetchAll(PDO::FETCH_OBJ);

    $haystack = mb_strtolower($text ?? '');
    $matched = [];
    foreach ($all_skills as $skill) {
        $full = mb_strtolower(trim($skill->skill_name ?? ''));
        if ($full === '') {
            continue;
        }
        $core = mb_strtolower(trim(preg_replace('/\s*\(.*$/', '', $skill->skill_name)));
        if (mb_strpos($haystack, $full) !== false || ($core !== '' && mb_strpos($haystack, $core) !== false)) {
            $matched[] = $skill;
        }
    }
    usort($matched, fn($a, $b) => $b->skill_level <=> $a->skill_level);
    return $matched;
}

function count_total_skills()
{
    global $db;
    return (int) $db->query("SELECT COUNT(*) FROM skills;")->fetchColumn();
}

// Liste des exigences telles que formulées dans l'annonce (pas limité aux
// compétences déjà en base, contrairement à match_job_posting_skills() ->
// sert à voir aussi ce qui MANQUE au profil, pas seulement ce qui matche).
// Heuristique FR+EN (Montréal étant bilingue), pas de NLP/IA : repère une
// section type "Requirements"/"Compétences requises" et en extrait les
// puces. Un texte copié-collé perd souvent le symbole de puce -> les
// lignes courtes sans puce explicite sont acceptées aussi, tant qu'on est
// dans la section repérée. Aucune section de ce type détectée -> tableau
// vide plutôt que du bruit non fiable.
function extract_required_skills($description)
{
    if (empty($description)) {
        return [];
    }
    $lines = preg_split('/\r\n|\r|\n/', $description);
    $header_pattern = '/\b(requirements?|qualifications?|required skills?|must[\s-]have|nice[\s-]to[\s-]have|what you.?ll (need|bring)|skills?\s*(and|&)\s*experience|profil recherch[ée]|comp[ée]tences\s*(requises|recherch[ée]es)?|exigences|ce que nous recherchons|vous\s*(ê|e)tes)\b.{0,25}:?\s*$/iu';
    $bullet_pattern = '/^\s*[-•*▪◦‣→]\s*(.+)$/u';
    $numbered_pattern = '/^\s*\d+[.)]\s*(.+)$/u';

    $collecting = false;
    $items = [];
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '') {
            continue;
        }

        if (!$collecting) {
            if (preg_match($header_pattern, $trimmed)) {
                $collecting = true;
            }
            continue;
        }

        // Nouvel en-tête de section (reconnu, ou ligne courte terminée par
        // ":") sans puce -> on arrête. Pas de simple test "tout en
        // majuscules" : ça confondait les acronymes courts (AWS, GCP...)
        // avec un en-tête et coupait la liste trop tôt.
        $looks_like_bullet = preg_match($bullet_pattern, $trimmed) || preg_match($numbered_pattern, $trimmed);
        if (!$looks_like_bullet && mb_strlen($trimmed) < 60
            && (preg_match($header_pattern, $trimmed) || str_ends_with($trimmed, ':'))) {
            break;
        }

        if (preg_match($bullet_pattern, $trimmed, $m) || preg_match($numbered_pattern, $trimmed, $m)) {
            $items[] = trim($m[1]);
        } elseif (mb_strlen($trimmed) < 200) {
            $items[] = $trimmed;
        } else {
            // Ligne longue type paragraphe -> fin de la liste de puces.
            break;
        }

        if (count($items) >= 25) {
            break;
        }
    }
    return $items;
}

// Remonte les expériences qui ont le plus de skills en commun avec la
// liste matchée (table experience_skills, déjà utilisée côté front par
// get_experience_skills()) -> sert de base de suggestion pour le CV ciblé.
function suggest_experiences_for_skills(array $matched_skill_ids)
{
    global $db;
    if (empty($matched_skill_ids)) {
        return [];
    }
    $placeholders = implode(',', array_fill(0, count($matched_skill_ids), '?'));
    $req = $db->prepare(
        "SELECT e.*, COUNT(es.id_skill) AS match_count
         FROM experience e
         JOIN experience_skills es ON es.id_job = e.id_job
         WHERE es.id_skill IN ($placeholders)
         GROUP BY e.id_job
         ORDER BY match_count DESC, (e.end_date IS NULL) DESC, e.end_date DESC;"
    );
    $req->execute($matched_skill_ids);
    return $req->fetchAll(PDO::FETCH_OBJ);
}

// ============================================================
// Génération du CV ciblé (réutilise cv_profiles/profile_items, même
// mécanisme que bo > CV Profiles -> affinable ensuite via les cases à
// cocher déjà présentes sur chaque formulaire expérience/formation/
// skill/projet, aucune nouvelle UI de sélection à construire).
// ============================================================

function create_tailored_cv_profile($posting_id)
{
    global $db;
    $posting = get_job_posting($posting_id);
    if (!$posting) {
        return null;
    }

    $matched = match_job_posting_skills($posting->title . ' ' . $posting->description);
    $matched_skill_ids = array_map(fn($s) => (int) $s->id_skill, $matched);
    $suggested_experiences = suggest_experiences_for_skills($matched_skill_ids);

    $name = 'Candidature — ' . $posting->company;
    $slug = unique_cv_profile_slug($name);

    $req = $db->prepare(
        "INSERT INTO cv_profiles (name, slug, enabled, show_in_switcher, sort_order) VALUES (:name, :slug, 1, 0, 0)"
    );
    $req->execute(['name' => $name, 'slug' => $slug]);
    $cv_profile_id = (int) $db->lastInsertId();

    $items = [];
    foreach ($matched_skill_ids as $id) {
        $items[] = ['skill', $id];
    }
    foreach (get_educations() as $edu) {
        $items[] = ['education', $edu->id_class];
    }
    // Top 5 expériences les plus pertinentes : point de départ raisonnable,
    // ajustable ensuite via bo > CV Profiles / cases à cocher existantes.
    foreach (array_slice($suggested_experiences, 0, 5) as $exp) {
        $items[] = ['experience', $exp->id_job];
    }

    if (!empty($items)) {
        $ins = $db->prepare(
            "INSERT INTO profile_items (profile_id, item_type, item_id) VALUES (:profile_id, :item_type, :item_id)"
        );
        foreach ($items as [$type, $id]) {
            $ins->execute(['profile_id' => $cv_profile_id, 'item_type' => $type, 'item_id' => $id]);
        }
    }

    $db->prepare("UPDATE job_postings SET cv_profile_id = :cv_profile_id WHERE id_posting = :id")
       ->execute(['cv_profile_id' => $cv_profile_id, 'id' => $posting_id]);

    return $cv_profile_id;
}

// ============================================================
// Écriture
// ============================================================

if (isset($_POST['save_job_posting'])) {
    $id_posting = !empty($_POST['id_posting']) ? (int) $_POST['id_posting'] : null;
    $title = trim($_POST['title'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $source = trim($_POST['source'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $found_at = !empty($_POST['found_at']) ? $_POST['found_at'] : date('Y-m-d');
    $applied_at = !empty($_POST['applied_at']) ? $_POST['applied_at'] : null;
    $deadline = !empty($_POST['deadline']) ? $_POST['deadline'] : null;

    if (empty($title) || empty($company)) {
        flash('error', 'Le titre et l\'entreprise sont obligatoires.');
    } else {
        global $db;
        $p = [
            'title' => $title, 'company' => $company, 'url' => $url,
            'source' => $source, 'location' => $location, 'description' => $description,
            'notes' => $notes, 'found_at' => $found_at, 'applied_at' => $applied_at,
            'deadline' => $deadline,
        ];
        if ($id_posting) {
            $p['id'] = $id_posting;
            $sql = "UPDATE job_postings SET title = :title, company = :company, url = :url,
                    source = :source, location = :location, description = :description,
                    notes = :notes, found_at = :found_at, applied_at = :applied_at,
                    deadline = :deadline WHERE id_posting = :id";
        } else {
            $sql = "INSERT INTO job_postings (title, company, url, source, location, description, notes, found_at, applied_at, deadline)
                    VALUES (:title, :company, :url, :source, :location, :description, :notes, :found_at, :applied_at, :deadline)";
        }
        $db->prepare($sql)->execute($p);
        flash('success', $id_posting ? 'Annonce mise à jour.' : 'Annonce ajoutée.');
    }
    header('Location: index.php?page=views_job_board');
    exit;
}

if (isset($_POST['delete_job_posting'])) {
    global $db;
    $db->prepare("DELETE FROM job_postings WHERE id_posting = :id")
       ->execute(['id' => (int) $_POST['id_posting']]);
    flash('success', 'Annonce supprimée.');
    header('Location: index.php?page=views_job_board');
    exit;
}

if (isset($_POST['update_job_status'])) {
    global $db;
    $id = (int) $_POST['id_posting'];
    $status = $_POST['status'] ?? '';
    if (array_key_exists($status, JOB_STATUSES)) {
        $applied_at_sql = $status === 'applied' ? ", applied_at = COALESCE(applied_at, CURDATE())" : "";
        $db->prepare("UPDATE job_postings SET status = :status $applied_at_sql WHERE id_posting = :id")
           ->execute(['status' => $status, 'id' => $id]);
        flash('success', 'Statut mis à jour.');
    }
    header('Location: index.php?page=views_job_board');
    exit;
}

if (isset($_POST['generate_cv_profile'])) {
    $id_posting = (int) $_POST['id_posting'];
    $cv_profile_id = create_tailored_cv_profile($id_posting);
    if ($cv_profile_id) {
        flash('success', 'CV ciblé généré. Affine-le depuis CV Profiles si besoin.');
    } else {
        flash('error', 'Impossible de générer le CV ciblé.');
    }
    header('Location: index.php?page=views_job_board&id=' . $id_posting);
    exit;
}
