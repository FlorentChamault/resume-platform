<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// ============================================================
// Vocabulaire bilingue du matching : nom affiché => autres façons de l'écrire,
// en anglais et en français. Une annonce en français peut ainsi être comparée
// à un CV en anglais, et l'inverse. Accents et pluriels en « s » sont gérés par
// cites(). Une forme qui commence par « ~ » est une expression régulière.
// ============================================================

// Outils et pratiques précises : cherchés dans les exigences et les missions.
const CV_TOOLS = [
    // Cloud
    'AWS' => ['Amazon Web Services', 'AWS Cloud'], 'GCP' => ['Google Cloud', 'Google Cloud Platform'], 'Azure' => ['Microsoft Azure'],
    'OVHcloud' => ['OVH'], 'DigitalOcean' => [], 'Cloudflare' => [], 'OpenStack' => [], 'Oracle Cloud' => ['OCI'], 'IBM Cloud' => [],
    'EC2' => [], 'S3' => [], 'RDS' => [], 'IAM' => ['identity and access management', 'gestion des identités et des accès', 'gestion des accès et des identités'],
    'VPC' => [], 'Lambda' => ['AWS Lambda'], 'ECS' => ['Fargate'], 'CloudFormation' => [], 'CloudWatch' => [], 'CloudFront' => [], 'Route 53' => ['Route53'], 'DynamoDB' => [],
    'AWS CDK' => [], 'Cloud Run' => [], 'Cloud SQL' => [], 'Cloud Functions' => [], 'Pub/Sub' => ['PubSub'], 'BigQuery' => [], 'Firestore' => [], 'Compute Engine' => [],
    'Workload Identity Federation' => ['Workload Identity'], 'Azure DevOps' => [], 'Bicep' => [], 'Entra ID' => ['Azure AD', 'Azure Active Directory'],
    'Serverless' => ['sans serveur'],
    // Conteneurs
    'Kubernetes' => ['K8s', 'Kube'], 'GKE' => ['Google Kubernetes Engine'], 'EKS' => ['Elastic Kubernetes Service'], 'AKS' => ['Azure Kubernetes Service'],
    'K3s' => [], 'OpenShift' => [], 'Rancher' => [], 'Docker' => ['Docker Compose'], 'Podman' => [], 'containerd' => [], 'Helm' => ['Helm charts'], 'Kustomize' => [],
    'Istio' => [], 'Linkerd' => [], 'Envoy' => [], 'Cilium' => [], 'Karpenter' => [], 'Nomad' => [], 'Service mesh' => ['maillage de services'], 'Harbor' => [],
    // Infrastructure as Code
    'Infrastructure as Code' => ['IaC', 'infrastructure-as-code', 'infrastructure en tant que code', 'infrastructure sous forme de code', 'infrastructure par le code'],
    'Terraform' => [], 'Terragrunt' => [], 'OpenTofu' => [], 'Pulumi' => [], 'Crossplane' => [], 'Ansible' => [], 'AWX' => ['Ansible Tower', 'Ansible Automation Platform'],
    'Puppet' => [], 'Chef' => ['~\bChef\b(?!\s+(?:de|des|du|d\'))'], 'SaltStack' => [], 'Packer' => [], 'Vagrant' => [],
    // Livraison
    'CI/CD' => ['CICD', 'CI-CD', 'CI / CD', 'CI/CD pipelines', 'pipelines CI/CD', 'continuous integration', 'continuous delivery', 'continuous deployment',
        'intégration continue', 'déploiement continu', 'livraison continue'],
    'GitOps' => [], 'Argo CD' => ['ArgoCD', 'Argo-CD'], 'Flux' => ['FluxCD', 'Flux CD', '~\bFlux\b(?!\s+(?:de|des|du)\b)'], 'GitHub Actions' => ['Github Action'], 'GitHub' => [], 'GitLab' => [],
    'GitLab CI/CD' => ['GitLab CI', 'GitLab-CI', 'GitLab Runners'], 'Jenkins' => [], 'CircleCI' => ['Circle CI'], 'Travis CI' => [], 'TeamCity' => [], 'Bamboo' => [],
    'Bitbucket' => ['Bitbucket Pipelines'], 'Tekton' => [], 'Spinnaker' => [], 'Harness' => ['~\bHarness\b(?!\s+(?:the|our|your|a|an|and)\b)'], 'Automic' => [], 'Git' => [], 'Artifactory' => ['JFrog Artifactory', 'JFrog'],
    'Nexus' => ['Sonatype Nexus'], 'SonarQube' => ['Sonar'], 'Backstage' => [], 'ServiceNow' => [], 'Jira' => [], 'Confluence' => [],
    'Plateforme interne' => ['internal developer platform', 'IDP', 'platform engineering', 'ingénierie de plateforme'],
    // Observabilité
    'Prometheus' => [], 'Grafana' => [], 'Alertmanager' => [], 'Datadog' => [], 'Dynatrace' => [], 'New Relic' => [], 'Nagios' => [], 'Zabbix' => [], 'Centreon' => [],
    'ELK' => ['ELK Stack', 'Elastic Stack'], 'Elasticsearch' => [], 'OpenSearch' => [], 'Logstash' => [], 'Kibana' => [], 'Splunk' => [], 'Loki' => [], 'Tempo' => ['Grafana Tempo'],
    'Jaeger' => [], 'OpenTelemetry' => ['OTel'], 'PagerDuty' => [], 'Opsgenie' => [], 'Sentry' => [],
    // Sécurité
    'HashiCorp Vault' => ['Vault', 'HCP Vault'], 'Secrets Manager' => ['AWS Secrets Manager'], 'Keycloak' => [], 'Okta' => [], 'OIDC' => ['OpenID Connect'], 'OAuth' => ['OAuth2', 'OAuth 2.0'],
    'SAML' => [], 'SSO' => ['single sign-on', 'authentification unique'], 'SSL/TLS' => ['TLS', 'SSL', 'TLS/SSL'], 'WAF' => [], 'SAST' => [], 'DAST' => [], 'Trivy' => [], 'Snyk' => [],
    'Anchore' => [], 'Falco' => [], 'OPA' => ['Open Policy Agent'], 'Kyverno' => [], 'DevSecOps' => [], 'CVE' => [], 'SOC 2' => ['SOC2'], 'ISO 27001' => [], 'PCI DSS' => ['PCI-DSS', 'PCI'],
    'Zero Trust' => ['confiance zéro'],
    // Systèmes et réseau
    'Linux' => ['Unix', 'Ubuntu', 'Debian', 'Red Hat', 'RHEL', 'CentOS'], 'Windows Server' => ['Windows'], 'Active Directory' => [], 'PowerShell' => [], 'VMware' => ['vSphere', 'vCenter'],
    'Proxmox' => [], 'NGINX' => [], 'Apache' => [], 'HAProxy' => [], 'Traefik' => [], 'Caddy' => [], 'Kong' => [], 'Varnish' => [], 'Cisco' => [], 'DNS' => [], 'TCP/IP' => [], 'VPN' => [], 'BGP' => [],
    'MPLS' => [], 'CDN' => [], 'Load balancing' => ['load balancer', 'répartition de charge', 'équilibrage de charge', 'répartiteur de charge'],
    // Langages et cadres
    'Python' => [], 'Go' => ['Golang', '~\bGo\b(?=\s*(?:[,/).;]|and\b|or\b|et\b|ou\b|$))'], 'Bash' => ['Shell', 'shell script', 'shell scripting', 'Bash/Shell', 'Shell/Bash'],
    'Java' => [], 'JavaScript' => [], 'TypeScript' => [], 'Node.js' => ['NodeJS', 'Node JS'], 'PHP' => [], 'Ruby' => [], 'Rust' => [], 'C#' => [], '.NET' => ['dotnet', '.NET Core'], 'C++' => [],
    'Scala' => [], 'Kotlin' => [], 'Groovy' => [], 'Perl' => [], 'SQL' => [], 'YAML' => [], 'React' => ['React.js', 'ReactJS', '~\bReact\b(?!\s+(?:to|quickly|swiftly|rapidly)\b)'], 'Angular' => [], 'Vue.js' => ['VueJS'],
    'Next.js' => ['NextJS'], 'Django' => [], 'Flask' => [], 'FastAPI' => [], 'Laravel' => [], 'Symfony' => [], 'Spring Boot' => [], 'GraphQL' => [], 'API REST' => ['REST API', 'RESTful', 'RESTful API'],
    // Données et IA
    'PostgreSQL' => ['Postgres'], 'MySQL' => ['MariaDB'], 'MongoDB' => [], 'Redis' => [], 'Memcached' => [], 'Cassandra' => [], 'Kafka' => ['Apache Kafka'], 'RabbitMQ' => [], 'SQL Server' => ['MSSQL'],
    'Snowflake' => [], 'Databricks' => [], 'Airflow' => ['Apache Airflow'], 'Spark' => ['Apache Spark'], 'dbt' => [], 'TimescaleDB' => [],
    'IA générative' => ['generative AI', 'GenAI', 'Gen AI', 'LLM', 'large language model', 'grands modèles de langage'], 'MLOps' => [], 'Vertex AI' => [], 'Gemini' => [], 'OpenAI' => [],
    'Claude' => ['Claude Code'], 'SageMaker' => [], 'Bedrock' => ['Amazon Bedrock'],
    // Méthodes
    'Agile' => ['agilité', 'Scrum', 'Kanban', 'méthodologies agiles', 'méthodes agiles'], 'SRE' => ['site reliability', 'site reliability engineering'],
    'FinOps' => ['cloud cost optimization', 'cost optimization', 'optimisation des coûts'], 'ITIL' => [], 'SLO' => ['SLI', 'SLA'],
];

