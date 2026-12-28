<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }
require_once __DIR__ . '/cv_document.func.php';
require_once __DIR__ . '/cv_terms.func.php';

// ============================================================
// Lecture
// ============================================================

// Sources proposées dans la fiche. Une autre valeur déjà enregistrée reste.
const JOB_SOURCES = ['LinkedIn', 'Indeed', 'Jobillico', 'Guichet-Emplois', 'Glassdoor', 'Talent.com', 'Welcome to the Jungle', "Site de l'entreprise",
    'Recruteur', 'Recommandation', 'Autre'];
// Adresse de l'annonce => source, pour la capture par le favori.
const JOB_SOURCE_HOSTS = ['linkedin.' => 'LinkedIn', 'indeed.' => 'Indeed', 'jobillico.' => 'Jobillico', 'jobbank.gc.ca' => 'Guichet-Emplois', 'guichetemplois.gc.ca' => 'Guichet-Emplois',
    'glassdoor.' => 'Glassdoor', 'talent.com' => 'Talent.com', 'welcometothejungle.' => 'Welcome to the Jungle'];

// Choix de la liste : la source enregistrée, sous sa forme de la liste si elle y
// est (« Linkedin » => « LinkedIn »).
function job_source_options($current)
{
    $options = array_combine(JOB_SOURCES, JOB_SOURCES);
    $known = array_values(array_filter(JOB_SOURCES, fn($source) => mb_strtolower($source) === mb_strtolower(trim((string) $current))))[0] ?? null;
    if ($known === null && trim((string) $current) !== '') {
        $options = [$current => $current] + $options;
    }
    return [$known ?? (string) $current, ['' => 'Non précisée'] + $options];
}

function job_source_from_url($url)
{
    $host = mb_strtolower((string) parse_url((string) $url, PHP_URL_HOST));
    foreach (JOB_SOURCE_HOSTS as $part => $source) {
        if ($host !== '' && str_contains($host, $part)) {
            return $source;
        }
    }
    return '';
}

const JOB_STATUSES = [
    'to_apply' => 'À postuler',
    'applied' => 'Envoyée',
    'interviewing' => 'Entretien',
    'offer' => 'Offre',
    'rejected' => 'Refusée',
    'withdrawn' => 'Abandonnée',
];

// Étapes masquées par le filtre « En cours ».
const JOB_STATUSES_CLOSED = ['rejected', 'withdrawn'];

function get_job_postings()
{
    return fetch_objects("SELECT * FROM job_postings ORDER BY sort_order ASC, created_at DESC, id_posting DESC");
}

function get_job_posting($id)
{
    return fetch_objects("SELECT * FROM job_postings WHERE id_posting = :id", ['id' => $id])[0] ?? null;
}

// ============================================================
// Correspondance entre une annonce et un CV : comparaison de mots, sans IA
// ni service extérieur.
// ============================================================

// Part de chaque barre dans le score global.
const MATCH_WEIGHTS = ['requirements' => 50, 'keywords' => 30, 'proof' => 20];

function terms_cited($text, array $terms)
{
    return array_values(array_filter($terms, fn($term) => cites($text, $term)));
}

