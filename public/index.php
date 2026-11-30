<?php
declare(strict_types=1);
require __DIR__.'/../src/db.php';
require __DIR__.'/../src/modulos.php';
ini_set('display_errors','0');
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Strict']);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function reply(int $status,array $data): never {http_response_code($status); echo json_encode($data,JSON_UNESCAPED_UNICODE); exit;}
try {
 $action=$_GET['action'] ?? 'health'; $method=$_SERVER['REQUEST_METHOD'];
 if ($action==='health' && $method==='GET') {db()->query('SELECT 1'); reply(200,['estado'=>'ok']);}
 if ($action==='csrf' && $method==='GET') {reply(200,['csrf'=>$_SESSION['csrf'] ??= bin2hex(random_bytes(32))]);}
 if ($method==='POST' && (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'],$_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) reply(403,['error'=>'Solicitud no autorizada']);
 if ($action==='login' && $method==='POST') {
  $data=json_decode(file_get_contents('php://input'),true); if (!is_array($data) || !is_string($data['correo'] ?? null) || !is_string($data['clave'] ?? null)) reply(400,['error'=>'Datos inválidos']);
  if (($_SESSION['intentos'] ?? 0)>=5 && time()-($_SESSION['ultimo'] ?? 0)<60) reply(429,['error'=>'Intente nuevamente en un minuto']);
  if(time()-($_SESSION['ultimo'] ?? 0)>=60) $_SESSION['intentos']=0;
  $q=db()->prepare('SELECT u.id,u.clave_hash,u.activo,r.nombre AS rol FROM usuario u JOIN rol r ON r.id=u.rol_id WHERE u.correo=?'); $q->execute([$data['correo']]); $u=$q->fetch();
  if (!$u || !$u['activo'] || !password_verify($data['clave'],$u['clave_hash'])) {$_SESSION['intentos']=($_SESSION['intentos'] ?? 0)+1; $_SESSION['ultimo']=time(); reply(401,['error'=>'Credenciales inválidas']);}
  session_regenerate_id(true); $_SESSION=['uid'=>$u['id'],'csrf'=>bin2hex(random_bytes(32))]; reply(200,['rol'=>$u['rol'],'csrf'=>$_SESSION['csrf']]);
 }
 if ($action==='logout' && $method==='POST') {$_SESSION=[]; session_destroy(); reply(200,['estado'=>'sesión cerrada']);}
 if (!isset($_SESSION['uid'])) reply(401,['error'=>'Inicie sesión']);
 $q=db()->prepare('SELECT u.id,u.correo,r.nombre AS rol FROM usuario u JOIN rol r ON r.id=u.rol_id WHERE u.id=? AND u.activo=1'); $q->execute([$_SESSION['uid']]); $u=$q->fetch(); if (!$u) reply(401,['error'=>'Cuenta no disponible']);
 if ($action==='me' && $method==='GET') reply(200,$u);
 modules($action,$method,$u);
} catch(Throwable $e) {error_log($e->getMessage()); reply(500,['error'=>'Error interno']);}
