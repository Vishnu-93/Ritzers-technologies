<?php
// Copy this file to config.local.php and replace the setup key and contact details.
return [
    'db_host' => '127.0.0.1',
    'db_name' => 'ritzers',
    'db_user' => 'root',
    'db_pass' => '',
    // Use a long, random value. This key is required only for the one-time owner setup.
    'owner_setup_key' => 'REPLACE-WITH-A-LONG-RANDOM-SECRET',
    'contact_email' => 'ritzers@gmail.com',
    'whatsapp' => '910000000000', // Country code + number, digits only.
    'site_url' => '', // Set this to your real public HTTPS domain after deployment.
];