// Retire les doublons et ce qui est déjà contenu dans un terme plus long
// (« SQL » quand « Cloud SQL » est là), sauf si $text le cite aussi à part :
// « GitHub, GitHub Actions » garde les deux.
function distinct_terms(array $terms, $text)
{
    usort($terms, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
    $kept = [];
    foreach ($terms as $term) {
        foreach ($kept as $longer) {
            if (cites($longer, $term) && !cites(without_term($text, $longer), $term)) {
                continue 2;
            }
        }
        $kept[] = $term;
    }
    return $kept;
}

function site_skills()
{
    static $skills = null;
    return $skills ??= get_skills_by_group();
}

// « Agile (Scrum/Kanban) » => « Agile ».
function skill_label($skill)
{
    return trim(preg_replace('/\s*\(.*$/', '', $skill->skill_name));
}

// Termes du CV et de l'écran Compétences absents du vocabulaire bilingue.
function known_terms(array $cv)
{
    $terms = array_map(fn($skill) => skill_label($skill), site_skills());
    foreach (cv_lines(str_replace('**', '', $cv['skills'])) as $line) {
        $terms = array_merge($terms, preg_split('/[,;:()]/u', preg_replace('/^[^:(]*:/u', '', $line)));
    }
    // Un mot seul sans majuscule (« reading ») est trop courant pour compter.
    $terms = array_filter(array_map('trim', $terms), fn($term) => mb_strlen($term) > 1 && preg_match('/[\p{Lu}\s]/u', $term));
    return array_values(array_unique(array_filter($terms, fn($term) => !is_vocabulary($term))));
}

function is_vocabulary($term)
{
    $name = canonical_term($term);
    return isset(CV_TOOLS[$name]) || isset(CV_TOPICS[$name]);
}

// Ce qui ressemble à un nom d'outil dans une exigence : une suite de mots avec
// une majuscule, hors début de phrase et hors mots courants d'annonce. Sert à
// voir ce que le CV ne connaît pas.
function tool_names($line)
{
    static $common = ['expérience', 'experience', 'experienced', 'connaissance', 'connaissances', 'knowledge', 'strong', 'solid', 'good', 'excellent',
        'excellente', 'maîtrise', 'ability', 'able', 'bonne', 'bonnes', 'bon', 'minimum', 'years', 'ans', 'year', 'formation', 'diplôme', 'degree', 'bachelor',
        'master', 'baccalauréat', 'français', 'anglais', 'french', 'english', 'bilingue', 'bilingual', 'montréal', 'montreal', 'québec', 'quebec', 'canada',
        'engineer', 'ingénieur', 'développeur', 'developer', 'senior', 'junior', 'team', 'équipe', 'communication', 'autonomie', 'rigueur', 'proficiency',
        'familiarity', 'understanding', 'hands-on', 'proven', 'cloud', 'or', 'ou', 'and', 'et', 'the', 'plus', 'atout', 'it', 'ti', 'we', 'you', 'our', 'nous', 'vous',
        'computer', 'science', 'sciences', 'nice', 'bonus', 'must', 'engineering', 'génie', 'informatique', 'api', 'apis', 'service', 'services', 'management',
        'technology', 'technologies', 'information', 'mathematics', 'devops', 'remote', 'hybrid', 'agile', 'certification', 'certifications', 'certified',
        'compétence', 'compétences', 'skills', 'habileté', 'habiletés', 'capacité', 'aptitude', 'atouts', 'asset', 'notions', 'pratique', 'utilisation'];
    $names = [];
    $short = count(preg_split('/\s+/u', trim($line))) <= 3;
    foreach (preg_split('/[.!?]\s+|\n/u', $line) as $sentence) {
        $first = true;
        preg_match_all('/(?<![\p{L}\p{N}])\p{Lu}[\p{L}\p{N}+#.\/-]*(?: \p{Lu}[\p{L}\p{N}+#.\/-]*)*/u', $sentence, $m, PREG_OFFSET_CAPTURE);
        foreach ($m[0] as [$name, $offset]) {
            $words = array_map(fn($word) => rtrim($word, './-'), explode(' ', $name));
            // Premier mot de la phrase : gardé seulement s'il a une autre
            // majuscule ou un chiffre (AWS, GitLab, K3s).
            if (!$short && trim(substr($sentence, 0, $offset), " \t-•*") === '' && !preg_match('/^.+[\p{Lu}\p{N}]/u', $words[0])) {
                array_shift($words);
            }
            while ($words && in_array(mb_strtolower($words[0]), $common, true)) { array_shift($words); }
            while ($words && in_array(mb_strtolower(end($words)), $common, true)) { array_pop($words); }
            if (mb_strlen($name = implode(' ', $words)) > 1) {
                $names[] = $name;
            }
        }
    }
    return $names;
}

// Titres de section, en anglais et en français. « Exigences » ou « What we are
// looking for » ouvrent la liste ; « Responsibilities » ou « Avantages » la ferment.
const REQUIREMENT_TITLES = '/(?:^|^.{0,30}[^\p{L}])(?:
    requirements? | qualifications? | must[ -]haves? | (?:nice|good)[ -]to[ -]haves? | bonus\ points | prerequisites?
    | (?:required|technical|key|core|preferred|desired|essential)\ (?:technical\ )?(?:skills?|experience|competencies)
    | skills?\ *(?:and|&|,)\ *(?:experience|qualifications?|knowledge|abilities|expertise) | experience\ *(?:and|&)\ *(?:skills?|education)
    | what\ (?:you(?:\ will|\'ll)?|we)\ (?:need|bring|have|expect\ from\ you) | what\ you\ should\ have
    | (?:we\ are|we\'re)\ (?:looking|searching)\ for | who\ (?:you\ are|are\ you|we\ need)
    | (?:your|ideal|candidate|desired|the)\ (?:profile|candidate) | you\ (?:might|may|could)?\ ?(?:be|are)\ a\ (?:good\ |great\ )?fit
    | (?:technologies|tools|stack|tech)\ (?:that\ )?(?:we|you(?:\'ll|\ will)?)\ (?:use|work\ with) | tech(?:nical|nology)?\ (?:stack|environment)
    | (?:votre|ton|le|notre)\ profil | profil\ (?:recherche|ideal|souhaite|requis|du\ candidat) | candidat(?:e|\(e\))?\ ideale?
    | competences? | exigences? | pre-?requis | criteres | connaissances\ (?:requises|techniques|recherchees)
    | experiences?\ (?:requises?|recherchees?|souhaitees?) | ce\ (?:que|qu\')\ ?(?:nous|on)\ (?:recherchons|cherchons|recherche|cherche|attend|attendons).*
    | ce\ que\ (?:tu|vous)\ (?:as|avez|apportes|apportez|possedes|possedez|maitrises|maitrisez) | (?:qui\ )?(?:es-tu|etes-vous)
    | (?:serai(?:en)?t|est|sont|constitue|representent?)\ (?:un|des)\ atouts? | atouts?
    | technologies\ (?:utilisees|que\ (?:nous|vous|tu)) | (?:environnement|stack|pile)\ (?:technique|technologique|techno) | nos\ (?:outils|technologies)
    )(?![\p{L}]).{0,30}$/xiu';
// Trop courants pour compter au milieu d'une phrase : toute la ligne, ou rien.
const REQUIREMENT_WORDS = '/^(?:the\ |your\ |our\ |votre\ |ton\ |notre\ )?(?:skills?|experience|expertise|education|background|profile?|about\ you|you\ have|you\ bring|you\ are|vous\ avez|vous\ etes
    |tu\ as|tu\ es|a\ propos\ de\ (?:vous|toi)|formation|scolarite|etudes|connaissances|savoir-faire|technologies|tools|outils|stack|langues|languages|certifications?)$/xiu';
const OTHER_TITLES = '/^(?:[\p{L}\'&]+\ ){0,4}?(?:
    offers?\b | benefits | perks | compensation | salary | pay\ range | why\b | respons[ai]bilit\w+ | duties | how\ to\ apply | next\ steps | equal\ opportunity
    | vacancy | locations?$ | working\ here | (?:your|the)\ (?:role|mission|impact|opportunity|team|job) | day[ -]to[ -]day | job\ (?:summary|description)
    | what\ (?:you\'ll|you\ will|you\ get|to\ expect) | hiring\ process | interview\ process | about\ (?!you\b)
    | offrons\b | offre\b | on\ t?\'?offre | avantages | remuneration | salaire | a\ propos\b | pourquoi\b | missions?$ | (?:vos|tes|votre|ton|le|la|les)\ (?:missions?|role|mandat|defis|taches|quotidien|poste|equipe)
    | postuler | description\ du\ poste
    )|^(?:accessibility|diversity|taches|candidature|horaires?|lieu|processus\ de|conditions|equite)\b/xiu';

// Parmi eux, ceux qui annoncent le travail à faire : leurs outils comptent dans
// les mots-clés, pas ceux du texte sur l'entreprise ou les avantages.
// « About the job » n'en est pas un : LinkedIn le met au-dessus de tout.
const MISSION_TITLES = '/^(?!about\ the\ job$).*?(?:respons[ai]bilit\w+|duties|what\ (?:you\'ll|you\ will|to\ expect)|(?:your|the)\ (?:role|mission|impact|job)|day[ -]to[ -]day|job\ (?:summary|description)
    |missions?$|(?:vos|tes|votre|ton|le|la|les)\ (?:missions?|role|mandat|defis|taches|quotidien|poste)|taches|description\ du\ poste)/xiu';

function bare_title($line)
{
    return trim(fold_accents($line), " \t:#*-–—_=.…?!\"");
}

function is_requirement_title($line)
{
    $line = bare_title($line);
    return $line !== '' && mb_strlen($line) < 70 && (preg_match(REQUIREMENT_TITLES, $line) || preg_match(REQUIREMENT_WORDS, $line));
}

function is_other_title($line)
{
    return mb_strlen($line) < 60 && preg_match(OTHER_TITLES, bare_title($line));
}

// Découpe l'annonce, en anglais ou en français : 'skills', les exigences telles
// que formulées, 'mission', les lignes sur le travail à faire, et 'intro', ce
// qui précède le premier titre. Le reste (entreprise, avantages) est écarté. Un texte
// copié-collé perd souvent ses puces : les lignes courtes sont acceptées aussi,
// jusqu'à la section suivante.
function posting_sections($description)
{
    $bullet_pattern = '/^\s*(?:[-•*▪◦‣→·●○■–]|\d+[.)])\s*(.+)$/u';

    $section = 'intro';
    $sections = ['intro' => [], 'skills' => [], 'mission' => []];
    foreach (cv_lines($description) as $line) {
        if (preg_match($bullet_pattern, $line, $m)) {
            $line = trim($m[1]);
        } elseif (preg_match('/^([^:]{3,45}?)\s*:\s*(\S.*)$/u', $line, $m) && is_requirement_title($m[1])) {
            // « Nice to have: Helm, Istio » : titre et contenu sur une ligne.
            $section = 'skills';
            $line = $m[2];
        } elseif (is_requirement_title($line)) {
            $section = 'skills';
            // « Kafka est un atout » : une exigence, pas un titre.
            if (str_ends_with($line, ':') || !vocabulary_cited($line)) {
                continue;
            }
        } elseif (is_other_title($line) && !($section === 'skills' && vocabulary_cited($line))) {
            $section = preg_match(MISSION_TITLES, bare_title($line)) ? 'mission' : (preg_match('/^(?:about the job|a propos de l\'offre)/i', bare_title($line)) ? 'intro' : null);
            continue;
        } elseif ($section === 'skills' && mb_strlen($line) >= 250) {
            $section = null;
            continue;
        } elseif ($section === 'skills' && str_ends_with($line, ':')) {
            // « Cloud et conteneurs : » est un sous-titre ; tout autre titre
            // ferme la section.
            $section = mb_strlen($line) >= 60 || vocabulary_cited($line, true) ? 'skills' : null;
            continue;
        }
        // « The following experience… » introduit la liste, sans en faire partie.
        if ($section && !preg_match('/\b(?:the following|(?:les|éléments|critères) suivante?s)\b/iu', $line)) {
            $sections[$section][] = $line;
        }
    }
    $sections['skills'] = array_slice($sections['skills'], 0, 40);
    return $sections;
}

// Termes du vocabulaire bilingue cités par $text : les outils, et les thèmes
// plus larges si $with_topics.
function vocabulary_cited($text, $with_topics = false)
{
    return terms_cited($text, array_keys($with_topics ? CV_TOOLS + CV_TOPICS : CV_TOOLS));
}

// Ce que demande une exigence : termes connus, puis noms inconnus du vocabulaire.
function terms_required($line, array $known)
{
    $cited = array_merge(vocabulary_cited($line, true), terms_cited($line, $known));
    $forms = implode("\n", array_merge(...array_map(fn($term) => CV_TOOLS[$term] ?? CV_TOPICS[$term] ?? [], $cited)));
    // « Artifact Management: JFrog » : le titre de la ligne n'est pas un outil.
    $unknown = array_filter(tool_names(preg_replace('/^[^:]{3,45}:\s+(?=\S)/u', '', $line)), fn($name) => !vocabulary_cited($name, true) && !terms_cited($name, $known) && !cites($forms, $name));
    return distinct_terms(array_merge($cited, $unknown), $line);
}

// Sans section reconnue : les phrases de l'annonce qui citent un outil.
function lines_with_tools($description)
{
    $items = [];
    foreach (cv_lines($description) as $line) {
        foreach (preg_split('/(?<=[.!?;])\s+(?=\p{Lu})/u', $line) as $sentence) {
            if (vocabulary_cited($sentence)) {
                $items[] = trim($sentence, " \t-•*");
            }
        }
    }
    return array_slice($items, 0, 40);
}

// Analyse complète. 'score' vaut null si l'annonce ne cite rien de connu.
//   requirements : ['text', 'found' => [], 'missing' => [], 'part' => 0 à 1, ou
//                  null si la ligne ne cite aucun outil]
//   has_section  : faux si les exigences viennent du texte entier
//   keywords     : 'found' dans le CV, 'missing', 'unproven' (dans le CV, mais
//                  dans aucune expérience)
//   to_add       : compétences de l'écran Compétences que l'annonce demande et
//                  qui manquent au CV ; elles comptent dans le score
//   bars         : ['label', 'value' => %, 'issues' => nombre à revoir]
function match_posting($posting, array $cv)
{
    $own_text = cv_text($cv);
    $text = $own_text . "\n" . implode("\n", array_column(site_skills(), 'skill_name'));
    $experience = cv_experience_text($cv);
    $known = known_terms($cv);
    $covered = fn($where, $terms) => array_values(array_filter($terms, fn($term) => covers($where, $term)));

    $rate = function ($line) use ($text, $known, $covered) {
        $cited = terms_required($line, $known);
        $found = $covered($text, $cited);
        // « Argo CD ou Flux », « such as Argo CD » : un seul suffit.
        $any = preg_match('/\b(or|ou|such as|like|either|one of|comme|e\.g|for example|par exemple|au moins une?|tels?\b.*\bque|telles?\b.*\bque)\b/iu', $line);
        return ['text' => $line, 'found' => $found, 'missing' => array_values(array_diff($cited, $found)),
            'part' => $cited ? ($found && $any ? 1 : count($found) / count($cited)) : null];
    };
    $is_rated = fn($requirement) => $requirement['part'] !== null;

    $sections = posting_sections($posting->description);
    $requirements = array_map($rate, $sections['skills']);
    $has_section = (bool) array_filter($requirements, $is_rated);
    if (!$has_section) {
        $requirements = array_filter(array_map($rate, lines_with_tools($posting->description)), $is_rated);
    }

    // Sans section reconnue, tout le texte compte.
    $whole = $posting->title . "\n" . ($has_section ? implode("\n", $sections['mission'] ?: $sections['intro']) : $posting->description);
    $terms = distinct_terms(array_merge(vocabulary_cited($whole), terms_cited($whole, $known),
        ...array_map(fn($requirement) => array_merge($requirement['found'], $requirement['missing']), $requirements)),
        implode("\n", [$whole, ...array_column($requirements, 'text')]));
    $found = $covered($text, $terms);
    $to_add = skills_for(array_diff($found, $covered($own_text, $found)), $own_text);
    $provable = array_values(array_diff($found, CV_UNPROVABLE));
    $proven = $covered($experience, $provable);
    $keywords = ['found' => $found, 'missing' => array_values(array_diff($terms, $found)), 'unproven' => array_values(array_diff($provable, $proven))];

    $rated = array_column(array_filter($requirements, $is_rated), 'part');
    $result = ['requirements' => $requirements, 'has_section' => $has_section, 'keywords' => $keywords, 'terms' => $terms, 'to_add' => $to_add, 'score' => null, 'bars' => []];
    if (!$rated) {
        return $result;
    }
    $percent = fn($count, $total) => $total ? (int) round($count / $total * 100) : 0;
    $result['bars'] = [
        'requirements' => ['label' => 'Exigences couvertes', 'value' => $percent(array_sum($rated), count($rated)), 'issues' => count(array_filter($rated, fn($part) => $part < 1))],
        'keywords' => ['label' => 'Mots-clés couverts', 'value' => $percent(count($found), count($terms)), 'issues' => count($keywords['missing'])],
        'proof' => ['label' => 'Prouvés par une expérience', 'value' => $percent(count($proven), count($provable)), 'issues' => count($keywords['unproven'])],
    ];
    $result['score'] = (int) round(array_sum(array_map(fn($key, $weight) => $result['bars'][$key]['value'] * $weight, array_keys(MATCH_WEIGHTS), MATCH_WEIGHTS)) / 100);
    return $result;
}

// Ce que l'écran Compétences apporte au CV pour répondre à ces termes :
// ['name' => ce qui s'ajoute, 'into' => compétence du CV à compléter ou null,
// 'skill']. « AWS (SQS, Lambda) » complète la ligne AWS d'un CV qui cite déjà AWS.
function skills_for(array $terms, $own_text)
{
    $added = [];
    foreach ($terms as $term) {
        foreach (site_skills() as $skill) {
            if (!covers($skill->skill_name, $term)) {
                continue;
            }
            $label = skill_label($skill);
            $added[$skill->id_skill] ??= ['skill' => $skill, 'label' => $label, 'details' => []];
            if (!covers($label, $term)) {
                $details = preg_match('/\((.*)\)/u', $skill->skill_name, $m) ? array_map('trim', preg_split('/[,;]/u', $m[1])) : [];
                $added[$skill->id_skill]['details'][] = array_values(array_filter($details, fn($detail) => covers($detail, $term)))[0] ?? $term;
            }
            break;
        }
    }
    $result = [];
    foreach ($added as ['skill' => $skill, 'label' => $label, 'details' => $details]) {
        $details = array_unique($details);
        if ($details && cites($own_text, canonical_term($label))) {
            foreach ($details as $detail) {
                $result[] = ['name' => $detail, 'into' => $label, 'skill' => $skill];
            }
        } else {
            $result[] = ['name' => $label . ($details ? ' (' . implode(', ', $details) . ')' : ''), 'into' => null, 'skill' => $skill];
        }
    }
    return $result;
}

function match_level($value)
{
    return $value >= 75 ? 'bien' : ($value >= 50 ? 'moyen' : 'faible');
}

// ============================================================
// CV ciblé : une copie du CV de base, réordonnée pour l'annonce : ce qu'elle
// cite passe devant. Rien n'est reformulé ; seules s'ajoutent les compétences de
// l'écran Compétences qu'elle demande.
// ============================================================

// Un détail (« SQS ») rejoint la parenthèse de sa compétence (« AWS (EC2) »). Une
// compétence rejoint la ligne du CV qui cite le plus de compétences de sa
// sous-catégorie, sinon de sa catégorie, sinon une nouvelle ligne au nom de la catégorie.
function add_skills(array $cv, array $additions)
{
    $lines = cv_lines($cv['skills']);
    foreach ($additions as ['name' => $name, 'into' => $into, 'skill' => $skill]) {
        if ($into !== null) {
            foreach ($lines as $n => $line) {
                $lines[$n] = preg_replace_callback('/((?<![\p{L}\p{N}])' . preg_quote($into, '/') . '\*{0,2}\s*\([^()]*)\)/iu', fn($m) => "$m[1], $name)", $line, 1, $count);
                if ($count) {
                    continue 2;
                }
            }
        }
        $group = array_filter(site_skills(), fn($other) => $other->skill_id_group === $skill->skill_id_group);
        $subgroup = array_filter($group, fn($other) => $skill->subcategory && $other->subcategory === $skill->subcategory);
        foreach ([$into !== null ? [$skill] : [], $subgroup, $group] as $siblings) {
            $names = array_map(fn($sibling) => canonical_term(skill_label($sibling)), $siblings);
            $counts = array_map(fn($line) => count(terms_cited(str_replace('**', '', $line), $names)), $lines);
            if ($counts && max($counts) > 0) {
                $lines[array_search(max($counts), $counts, true)] .= ", $name";
                continue 2;
            }
        }
        $lines[] = "$skill->name_group: $name";
    }
    $cv['skills'] = implode("\n", $lines);
    return $cv;
}

// ============================================================
// Expériences de l'écran Expériences : « Actualiser le match » les compte.
// Le CV ciblé, lui, garde celles du CV de base, écrites à la main.
// ============================================================

// Expériences de l'écran Expériences, au format du CV. 'skills' : compétences liées.
function backend_experiences($lang)
{
    static $cache = [];
    if (isset($cache[$lang])) {
        return $cache[$lang];
    }
    require_once __DIR__ . '/views_experience.func.php';
    $plain = fn($html) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $html), ENT_QUOTES)));
    $month = fn($date) => $lang === 'fr' ? ucfirst(preg_replace('/^\S+ /u', '', fr_date($date))) : date('M Y', strtotime($date));
    $jobs = [];
    $seen = [];
    foreach (get_experiences() as $x) {
        $tasks = array_values(array_filter(array_map($plain, array_merge([], ...array_column(parse_achievement_groups($x->description), 'tasks')))));
        // Sans réalisation (« Looking for a DevOps job… »), ce n'est pas un poste à montrer.
        if (!$tasks) {
            continue;
        }
        // Mêmes réalisations qu'un poste plus récent (même mission, autre entité) :
        // elles ne sont écrites qu'une fois.
        $key = mb_strtolower(implode("\n", $tasks));
        $repeated = $tasks && isset($seen[$key]);
        $seen[$key] = true;
        $jobs[] = [
            'role' => trim($x->job_title), 'company' => trim($x->company_name), 'shown' => true,
            'dates' => $month($x->start_date) . ' – ' . ($x->end_date ? $month($x->end_date) : ($lang === 'fr' ? "aujourd'hui" : 'Present')),
            'bullets' => $repeated ? '' : implode("\n", $tasks),
            'skills' => array_column(fetch_objects("SELECT skills.skill_name FROM experience_skills JOIN skills USING (id_skill) WHERE experience_skills.id_job = :id", ['id' => $x->id_job]), 'skill_name'),
        ];
    }
    return $cache[$lang] = $jobs;
}