// Thèmes plus larges : cherchés seulement dans les exigences, où « security »
// ou « network » désigne bien une attente.
const CV_TOPICS = [
    'Cloud public' => ['public cloud', 'cloud platform', 'cloud provider', 'cloud vendor', 'cloud service provider', 'cloud technologies', 'cloud solution', 'cloud infrastructure', 'cloud computing',
        'cloud environment', 'cloud engineering', 'nuage public', 'infonuagique', 'plateforme cloud', 'environnement cloud', 'fournisseur cloud', 'infrastructure cloud', 'technologies cloud', 'solutions cloud'],
    'Orchestration de conteneurs' => ['container orchestration', 'orchestration', 'orchestrateur de conteneurs'],
    'Conteneurs' => ['container', 'containerization', 'containerisation', 'containerized', 'conteneur', 'conteneurisation', 'conteneurisé'],
    'Gestion de configuration' => ['configuration management', 'gestion des configurations', 'gestion de la configuration'],
    'Gestion des secrets' => ['secrets management', 'secret management', 'gestion de secrets'],
    'Monitoring' => ['surveillance', 'monitoring and alerting', 'alerting', 'alertes', 'alerte', 'outils de supervision'],
    'Observabilité' => ['observability'], 'Journalisation' => ['logging', 'logs', 'log management', 'gestion des journaux'],
    'Réponse aux incidents' => ['incident response', 'incident management', 'gestion des incidents', "gestion d'incidents", 'résolution des incidents', 'troubleshooting', 'dépannage'],
    'Astreinte' => ['on-call', 'on call', 'de garde', 'service de garde', 'disponibilité 24/7'],
    'Réseau' => ['network', 'networking', 'réseaux', 'réseautique', 'réseautage'], 'Sécurité' => ['security', 'cybersecurity', 'cybersécurité'],
    'Bases de données' => ['database', 'base de données', 'database administration'],
    'Automatisation' => ['automation', 'automating', 'automate', 'automated', 'automatiser'], 'Scripts' => ['script', 'scripting', 'écriture de scripts'],
    'Haute disponibilité' => ['high availability', 'highly available', 'high-availability'],
    'Microservices' => ['micro-services', 'microservice'], 'Documentation' => ['documenter', 'technical documentation', 'documentation technique'],
    'Contrôle de version' => ['version control', 'source control', 'gestion de versions', 'gestion du code source'],
    'SaaS' => [], 'DevOps' => ['opérations de développement'], 'Administration système' => ['system administration', 'systems administration', 'administration de systèmes', 'administrateur système'],
    'Diplôme' => ['bachelor', "bachelor's degree", 'university degree', 'degree in', 'diploma', 'baccalauréat', 'diplôme universitaire', 'formation universitaire', '~\bDEC\b', 'BTS'],
    'Anglais' => ['English', 'bilingual', 'bilingue', 'bilinguisme'], 'Français' => ['French', 'bilingual', 'bilingue', 'bilinguisme'],
];

