<?php
// Copy this file to config.php (same folder, on the hosting) and fill in your database details.
// config.php holds a password: never upload it to GitHub (.gitignore already leaves it out).
return [
    'db_host' => 'localhost',
    'db_name' => '',
    'db_user' => '',
    'db_pass' => '',

    // Optional: also email each lead to this address. It must be a mailbox that works. Leave '' for none.
    'notify_email' => '',
    // The sender of that email. Use a mailbox on your own domain, or it may land in spam.
    'from_email' => '',
];
