<?php
declare(strict_types=1);
function db(): PDO {
static $pdo;
return $pdo ??= new PDO('mysql:host='.(getenv('DB_HOST') ?:
'127.0.0.1').';dbname=academyos;charset=utf8mb4', getenv('DB_USER') ?:
'academyos_app', getenv('DB_PASSWORD') ?: '',
[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::
FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
}
