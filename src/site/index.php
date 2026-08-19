<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'functions.php';

$profile = get_profile()[0] ?? null;
$socials = get_social_links($profile);
$skills = get_skills();
$experiences = get_experiences();
$educations = get_educations();
$competencies = get_competencies();
$projects = get_projects();

include 'inc/header.php';
include 'inc/nav.php';
include 'inc/hero.php';
include 'inc/about.php';
include 'inc/skills.php';
include 'inc/resume.php';
include 'inc/portfolio.php';
include 'inc/competencies.php';
include 'inc/contact.php';
include 'inc/footer.php';
