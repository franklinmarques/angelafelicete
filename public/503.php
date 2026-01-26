<?php

if (in_array($_SERVER['PHP_SELF'], [$_SERVER['REQUEST_URI'], $_SERVER['REQUEST_URI'] . '.php']) && is_file('404.php')) {
    require_once('404.php');
    exit;
}

http_response_code(503);

$headers = apache_request_headers();
$isAjaxRequest = strtolower($headers['X-Requested-With'] ?? '') === 'xmlhttprequest';
$isJsonRequest = strtolower($headers['Content-Type'] ?? '') === 'application/json';

if ($isAjaxRequest || $isJsonRequest) {
    die;
}

?>

    <div class="container text-center" style="height: calc(100vh - 235px);">
        <h1 class="fw-normal display-1 mb-1">503</h1>
        <h4>Site em manutenção, volte mais tarde.</h4>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>