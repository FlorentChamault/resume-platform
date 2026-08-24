<?php
include 'functions.php';

enforce_ip_block_or_403();

$label = trim($_POST['label'] ?? '');
if ($label !== '') {
    log_click($label);
}

http_response_code(204);