// Un outil précis prouve un thème : Kubernetes couvre « container orchestration ».
const CV_IMPLIED = [
    'Cloud public' => ['AWS', 'GCP', 'Azure'], 'Orchestration de conteneurs' => ['Kubernetes'], 'Conteneurs' => ['Docker', 'Kubernetes'],
    'Infrastructure as Code' => ['Terraform', 'Pulumi', 'OpenTofu', 'CloudFormation'], 'Gestion de configuration' => ['Ansible', 'Puppet', 'Chef'],
    'Gestion des secrets' => ['HashiCorp Vault', 'Secrets Manager'], 'CI/CD' => ['GitLab CI/CD', 'Jenkins', 'GitHub Actions', 'Argo CD'], 'GitOps' => ['Argo CD', 'Flux'],
    'Monitoring' => ['Prometheus', 'Nagios', 'Datadog', 'Dynatrace', 'Zabbix'], 'Observabilité' => ['Prometheus', 'Grafana', 'Datadog', 'Dynatrace'], 'Journalisation' => ['ELK', 'Splunk', 'Loki'],
    'Scripts' => ['Bash', 'Python', 'PowerShell'], 'Bases de données' => ['Cloud SQL', 'RDS', 'MySQL', 'PostgreSQL', 'MongoDB', 'Firestore'],
    'Contrôle de version' => ['Git', 'GitLab', 'GitHub'], 'Git' => ['GitLab', 'GitHub'], 'GitLab' => ['GitLab CI/CD'], 'GitHub' => ['GitHub Actions'],
    'Kubernetes' => ['GKE', 'EKS', 'AKS', 'K3s', 'OpenShift'], 'IAM' => ['Keycloak', 'OIDC'], 'IA générative' => ['Gemini', 'Claude', 'OpenAI', 'Vertex AI'],
    'Administration système' => ['Linux'], 'Automatisation' => ['Ansible', 'Terraform'], 'Diplôme' => ['~(?<!Scrum )\bMaster\b', '~\bLicence\b'], 'SRE' => ['SLO'],
];

