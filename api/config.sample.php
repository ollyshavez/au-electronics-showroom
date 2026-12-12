<?php
// Copy to config.local.php on the live server and fill in the values there.
// config.local.php holds secrets: never commit it or share it.
return [
    'db_host' => 'localhost',
    'db_name' => '',
    'db_user' => '',
    'db_pass' => '',

    // Public address of the store, without a trailing slash.
    'public_url' => 'http://169.239.251.102:442/~kwizera.olivier',

    // NardoPay > Developers > API keys. Leave empty to offer cash on delivery only.
    'nardopay_api_key' => '',
];
