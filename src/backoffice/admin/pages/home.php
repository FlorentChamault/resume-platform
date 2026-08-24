<?php
$stats = [
    ['label' => 'Experiences', 'count' => count(get_experiences()), 'page' => 'views_experience', 'icon' => 'fa-briefcase'],
    ['label' => 'Educations', 'count' => count(get_educations()), 'page' => 'views_education', 'icon' => 'fa-graduation-cap'],
    ['label' => 'Skills', 'count' => count(get_skills_by_group()), 'page' => 'views_skill_new', 'icon' => 'fa-bolt'],
    ['label' => 'Projects', 'count' => count(get_projects()), 'page' => 'views_projects', 'icon' => 'fa-folder-open'],
    ['label' => 'Competencies', 'count' => count(get_competencies()), 'page' => 'views_competencies', 'icon' => 'fa-heart'],
];
?>
<header class="d-flex pb-4 mb-4 border-bottom">
    <h2 class="align-items-center">Bienvenue</h2>
</header>

<div class="row">
    <?php foreach ($stats as $stat): ?>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <a href="index.php?page=<?= $stat['page'] ?>" class="text-decoration-none">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas <?= $stat['icon'] ?> fa-2x text-primary mb-2"></i>
                    <div class="h4 mb-0"><?= $stat['count'] ?></div>
                    <div class="text-muted small"><?= $stat['label'] ?></div>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-primary mb-3">Accès rapide</h6>
                <a href="index.php?page=views_experience" class="btn btn-outline-primary btn-sm me-2 mb-2">+ Experience</a>
                <a href="index.php?page=views_education" class="btn btn-outline-primary btn-sm me-2 mb-2">+ Education</a>
                <a href="index.php?page=views_skill_new" class="btn btn-outline-primary btn-sm me-2 mb-2">+ Skill</a>
                <a href="index.php?page=views_projects" class="btn btn-outline-primary btn-sm me-2 mb-2">+ Project</a>
                <a href="index.php?page=views_competencies" class="btn btn-outline-primary btn-sm me-2 mb-2">+ Competency</a>
                <a href="index.php?page=views_profile" class="btn btn-outline-secondary btn-sm mb-2">Éditer le profil</a>
            </div>
        </div>
    </div>
</div>