// Postes sans ceux que la section Projects du CV présente déjà : AIntOps est
// un projet dans le CV, même s'il a sa fiche dans l'écran Expériences.
// « AIntOps Project » est cherché comme « AIntOps ».
function jobs_outside_projects(array $jobs, $projects)
{
    $projects = fold_accents(str_replace('**', '', (string) $projects));
    return array_values(array_filter($jobs, function ($job) use ($projects) {
        $name = trim(preg_replace('/\s*\(.*$|\s+(?:project|projet|inc\.?|ltd\.?|llc|sas|sarl|sa)$/iu', '', $job['company']));
        return $name === '' || !preg_match('/(?<![\p{L}\p{N}])' . preg_quote(fold_accents($name), '/') . '(?![\p{L}\p{N}])/iu', $projects);
    }));
}

// Postes de l'écran Expériences qui entrent dans ce CV.
function cv_backend_jobs(array $cv)
{
    return jobs_outside_projects(backend_experiences($cv['lang']), $cv['projects']);
}

// Le CV de base avec les expériences de l'écran Expériences, toutes réalisations comprises.
function cv_with_backend_experiences(array $cv)
{
    $cv['experience'] = array_map(fn($job) => array_intersect_key($job, CV_JOB_FIELDS), cv_backend_jobs($cv));
    return $cv;
}

