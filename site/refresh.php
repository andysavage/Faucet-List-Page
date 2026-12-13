<?php
/**
 * Analytics refresh wrapper.
 * Called by the Refresh button in stats.html.
 * Runs analytics.php in-process so the token never appears in a URL or a log.
 * Only the token is passed on; the caller's query options (rotate, append...)
 * are ignored. At most one run per 5 minutes.
 */

$tokenFile = getenv('ANALYTICS_TOKEN_FILE') ?: '/home/faucetlist/.analytics-token';
$stampFile = dirname(getenv('LOGGER_LOG_FILE') ?: __DIR__ . '/access.log') . '/.analytics-refresh-last';

header('Content-Type: application/json');

if (is_readable($stampFile) && time() - (int) file_get_contents($stampFile) < 300) {
    http_response_code(429);
    exit(json_encode(['ok' => false, 'output' => 'Refreshed recently; try again in a few minutes.']));
}
file_put_contents($stampFile, (string) time(), LOCK_EX);

$_GET = ['token' => is_readable($tokenFile) ? trim(file_get_contents($tokenFile)) : ''];
ob_start();
include __DIR__ . '/analytics.php';
$result = ob_get_clean();

header('Content-Type: application/json');
echo json_encode([
    'ok'     => true,
    'output' => trim($result),
]);
