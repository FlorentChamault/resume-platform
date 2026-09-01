<?php
// Rendu par export.php via Dompdf. HTML volontairement simple (pas de
// flexbox/grid, pas de barres graphiques) pour rester lisible par un ATS.
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<style>
    @page { margin: 28px 40px; }
    body { font-family: "DejaVu Sans", Helvetica, Arial, sans-serif; font-size: 10.5pt; color: #222; }
    h1 { font-size: 20pt; margin: 0 0 2px; }
    .titles { color: #444; font-size: 11pt; margin-bottom: 6px; }
    .contact { font-size: 9.5pt; color: #555; margin-bottom: 14px; }
    .contact span { margin-right: 14px; }
    h2 {
        font-size: 12pt;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1.2pt solid #333;
        padding-bottom: 3px;
        margin: 16px 0 8px;
    }
    p.intro { margin: 0 0 14px; line-height: 1.5; }
    .entry { margin-bottom: 10px; }
    .entry-head { font-weight: bold; font-size: 11pt; }
    .entry-sub { color: #555; font-size: 9.5pt; margin-bottom: 3px; }
    .entry ul { margin: 4px 0 0; padding-left: 16px; }
    .entry li { margin-bottom: 2px; }
    .skills-group { margin-bottom: 6px; }
    .skills-group b { display: inline-block; min-width: 110px; }
</style>
</head>
<body>

<h1><?= htmlspecialchars($profile->full_name ?? '') ?></h1>
<div class="titles">
    <?= htmlspecialchars(implode(' — ', array_filter([$profile->title ?? null, $profile->title2 ?? null, $profile->title3 ?? null]))) ?>
</div>
<div class="contact">
    <?php if (!empty($profile->email)): ?><span><?= htmlspecialchars($profile->email) ?></span><?php endif; ?>
    <?php if (!empty($profile->phone)): ?><span><?= htmlspecialchars($profile->phone) ?></span><?php endif; ?>
    <span><?= htmlspecialchars(preg_replace('#^https?://#', '', CV_BASE_URL)) ?></span>
</div>

<?php $intro = trim(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $profile->introduction ?? ''))); ?>
<?php if ($intro): ?>
<h2>Résumé</h2>
<p class="intro"><?= nl2br(htmlspecialchars($intro)) ?></p>
<?php endif; ?>

<?php if (!empty($experiences)): ?>
<h2>Expérience professionnelle</h2>
<?php foreach ($experiences as $job): ?>
<div class="entry">
    <div class="entry-head"><?= htmlspecialchars($job->job_title) ?> — <?= htmlspecialchars($job->company_name) ?></div>
    <div class="entry-sub">
        <?= htmlspecialchars(format_month_year($job->start_date)) ?> – <?= $job->end_date ? htmlspecialchars(format_month_year($job->end_date)) : 'Présent' ?>
    </div>
    <?php if (!empty($job->description)): ?>
    <?php
        $bullets = html_entity_decode($job->description, ENT_QUOTES);
        $bullets = preg_replace('/\s*style="[^"]*"/i', '', $bullets);
        $bullets = strip_tags($bullets, '<li>');
    ?>
    <ul><?= $bullets ?></ul>
    <?php endif; ?>
</div>
<?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($educations)): ?>
<h2>Formation</h2>
<?php foreach ($educations as $class): ?>
<div class="entry">
    <div class="entry-head"><?= htmlspecialchars($class->class_title) ?></div>
    <div class="entry-sub"><?= htmlspecialchars($class->school_name) ?> — <?= htmlspecialchars($class->start_date_class) ?>–<?= htmlspecialchars($class->end_date_class) ?></div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($skills)): ?>
<h2>Compétences</h2>
<?php foreach ($skills as $group_name => $group_skills): ?>
<div class="skills-group">
    <b><?= htmlspecialchars($group_name) ?>:</b>
    <?= htmlspecialchars(implode(', ', array_map(fn($s) => $s->skill_name, $group_skills))) ?>
</div>
<?php endforeach; ?>
<?php endif; ?>

</body>
</html>
