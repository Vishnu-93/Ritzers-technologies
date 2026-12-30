<?php
// Local settings can be kept outside source control in config.local.php.
$localConfig = __DIR__ . '/config.local.php';
$overrides = is_file($localConfig) ? require $localConfig : [];
$overrides = is_array($overrides) ? $overrides : [];

return array_replace([
    'db_host' => getenv('RITZERS_DB_HOST') ?: '127.0.0.1',
    'db_name' => getenv('RITZERS_DB_NAME') ?: 'ritzers',
    'db_user' => getenv('RITZERS_DB_USER') ?: 'root',
    'db_pass' => getenv('RITZERS_DB_PASS') ?: '',
    'owner_setup_key' => getenv('RITZERS_SETUP_KEY') ?: '',
    'contact_email' => 'ritzers@gmail.com',
    'whatsapp' => '',
    'site_url' => '',
], $overrides);
