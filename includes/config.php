<?php
require_once __DIR__ . '/../../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(
    dirname(__DIR__, 2)
);

$dotenv->safeLoad();

define("HOSTNAME_DB",$_ENV['HOSTNAME_DB'] ?? 'localhost');
define("USER_DB", $_ENV['USER_DB'] ?? '');
define("PASSWORD_DB", $_ENV['PASSWORD_DB'] ?? '');
define("NAME_DB", $_ENV['NAME_DB'] ?? '');
define("PAYREXX_WEBHOOK_SECRET", $_ENV['PAYREXX_WEBHOOK_SECRET'] ?? '');
?>