// Mots courants de chaque langue, pour reconnaître celle d'une annonce.
const POSTING_LANG_WORDS = [
    'en' => ['the', 'and', 'you', 'with', 'for', 'our', 'are', 'will', 'your', 'this', 'that', 'have', 'we', 'of', 'to'],
    'fr' => ['le', 'la', 'les', 'des', 'et', 'vous', 'avec', 'pour', 'nous', 'est', 'une', 'dans', 'sur', 'du', 'votre'],
    'es' => ['el', 'los', 'las', 'y', 'con', 'para', 'una', 'del', 'que', 'por', 'nuestro', 'es', 'en'],
    'de' => ['der', 'die', 'das', 'und', 'mit', 'für', 'wir', 'sie', 'ist', 'ein', 'eine', 'nicht', 'zu', 'auf'],
    'it' => ['il', 'che', 'con', 'per', 'una', 'gli', 'del', 'sono', 'della', 'nel'],
    'pt' => ['os', 'com', 'para', 'uma', 'não', 'que', 'dos', 'das', 'você', 'nossa'],
    'nl' => ['het', 'een', 'en', 'met', 'voor', 'wij', 'je', 'van', 'zijn', 'jouw'],
];

// Langue de l'annonce parmi $langs, celles du CV de base : la plus représentée
// par ses mots courants. La première de $langs si rien ne tranche.
function posting_lang($posting, array $langs)
{
    if (count($langs) < 2) {
        return $langs[0] ?? null;
    }
    $words = array_count_values(preg_split('/[^\p{L}]+/u', mb_strtolower($posting->title . "\n" . $posting->description), -1, PREG_SPLIT_NO_EMPTY));
    $counts = array_map(fn($lang) => array_sum(array_map(fn($word) => $words[$word] ?? 0, POSTING_LANG_WORDS[$lang] ?? [])), $langs);
    return max($counts) > 0 ? $langs[array_search(max($counts), $counts, true)] : $langs[0];
}

