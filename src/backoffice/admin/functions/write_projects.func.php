<?php

// Répertoire d'upload : sur le disque du docroot cv.example.com,
// servi statiquement par nginx (le conteneur php monte les deux docroots).
define('PROJECTS_UPLOAD_DIR', __DIR__ . '/../../../cv.example.com/uploads/projects/');

function slugify($text)
{
    $text = preg_replace('/[^a-zA-Z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return strtolower($text) ?: 'project';
}

function unique_project_slug($title)
{
    global $db;
    $base = slugify($title);
    $slug = $base;
    $i = 2;
    $req = $db->prepare("SELECT COUNT(*) FROM projects WHERE slug = :slug");
    while (true) {
        $req->execute(['slug' => $slug]);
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

if (isset($_POST['post_project'])) {
    $title = htmlspecialchars(trim($_POST['title']));
    $category = htmlspecialchars(trim($_POST['category']));
    $excerpt = htmlspecialchars(trim($_POST['excerpt']));
    $content = trim($_POST['content']);
    $external_url = htmlspecialchars(trim($_POST['external_url']));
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
        $slug = unique_project_slug($title);
        $p = [
            'title' => $title,
            'slug' => $slug,
            'category' => $category,
            'excerpt' => $excerpt,
            'content' => $content,
            'image' => $image,
            'external_url' => $external_url,
            'featured' => $featured,
            'sort_order' => $sort_order,
            'published_at' => $published_at,
        ];
        $sql = "INSERT INTO projects (title, slug, category, excerpt, content, image, external_url, featured, sort_order, published_at)
                VALUES (:title, :slug, :category, :excerpt, :content, :image, :external_url, :featured, :sort_order, :published_at)";
        $req = $db->prepare($sql);
        $req->execute($p);
        header('Location: index.php?page=views_projects');
        exit;
    }
}
