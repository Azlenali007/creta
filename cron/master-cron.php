<?php
// Master Cron Script
require_once __DIR__ . '/../app/Core/Database.php';

use App\Core\Database;

$db = Database::getInstance();

// Log cron execution
file_put_contents(__DIR__ . '/../storage/logs/cron.log', "[" . date('Y-m-d H:i:s') . "] Master cron executed successfully.\n", FILE_APPEND);

// Clean up old sessions or temporary data if needed
echo "Master cron executed successfully at " . date('Y-m-d H:i:s');
