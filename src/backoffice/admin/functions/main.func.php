<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// ============================================================
// Lectures communes à plusieurs écrans
// ============================================================

function fetch_objects($sql, array $params = [])
{
    global $db;
    $req = $db->prepare($sql);
    $req->execute($params);
    return $req->fetchAll(PDO::FETCH_OBJ);
}

// Admin actuellement connecté (session déjà vérifiée par index.php).
function get_current_admin()
{
    return fetch_objects("SELECT id_admin, name, email FROM admin WHERE id_admin = :id", ['id' => $_SESSION['admin_id']])[0] ?? null;
}

// Sans logo_company (image en base, lourde) : seul le formulaire le lit.
function get_experiences()
{
    return fetch_objects(
        "SELECT id_job, company_name, job_title, start_date, end_date, description, history, pinned_top
         FROM experience
         ORDER BY (end_date IS NULL) DESC, pinned_top DESC, end_date DESC, start_date DESC"
    );
}

function get_educations()
{
    return fetch_objects("SELECT * FROM education ORDER BY end_date_class DESC, start_date_class DESC, id_class ASC");
}

// Une seule ligne vit dans `profile`.
function get_profile()
{
    return fetch_objects("SELECT * FROM profile LIMIT 1")[0] ?? null;
}

function get_groups_skills()
{
    return fetch_objects("SELECT * FROM skill_group ORDER BY order_group ASC, id_skill_group ASC");
}

function get_skills_by_group()
{
    return fetch_objects(
        "SELECT skills.*, skill_group.name_group, skill_group.order_group
         FROM skills
         JOIN skill_group ON skill_group.id_skill_group = skills.skill_id_group
         ORDER BY skill_group.order_group ASC, skill_group.id_skill_group ASC, skills.skill_level DESC, skills.skill_name ASC"
    );
}

function get_projects()
{
    return fetch_objects("SELECT * FROM projects ORDER BY sort_order ASC, id_project DESC");
}

function get_competencies()
{
    return fetch_objects("SELECT * FROM competencies ORDER BY sort_order ASC, id_competency ASC");
}

// ============================================================
// Adresses (slugs)
// ============================================================

function slugify($text)
{
    $text = preg_replace('/[^a-zA-Z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return strtolower($text) ?: 'item';
}

// Slug libre dans $table. Si l'élément existe déjà et garde le même nom, son
// adresse ne bouge pas : elle a pu être envoyée à quelqu'un.
function unique_slug($table, $pk, $name_column, $name, $ignore_id, $max)
{
    global $db;
    if ($ignore_id) {
        $current = fetch_objects("SELECT $name_column AS name, slug FROM $table WHERE $pk = :id", ['id' => $ignore_id])[0] ?? null;
        if ($current && $current->name === $name && $current->slug !== '') {
            return $current->slug;
        }
    }
    $base = rtrim(substr(slugify($name), 0, $max - 6), '-');
    $slug = $base;
    $i = 2;
    $req = $db->prepare("SELECT COUNT(*) FROM $table WHERE slug = :slug AND $pk != :ignore_id");
    while (true) {
        $req->execute(['slug' => $slug, 'ignore_id' => $ignore_id ?? 0]);
        if ((int) $req->fetchColumn() === 0) {
            return $slug;
        }
        $slug = $base . '-' . $i++;
    }
}

// ============================================================
// Versions du CV (cv_profiles / profile_items)
// ============================================================

function get_all_cv_profiles()
{
    return fetch_objects(
        "SELECT cv_profiles.*, (SELECT COUNT(*) FROM profile_items WHERE profile_id = id_profile) AS item_count
         FROM cv_profiles ORDER BY sort_order ASC, id_profile ASC"
    );
}

function unique_cv_profile_slug($name, $ignore_id = null)
{
    return unique_slug('cv_profiles', 'id_profile', 'name', $name, $ignore_id, 100);
}

function get_item_profile_ids($item_type, $item_id)
{
    return array_map('intval', array_column(
        fetch_objects("SELECT profile_id FROM profile_items WHERE item_type = :item_type AND item_id = :item_id", ['item_type' => $item_type, 'item_id' => $item_id]),
        'profile_id'
    ));
}

// Remplace toutes les associations d'un item par la liste fournie
// (delete-then-insert, plus simple qu'un diff pour un petit nombre de lignes).
function sync_item_profiles($item_type, $item_id, array $profile_ids)
{
    global $db;
    $db->prepare("DELETE FROM profile_items WHERE item_type = :item_type AND item_id = :item_id")
       ->execute(['item_type' => $item_type, 'item_id' => $item_id]);
    $ins = $db->prepare("INSERT INTO profile_items (profile_id, item_type, item_id) VALUES (:profile_id, :item_type, :item_id)");
    foreach ($profile_ids as $profile_id) {
        $ins->execute(['profile_id' => (int) $profile_id, 'item_type' => $item_type, 'item_id' => $item_id]);
    }
}

// ============================================================
// Compétences liées aux expériences
// ============================================================

function get_experience_skill_ids($id_job)
{
    return array_map('intval', array_column(fetch_objects("SELECT id_skill FROM experience_skills WHERE id_job = :id_job", ['id_job' => $id_job]), 'id_skill'));
}

// Même principe delete-then-insert que sync_item_profiles.
function sync_experience_skills($id_job, array $skill_ids)
{
    global $db;
    $db->prepare("DELETE FROM experience_skills WHERE id_job = :id_job")->execute(['id_job' => $id_job]);
    $ins = $db->prepare("INSERT INTO experience_skills (id_job, id_skill) VALUES (:id_job, :id_skill)");
    foreach ($skill_ids as $skill_id) {
        $ins->execute(['id_job' => $id_job, 'id_skill' => (int) $skill_id]);
    }
}

// ============================================================
// Enregistrement
// ============================================================

// Insère ou met à jour une ligne, renvoie son identifiant. Table et colonnes
// viennent toujours du code, jamais de la requête.
function save_row($table, $pk, $id, array $values)
{
    global $db;
    $columns = array_keys($values);
    if ($id) {
        $sql = "UPDATE $table SET " . implode(', ', array_map(fn($c) => "$c = :$c", $columns)) . " WHERE $pk = :pk_id";
        $values['pk_id'] = $id;
    } else {
        $sql = "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', array_map(fn($c) => ":$c", $columns)) . ")";
    }
    $db->prepare($sql)->execute($values);
    return $id ?: (int) $db->lastInsertId();
}

// Faux si l'élément a été supprimé depuis l'ouverture du formulaire : un
// UPDATE ne toucherait aucune ligne et serait annoncé comme réussi.
function can_save($table, $pk, $id)
{
    if (!$id || fetch_objects("SELECT 1 FROM $table WHERE $pk = :id", ['id' => $id])) {
        return true;
    }
    form_failed("Cet élément a été supprimé entre-temps : rien n'a été enregistré.");
    return false;
}

// Réglages du site (table site_settings), avec valeurs par défaut.
function get_settings(array $defaults)
{
    global $db;
    $req = $db->prepare("SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN (" . implode(',', array_fill(0, count($defaults), '?')) . ")");
    $req->execute(array_keys($defaults));
    return $req->fetchAll(PDO::FETCH_KEY_PAIR) + $defaults;
}

function save_settings(array $settings)
{
    global $db;
    $req = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (:key, :value)
                          ON DUPLICATE KEY UPDATE setting_value = :value2");
    foreach ($settings as $key => $value) {
        $req->execute(['key' => $key, 'value' => $value, 'value2' => $value]);
    }
}

// Message court qui survit à une seule redirection (post/redirect/get).
function flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash()
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
