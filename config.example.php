<?php
// config.example.php
// Example config file - DO NOT store sensitive values in the repository.
// Copy this file to "config.php" on your server and fill the $ADMIN_PASSWORD_HASH value
// by generating a password hash on the server using PHP's password_hash function.
// Example (run one-time on server or locally using PHP CLI):
// php -r "echo password_hash('YourStrongPasswordHere', PASSWORD_DEFAULT).PHP_EOL;"

// Replace the value below with the generated hash, then save as config.php
$ADMIN_PASSWORD_HASH = 'REPLACE_WITH_PASSWORD_HASH';
$DATA_FILE = __DIR__ . '/data.json';

// production settings - hide errors
ini_set('display_errors', 0);
error_reporting(0);
?>