// Se prouve par un diplôme ou à l'entretien, pas par une expérience.
const CV_UNPROVABLE = ['Diplôme', 'Anglais', 'Français'];

// Noms qui sont aussi des mots courants : la majuscule est exigée.
const CV_CASED = ['vault', 'spark', 'react', 'puppet', 'packer', 'harness', 'harbor', 'backstage', 'nomad', 'envoy', 'rancher', 'shell', 'bamboo', 'confluence', 'tempo', 'sentry',
    'lambda', 'gemini', 'claude', 'snowflake', 'apache', 'nexus', 'bedrock', 'sonar', 'groovy', 'angular', 'flask', 'scala'];

// Noms dont la forme courte est un mot courant (« go », « chef de projet »,
// « flux de données ») : seule leur expression régulière compte.
const CV_AMBIGUOUS = ['Go', 'Chef', 'Harness', 'React', 'Flux'];

// Forme affichée d'un terme, s'il est connu sous un autre nom.
function canonical_term($term)
{
    static $names = null;
    if ($names === null) {
        foreach (CV_TOPICS + CV_TOOLS as $name => $forms) {
            foreach ([$name, ...$forms] as $form) {
                $names[mb_strtolower(fold_accents($form))] ??= $name;
            }
        }
        // « English » et « bilingual » désignent plusieurs entrées.
        unset($names['bilingual'], $names['bilingue'], $names['bilinguisme']);
    }
    return $names[mb_strtolower(fold_accents(trim($term)))] ?? trim($term);
}