// CV de base dans la langue de l'annonce.
function base_cv_for($posting)
{
    static $cache = [], $langs = null;
    $lang = posting_lang($posting, $langs ??= base_cv_langs());
    return $cache[$lang ?? ''] ??= get_base_cv($lang);
}

// CV ciblé neuf : le CV de base, ses phrases telles quelles. Ce que l'annonce
// demande passe devant (compétences, puces de chaque poste), les compétences
// de l'écran Compétences qu'elle cite s'ajoutent, et le titre devient le poste.
function targeted_cv($posting, array $base)
{
    $match = match_posting($posting, $base);
    $cv = tailor_cv(add_skills($base, $match['to_add']), $match['terms']);
    $cv['headline'] = target_headline($posting->title, $base);
    return fit_pages($cv, $match['terms'], fn($cv) => cv_for_pdf($posting, $cv));
}

// Puces qu'un poste garde quoi qu'il arrive : aucun poste ne se vide.
const CV_MIN_BULLETS = 2;

// Tant que le PDF dépasse CV_MAX_PAGES pages, une puce part : la dernière d'un
// poste, la moins utile depuis tailor_cv. D'abord celles qui ne citent rien de
// l'annonce, des postes les plus anciens vers les récents. Rien n'est reformulé.
// $final : ce que devient le CV avant le PDF ; la longueur se mesure dessus.
function fit_pages(array $cv, array $terms, callable $final)
{
    $weight = fn($bullet) => count(terms_cited(str_replace('**', '', implode("\n", [$bullet['text'], ...$bullet['subs']])), $terms));
    while (cv_page_count(cv_html($final($cv), CV_SCALES[count(CV_SCALES) - 1])) > CV_MAX_PAGES) {
        $lasts = [];
        foreach ($cv['experience'] as $n => $job) {
            $bullets = cv_bullets($job['bullets']);
            if ($job['shown'] && count($bullets) > CV_MIN_BULLETS) {
                $lasts[$n] = $weight(end($bullets));
            }
        }
        if (!$lasts) {
            break;
        }
        $unrelated = array_keys($lasts, 0, true);
        $n = max($unrelated ?: array_keys($lasts));
        $cv['experience'][$n]['bullets'] = bullets_text(array_slice(cv_bullets($cv['experience'][$n]['bullets']), 0, -1));
    }
    return $cv;
}

