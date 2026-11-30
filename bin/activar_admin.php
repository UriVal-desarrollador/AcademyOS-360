<?php
require __DIR__.'/../src/db.php';
if(PHP_SAPI!=='cli') exit;
$correo=$argv[1] ?? ''; if(!filter_var($correo,FILTER_VALIDATE_EMAIL)) exit("Uso: php bin/activar_admin.php correo\n");
$clave=rtrim(stream_get_contents(STDIN),"\r\n"); if(strlen($clave)<12) exit("Clave mínima: 12 caracteres\n");
$q=db()->prepare("UPDATE usuario u JOIN rol r ON r.id=u.rol_id SET u.clave_hash=?,u.activo=1 WHERE u.correo=? AND LOWER(r.nombre)='administrador'"); $q->execute([password_hash($clave,PASSWORD_DEFAULT),$correo]); echo 'Filas actualizadas: '.$q->rowCount().PHP_EOL;
