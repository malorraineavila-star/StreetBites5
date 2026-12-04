<?php
/*
 * StreetBites settings.
 * XAMPP: works as it is. Hosting: copy this file to config.php and fill in your hosting values.
 * config.php is in .gitignore, so passwords never go to GitHub.
 */
return [
    'db_host' => '127.0.0.1',
    'db_port' => 3306,
    'db_name' => 'streetbites',
    'db_user' => 'root',
    'db_pass' => '',

    'admin_user' => 'admin',
    'admin_hash' => '',                    // paste the line from setup-password.php here
    'demo_password' => 'streetbites2026',  // works only on your own computer while admin_hash is empty

    'public_view' => true,                 // false = every page needs a login
];