// Inverse de cv_bullets : une puce par ligne, ses sous-puces derrière « - ».
function bullets_text(array $bullets)
{
    return implode("\n", array_map(fn($bullet) => implode("\n- ", [$bullet['text'], ...$bullet['subs']]), $bullets));
}

// Intitulé de l'annonce, sans ce qui ne désigne pas le poste : « Senior DevOps
// Engineer (Canada Based) - Digital Marketing » => « DevOps Specialist ». Le niveau
// est retiré : c'est celui du poste, pas forcément le tien. '' si rien d'utilisable.
function clean_job_title($title)
{
    $jobs = '/\b(?:engineer|developer|architect|administrator|admin|analyst|consultant|specialist|professional|manager|lead|technician|expert|sre|devops|devsecops'
        . '|ingenieure?|developpeu(?:r|se)|architecte|administrat(?:eur|rice)|analyste|consultante?|specialiste|technicien(?:ne)?|experte?|responsable|conseill(?:er|ere))\b/i';
    $title = preg_replace(['/^\(\d+\)\s*/u', '/^.{2,60}? (?:hiring|recrute) /iu', '/(?<=\p{L})[(·.]\s?(?:e|ne|se|rice|trice|euse|ère)\)?(?![\p{L}])/iu', '/[(\[][^)\]]*[)\]]/u', '#\b[HFM]\s*/\s*[HFMX](?:\s*/\s*[DX])?\b#u'],
        ['', '', '', ' ', ' '], (string) $title);
    $parts = array_values(array_filter(array_map(fn($part) => trim($part, " \t,;:-"), preg_split('/\s+[-–—]\s+|\s*[|•@,]\s*/u', $title))));
    // « Truelogic | Senior DevOps Engineer » : le morceau qui nomme un métier.
    $part = array_values(array_filter($parts, fn($part) => preg_match($jobs, fold_accents($part))))[0] ?? '';
    $level = 's[ée]nior|sr\.?|junior|jr\.?|intermediate|interm[ée]diaire|mid[ -]level|staff|principal|entry[ -]level|confirm[ée]e?|exp[ée]riment[ée]e?';
    // « … in Canada », « … chez Truelogic ».
    $part = preg_replace('/ (?:in|at|chez|à) (?!test\b).*$/iu', '', $part);
    $part = trim(preg_replace(['/(?<![\p{L}])(?:' . $level . ')(?![\p{L}])/iu', '/\s+(?:I{1,3}|IV|V|[1-5])$/u', '/\s+/u'], ['', '', ' '], $part), ' ,-/');
    // Jamais « engineer » ni « ingénieur » sur le CV : « specialist » à la place.
    $part = preg_replace(['/\bengineers?\b/iu', '/\bing[ée]nieure?s?\b/iu', '/\b(specialist|sp[ée]cialiste)(?: \1)+\b/iu'], ['Specialist', 'Spécialiste', '$1'], $part);
    return mb_strlen($part) <= 60 && preg_match($jobs, fold_accents($part)) ? $part : '';
}

