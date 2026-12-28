<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// Répertoire d'upload : sur le disque du docroot du site public,
// servi statiquement par nginx (le conteneur php monte les deux docroots).
define('PROJECTS_UPLOAD_DIR', __DIR__ . '/../../../site/uploads/projects/');

const PROJECT_CATEGORIES = ['Lab', 'Article', 'Project'];

// À appeler après upload_problem(), qui a vérifié que c'est bien une image.
// L'extension vient du contenu, pas du nom envoyé.
function save_uploaded_project_image()
{
    if (!has_upload('image')) {
        return null;
    }
    $info = getimagesize($_FILES['image']['tmp_name']);
    $filename = bin2hex(random_bytes(8)) . image_type_to_extension($info[2]);
    if (!is_dir(PROJECTS_UPLOAD_DIR)) {
        mkdir(PROJECTS_UPLOAD_DIR, 0755, true);
    }
    return move_uploaded_file($_FILES['image']['tmp_name'], PROJECTS_UPLOAD_DIR . $filename) ? 'uploads/projects/' . $filename : null;
}

if (isset($_POST['save_project'])) {
    $id_project = (int) post('id_project') ?: null;
    $values = [
        'title' => post('title'),
        'category' => post('category'),
        'excerpt' => post('excerpt'),
        'content' => post('content'),
        'external_url' => post('external_url'),
        'featured' => isset($_POST['featured']) ? 1 : 0,
        'sort_order' => (int) post('sort_order'),
        'published_at' => post('published_at') ?: null,
    ];

    if ($values['title'] === '' || $values['category'] === '') {
        form_failed('Le titre et la catégorie sont obligatoires.');
    } elseif ($problem = upload_problem('image', 'Image')) {
        form_failed($problem);
    } elseif (can_save('projects', 'id_project', $id_project)) {
        $image = save_uploaded_project_image();
        if (has_upload('image') && $image === null) {
            form_failed("L'image n'a pas pu être écrite sur le serveur : rien n'a été enregistré.");
            return;
        }
        $values['slug'] = unique_slug('projects', 'id_project', 'title', $values['title'], $id_project, 255);
        if ($image !== null) {
            $values['image'] = $image;
        }
        $id = save_row('projects', 'id_project', $id_project, $values);
        sync_item_profiles('project', $id, post_ids('profiles'));
        flash('success', $id_project ? 'Projet enregistré.' : 'Projet ajouté.');
        redirect_to('views_projects', ['id' => $id]);
    }
}
