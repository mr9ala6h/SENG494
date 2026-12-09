<?php
// Copy this file to config.php and fill in your own values.
// config.php is listed in .gitignore so real passwords never reach the repo.

return [
    'db' => [
        'dsn'      => 'mysql:host=127.0.0.1;port=3306;dbname=clinic_booking;charset=utf8mb4',
        'user'     => 'root',
        'password' => '',
    ],
    // Base path if the app is served from a sub-folder, e.g. '/clinic/public'.
    // Leave empty when public/ is the web root.
    'base_url' => '',
    'app_name' => 'Clinic Booking',
];