// Titre du CV pour cette annonce : l'intitulé du poste, puis la suite du titre
// de base. Le titre de base reste si l'intitulé cite un outil absent du CV.
function target_headline($job_title, array $cv)
{
    $title = clean_job_title($job_title);
    $text = cv_text($cv) . "\n" . implode("\n", array_column(site_skills(), 'skill_name'));
    // Dans un intitulé, ceux-là nomment le métier (« Platform Engineering »).
    $tools = array_diff(vocabulary_cited($title), ['SRE', 'DevSecOps', 'Plateforme interne']);
    // « Développeur de logiciels » n'a pas sa place dans un CV en anglais, ni
    // « Software Developer » dans un CV en français : le titre de base reste.
    $other_lang = ['en' => '/\b(?:de|des|du|et|logiciels?|infonuagique|plateforme|developpeu(?:r|se)|ingenieure?|specialiste|architecte|administrat(?:eur|rice)|analyste|technicien(?:ne)?|conseill(?:er|ere)|responsable)\b/i',
        'fr' => '/\b(?:of|and|software|engineer|developer|specialist|architect|administrator|analyst|technician|manager|lead)\b/i'][$cv['lang']] ?? null;
    if ($title === '' || ($other_lang && preg_match($other_lang, fold_accents($title))) || array_filter($tools, fn($term) => !covers($text, $term))) {
        return $cv['headline'];
    }
    $rest = array_slice(array_map('trim', explode('|', $cv['headline'])), 1);
    return implode(' | ', [$title, ...array_filter($rest, fn($part) => $part !== '' && mb_strtolower($part) !== mb_strtolower($title))]);
}

// Titre à proposer pour un CV ciblé qui a encore celui du CV de base, sinon ''.
function headline_to_set($posting, array $cv, array $base)
{
    $headline = target_headline($posting->title, $base);
    return $cv['headline'] === $base['headline'] && $headline !== $cv['headline'] ? $headline : '';
}

function tailor_cv(array $cv, array $terms)
{
    $weight = fn($text) => count(terms_cited(str_replace('**', '', $text), $terms));
    // usort est stable : à égalité, l'ordre d'origine reste.
    $by_weight = function (array $lines) use ($weight) {
        usort($lines, fn($a, $b) => $weight($b) <=> $weight($a));
        return $lines;
    };

    $skills = [];
    foreach ($by_weight(cv_lines($cv['skills'])) as $line) {
        if (preg_match('/^([^:(]+:)\s*(.+)$/u', $line, $m)) {
            // Virgules hors parenthèses : « AWS (EC2, RDS) » reste entier.
            $items = preg_split('/[,;]\s*(?![^()]*\))/u', $m[2]);
            $line = $m[1] . ' ' . implode(', ', $by_weight($items));
        }
        $skills[] = $line;
    }
    $cv['skills'] = implode("\n", $skills);

    foreach ($cv['experience'] as &$job) {
        // Une puce se déplace avec ses sous-puces.
        $blocks = array_map(fn($bullet) => bullets_text([$bullet]), cv_bullets($job['bullets']));
        $job['bullets'] = implode("\n", $by_weight($blocks));
    }
    unset($job);
    return $cv;
}

// CV tel qu'il part dans le PDF : les mots-clés de l'annonce en gras, sauf choix
// contraire. Le texte enregistré ne change pas.
function cv_for_pdf($posting, array $cv)
{
    if ($cv['bold'] === 'non') {
        return $cv;
    }
    // Les thèmes (« security », « monitoring ») sont trop courants pour être
    // mis en avant : seuls les outils et les noms propres à l'annonce comptent.
    $terms = array_diff(match_posting($posting, $cv)['keywords']['found'], array_keys(CV_TOPICS));

    $cv['summary'] = bold_terms($cv['summary'], $terms);
    // « Cloud: » est déjà en gras.
    $cv['skills'] = bold_terms($cv['skills'], $terms, '/^[^:(\n]+:/um');
    foreach ($cv['experience'] as &$job) {
        $job['bullets'] = bold_terms($job['bullets'], $terms);
    }
    unset($job);
    return $cv;
}

