<?php
// Local recovery configuration. The original is in the encrypted snapshot.
function dtuc_required_env($name) {
    $value = getenv($name);
    if ($value === false || $value === '') {
        throw new RuntimeException('Missing environment variable ' . $name);
    }
    return $value;
}
define('DB_NAME', dtuc_required_env('DTUC_DB_NAME'));
define('DB_USER', dtuc_required_env('DTUC_DB_USER'));
define('DB_PASSWORD', dtuc_required_env('DTUC_DB_PASSWORD'));
define('DB_HOST', getenv('DTUC_DB_HOST') ?: '127.0.0.1');
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', '');

$table_prefix = getenv('DTUC_TABLE_PREFIX') ?: 'dtucwp_';
if (!in_array($table_prefix, array('dtucwp_', 'urbancommonswp_'), true)) {
    throw new RuntimeException('Unknown DTUC table prefix');
}
$local_url = rtrim(dtuc_required_env('DTUC_URL'), '/');
define('WP_HOME', $local_url);
define('WP_SITEURL', $local_url);
define('WP_DEBUG', false);
define('DISALLOW_FILE_MODS', true);
define('DISABLE_WP_CRON', true);
define('WP_HTTP_BLOCK_EXTERNAL', true);
define('AUTOMATIC_UPDATER_DISABLED', true);
if (!defined('ABSPATH')) {
    define('ABSPATH', dirname(__FILE__) . '/');
}
require_once ABSPATH . 'wp-settings.php';
