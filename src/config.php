<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Dotenv\Dotenv;

(new Dotenv())->load(__DIR__ . '/../.env');

define('JWT_SECRET', $_ENV['JWT_SECRET'] ?? throw new RuntimeException('JWT_SECRET manquant'));
define('JWT_TTL', (int)($_ENV['JWT_TTL'] ?? 900));