// Met en gras la première mention de chaque terme, hors du gras déjà présent et
// de ce que $skip reconnaît.
function bold_terms($text, array $terms, $skip = null)
{
    $folded = fold_accents($text);
    // Les positions trouvées sans accents doivent valoir pour le texte d'origine.
    if (mb_strlen($folded) !== mb_strlen($text)) {
        return $text;
    }
    $ranges = function ($pattern) use ($folded) {
        preg_match_all($pattern, $folded, $m, PREG_OFFSET_CAPTURE);
        return array_map(fn($found) => [$found[1], $found[1] + strlen($found[0])], $m[0]);
    };
    $bold = $ranges('/\*\*.+?\*\*/u');
    $closed = array_merge($bold, $skip ? $ranges($skip) : []);

    $spans = fn($term) => array_map(fn($mention) => [$mention[0], $mention[0] + strlen($mention[1])], term_mentions($text, $term));
    // « Azure Kubernetes Service » est mis en gras en entier, même si l'annonce
    // ne demande que Kubernetes.
    $names = array_merge(...array_map($spans, array_keys(CV_TOOLS)));
    $whole_name = function ($span) use ($names) {
        foreach ($names as [$from, $to]) {
            if ($from < $span[1] && $to > $span[0]) {
                $span = [min($from, $span[0]), max($to, $span[1])];
            }
        }
        return $span;
    };

    // Du nom le plus long au plus court : « GitLab CI/CD » passe avant « GitLab ».
    usort($terms, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
    $added = [];
    foreach ($terms as $term) {
        $mentions = array_map($whole_name, $spans($term));
        usort($mentions, fn($a, $b) => $a[0] <=> $b[0] ?: $b[1] <=> $a[1]);
        foreach ($mentions as [$start, $end]) {
            foreach (array_merge($bold, $added) as [$from, $to]) {
                if ($start >= $from && $end <= $to) {
                    continue 3;
                }
            }
            if (!array_filter($closed, fn($range) => $start < $range[1] && $end > $range[0])) {
                $added[] = $closed[] = [$start, $end];
                break;
            }
        }
    }

    rsort($added);
    foreach ($added as [$start, $end]) {
        $from = mb_strlen(substr($folded, 0, $start));
        $length = mb_strlen(substr($folded, $start, $end - $start));
        $text = mb_substr($text, 0, $from) . '**' . mb_substr($text, $from, $length) . '**' . mb_substr($text, $from + $length);
    }
    return $text;
}

// Favori « Ajouter à mes candidatures » : envoie la page ouverte à quick_add_job.php.
function get_bookmarklet()
{
    return 'javascript:(function(){var f=document.createElement("form");'
        . 'f.method="POST";f.target="_blank";'
        . 'f.action="' . BO_BASE_URL . '/quick_add_job.php";'
        . 'function a(n,v){var i=document.createElement("input");i.type="hidden";i.name=n;i.value=v;f.appendChild(i);}'
        . 'a("url",location.href);a("title",document.title);a("text",document.body.innerText.slice(0,20000));'
        . 'document.body.appendChild(f);f.submit();f.remove();'
        . '})();';
}

// ============================================================
// Écriture
// ============================================================

if (isset($_POST['save_job_posting'])) {
    $id_posting = (int) post('id_posting') ?: null;
    $values = [
        'title' => post('title'),
        'company' => post('company'),
        'url' => post('url'),
        'source' => mb_substr(post('source'), 0, 64),
        'location' => post('location'),
        'description' => post('description'),
        'notes' => post('notes'),
        'found_at' => post('found_at') ?: date('Y-m-d'),
        'applied_at' => post('applied_at') ?: null,
        'deadline' => post('deadline') ?: null,
    ];

    if ($values['title'] === '' || $values['company'] === '') {
        form_failed("Le poste et l'entreprise sont obligatoires.");
    } elseif (can_save('job_postings', 'id_posting', $id_posting)) {
        $id = save_row('job_postings', 'id_posting', $id_posting, $values);
        flash('success', $id_posting ? 'Candidature enregistrée.' : 'Candidature ajoutée.');
        redirect_to('views_job_board', ['id' => $id]);
    }
}

if (isset($_POST['update_job_status'])) {
    $id = (int) post('id_posting');
    $status = post('status');
    if (isset(JOB_STATUSES[$status]) && can_save('job_postings', 'id_posting', $id)) {
        $applied_at_sql = $status === 'applied' ? ", applied_at = COALESCE(applied_at, CURDATE())" : "";
        $db->prepare("UPDATE job_postings SET status = :status $applied_at_sql WHERE id_posting = :id")
           ->execute(['status' => $status, 'id' => $id]);
        flash('success', 'Étape : ' . JOB_STATUSES[$status] . '.');
        redirect_to('views_job_board', ['id' => $id] + (isset($_GET['all']) ? ['all' => 1] : []));
    }
}

if (isset($_POST['create_cv'])) {
    $posting = get_job_posting((int) post('id_posting'));
    if (!$posting) {
        form_failed("Cette candidature n'existe plus.");
    } else {
        // Un double clic ne doit pas écraser un CV déjà retouché.
        if (!get_cv_document($posting->id_posting)) {
            save_cv_document($posting->id_posting, targeted_cv($posting, base_cv_for($posting)));
            flash('success', 'CV ciblé prêt.');
        }
        redirect_to('views_job_board', ['id' => $posting->id_posting]);
    }
}

// Complète un CV ciblé déjà préparé : compétences demandées, titre du poste.
if (isset($_POST['update_cv'])) {
    $posting = get_job_posting((int) post('id_posting'));
    $cv = $posting ? get_cv_document($posting->id_posting) : null;
    if (!$cv) {
        form_failed("Ce CV ciblé n'existe plus.");
    } else {
        $skills = match_posting($posting, $cv)['to_add'];
        $headline = headline_to_set($posting, $cv, get_base_cv($cv['lang']));
        if ($skills || $headline !== '') {
            $cv = add_skills($cv, $skills);
            $cv['headline'] = $headline !== '' ? $headline : $cv['headline'];
            save_cv_document($posting->id_posting, $cv);
            flash('success', 'CV ciblé mis à jour.');
        }
        redirect_to('views_job_board', ['id' => $posting->id_posting]);
    }
}