// Même texte sans accents, apostrophes droites. Les majuscules restent.
function fold_accents($text)
{
    static $cache = [];
    if (count($cache) > 2000) {
        $cache = [];
    }
    return $cache[$text] ??= strtr(preg_replace('/\p{Mn}+/u', '', Normalizer::normalize((string) $text, Normalizer::FORM_D) ?: (string) $text), ['’' => "'", "\u{00A0}" => ' ', "\u{2011}" => '-']);
}

// $text sans les mentions de $term : sert à voir ce qui y reste cité.
function without_term($text, $term)
{
    $forms = array_filter([$term, ...(CV_TOOLS[$term] ?? CV_TOPICS[$term] ?? [])], fn($form) => $form[0] !== '~');
    usort($forms, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
    $forms = array_map(fn($form) => preg_quote(fold_accents($form), '/'), $forms);
    return preg_replace('/(?<![\p{L}\p{N}])(?:' . implode('|', $forms) . ')s?(?![\p{L}\p{N}])/iu', ' ', fold_accents($text));
}

// Mentions de $term dans $text, sous l'une de ses formes, en mot entier :
// [[position en octets dans le texte sans accents, mention], ...].
function term_mentions($text, $term, $only_first = false)
{
    static $lower = ['', ''];
    $text = fold_accents($text);
    if ($lower[0] !== $text) {
        $lower = [$text, mb_strtolower($text)];
    }
    $mentions = [];
    foreach ([$term, ...(CV_TOOLS[$term] ?? CV_TOPICS[$term] ?? [])] as $form) {
        if (in_array($form, CV_AMBIGUOUS, true)) {
            continue;
        }
        $is_cased = false;
        if ($form[0] === '~') {
            $pattern = '#' . str_replace('#', '\#', substr($form, 1)) . '#um';
        } else {
            $form = fold_accents($form);
            $small = mb_strtolower($form);
            // Écarte vite l'absence, de loin le cas le plus courant.
            if (!str_contains($lower[1], $small)) {
                continue;
            }
            $plural = mb_strlen($form) > 3 && preg_match('/\p{L}$/u', $form) ? 's?' : '';
            $pattern = '/(?<![\p{L}\p{N}])' . preg_quote($form, '/') . $plural . '(?![\p{L}\p{N}]|[+#]|\.\p{L})/iu';
            $is_cased = in_array($small, CV_CASED, true) || (mb_strlen($form) <= 4 && $form !== $small);
        }
        preg_match_all($pattern, $text, $m, PREG_OFFSET_CAPTURE);
        foreach ($m[0] as [$mention, $offset]) {
            if (!$is_cased || preg_match('/\p{Lu}/u', $mention)) {
                $mentions[] = [$offset, $mention];
                if ($only_first) {
                    return $mentions;
                }
            }
        }
    }
    return $mentions;
}

function cites($text, $term)
{
    return (bool) term_mentions($text, $term, true);
}

// Comme cites(), mais un outil précis prouve aussi le thème qu'il illustre.
function covers($text, $term)
{
    foreach ([$term, ...(CV_IMPLIED[$term] ?? [])] as $proof) {
        if (cites($text, $proof)) {
            return true;
        }
    }
    return false;
}
