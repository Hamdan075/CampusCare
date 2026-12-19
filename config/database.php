<?php
// XAMPP defaults. Change these if your local MySQL settings differ.
return [
    'host' => '127.0.0.1',
    'port' => getenv('CAMPUS_PORT') ?: 3306,
    'user' => 'root',
    'password' => '',
];
