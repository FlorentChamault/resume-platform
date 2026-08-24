<?php

// Répertoire d'upload : sur le disque du docroot cv.example.com,
// servi statiquement par nginx (le conteneur php monte les deux docroots).
define('PROJECTS_UPLOAD_DIR', __DIR__ . '/../../../cv.example.com/uploads/projects/');

function unique_project_slug($title, $ignore_id = null)
{
    global $db;
    $base = slugify($title);
    $slug = $base;
    $i = 2;
    $req = $db->prepare("SELECT COUNT(*) FROM projects WHERE slug = :slug AND id_project != :ignore_id");
    while (true) {
        $req->execute(['slug' => $slug, 'ignore_id' => $ignore_id ?? 0]);
        if ((int) $req->fetchColumn() === 0) {
            return $slug;
        }
        $slug = $base . '-' . $i++;
    }
}

function save_uploaded_project_image()
{
    if (empty($_FILES['image']['name'])) {
        return null;
    }
    if (!is_dir(PROJECTS_UPLOAD_DIR)) {
        mkdir(PROJECTS_UPLOAD_DIR, 0755, true);
    }
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        return null;
    }
    $filename = bin2hex(random_bytes(8)) . '.' . $ext;
    move_uploaded_file($_FILES['image']['tmp_name'], PROJECTS_UPLOAD_DIR . $filename);
    return 'uploads/projects/' . $filename;
}

if (isset($_POST['save_project'])) {
    $id_project = !empty($_POST['id_project']) ? (int) $_POST['id_project'] : null;
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $external_url = trim($_POST['external_url'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $sort_order = (int) ($_POST['sort_order'] ?? 0);
    $published_at = !empty($_POST['published_at']) ? $_POST['published_at'] : null;

    $errors = [];
    if (empty($title) || empty($category)) {
        $errors[] = 'Titre et catégorie sont obligatoires.';
    }

    if (empty($errors)) {
        $image = save_uploaded_project_image();
        global $db;
        $slug = unique_project_slug($title, $id_project);
        $p = [
            'title' => $title,
            'slug' => $slug,
            'category' => $category,
            'excerpt' => $excerpt,
            'content' => $content,
            'external_url' => $external_url,
            'featured' => $featured,
            'sort_order' => $sort_order,
            'published_at' => $published_at,
        ];

        if ($id_project) {
            $p['id_project'] = $id_project;
            $sql = "UPDATE projects SET title = :title, slug = :slug, category = :category,
                    excerpt = :excerpt, content = :content, external_url = :external_url,
                    featured = :featured, sort_order = :sort_order, published_at = :published_at"
                    . ($image !== null ? ', image = :image' : '') . "
                    WHERE id_project = :id_project";
        } else {
            $sql = "INSERT INTO projects (title, slug, category, excerpt, content, image, external_url, featured, sort_order, published_at)
                    VALUES (:title, :slug, :category, :excerpt, :content, :image, :external_url, :featured, :sort_order, :published_at)";
        }
        if ($image !== null || !$id_project) {
            $p['image'] = $image;
        }

        $req = $db->prepare($sql);
        $req->execute($p);

        $is_update = (bool) $id_project;
        $id_project = $id_project ?: (int) $db->lastInsertId();
        sync_item_profiles('project', $id_project, $_POST['profiles'] ?? []);

        flash('success', $is_update ? 'Projet mis à jour.' : 'Projet ajouté.');
        header('Location: index.php?page=views_projects');
        exit;
    } else {
        flash('error', implode(' ', $errors));
    }
}
