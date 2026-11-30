<?php
function query(string $sql,array $args=[]): PDOStatement {$s=db()->prepare($sql);$s->execute($args);return $s;}
function rows(string $sql,array $args=[]): array {return query($sql,$args)->fetchAll();}
function need(array $d,string $k): string {if(!isset($d[$k])||!is_scalar($d[$k])||trim((string)$d[$k])==='') reply(422,['error'=>'Campo requerido: '.$k]);return trim((string)$d[$k]);}
function modules(string $action,string $method,array $u): void {
 $role=$u['rol']; $uid=$u['id']; $d=[];
 if($method==='POST'){ $d=json_decode(file_get_contents('php://input'),true);if(!is_array($d))reply(400,['error'=>'JSON inválido']); }
 $admin=['estudiante'=>['nombre','documento','nacimiento'],'acudiente'=>['nombre','telefono','usuario_id'],'personal'=>['nombre','cargo','usuario_id'],'categoria'=>['nombre'],'matricula'=>['estudiante_id','categoria_id','periodo','estado'],'estudiante_acudiente'=>['estudiante_id','acudiente_id','parentesco']];
 if($role==='Administrador' && isset($admin[$action])){
  $fields=$admin[$action];
  if($method==='GET')reply(200,rows("SELECT * FROM `$action` LIMIT 500"));
  if($method==='POST'){
   $v=[];foreach($fields as $f)$v[]=($f==='usuario_id' && empty($d[$f]))?null:need($d,$f);
   if(isset($d['id']) && $action!=='estudiante_acudiente'){ $set=implode(',',array_map(fn($f)=>"`$f`=?",$fields));query("UPDATE `$action` SET $set WHERE id=?",[...$v,need($d,'id')]);reply(200,['estado'=>'actualizado']); }
   query("INSERT INTO `$action` (`".implode('`,`',$fields)."`) VALUES (".implode(',',array_fill(0,count($fields),'?')).")",$v);reply(201,['estado'=>'creado']);
  }
 }
 if($role==='Administrador' && $action==='usuario'){
  if($method==='GET')reply(200,rows('SELECT id,rol_id,correo,activo FROM usuario'));
  if($method==='POST'){ $email=need($d,'correo');$pw=need($d,'clave');if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pw)<12||strlen($pw)>72)reply(422,['error'=>'Correo o contraseña inválidos']);query('INSERT INTO usuario (rol_id,correo,clave_hash,activo) VALUES (?,?,?,1)',[need($d,'rol_id'),$email,password_hash($pw,PASSWORD_DEFAULT)]);reply(201,['estado'=>'creado']); }
 }
 if($role==='Administrador' && $action==='rol' && $method==='GET')reply(200,rows('SELECT * FROM rol'));
 if($role==='Profesor'){
  $p=query('SELECT id FROM personal WHERE usuario_id=?',[$uid])->fetchColumn();if(!$p)reply(403,['error'=>'Profesor sin vínculo']);
  if($action==='horario'){
   if($method==='GET')reply(200,rows('SELECT * FROM horario WHERE personal_id=?',[$p]));
   if($method==='POST'){query('INSERT INTO horario (categoria_id,personal_id,dia,inicio,fin,lugar) VALUES (?,?,?,?,?,?)',[need($d,'categoria_id'),$p,need($d,'dia'),need($d,'inicio'),need($d,'fin'),need($d,'lugar')]);reply(201,['estado'=>'creado']);}
  }
  if($action==='sesion'){
   if($method==='GET')reply(200,rows('SELECT s.* FROM sesion s JOIN horario h ON h.id=s.horario_id WHERE h.personal_id=?',[$p]));
   if($method==='POST'){ $h=need($d,'horario_id');if(!query('SELECT id FROM horario WHERE id=? AND personal_id=?',[$h,$p])->fetchColumn())reply(403,['error'=>'Horario no autorizado']);query('INSERT INTO sesion (horario_id,fecha,objetivo) VALUES (?,?,?)',[$h,need($d,'fecha'),need($d,'objetivo')]);reply(201,['estado'=>'creado']);}
  }
  if($action==='asistencia'){
   if($method==='GET')reply(200,rows('SELECT a.* FROM asistencia a JOIN sesion s ON s.id=a.sesion_id JOIN horario h ON h.id=s.horario_id WHERE h.personal_id=?',[$p]));
   if($method==='POST'){ $s=need($d,'sesion_id');$m=need($d,'matricula_id');$e=need($d,'estado');if(!in_array($e,['Presente','Ausente','Justificada'],true))reply(422,['error'=>'Estado inválido']);if(!query("SELECT m.id FROM matricula m JOIN horario h ON h.categoria_id=m.categoria_id JOIN sesion s ON s.horario_id=h.id WHERE s.id=? AND m.id=? AND h.personal_id=? AND m.estado='Activa'",[$s,$m,$p])->fetchColumn())reply(403,['error'=>'Matrícula o sesión no autorizada']);query('INSERT INTO asistencia VALUES (?,?,?) ON DUPLICATE KEY UPDATE estado=?',[$s,$m,$e,$e]);reply(200,['estado'=>'registrado']);}
  }
 }
 $saldo='SELECT o.*, o.valor-COALESCE((SELECT SUM(p.valor) FROM pago p WHERE p.obligacion_id=o.id),0) AS saldo FROM obligacion o';
 if($role==='Tesorero'){
  if($action==='obligacion' || $action==='pago'){
   if($method==='GET')reply(200,rows("SELECT * FROM `$action` LIMIT 500"));
   if($method==='POST'){
    $v=need($d,'valor');if(!preg_match('/^\d{1,10}(\.\d{1,2})?$/D',$v)||(float)$v<=0)reply(422,['error'=>'Valor inválido']);
    if($action==='obligacion'){query('INSERT INTO obligacion (matricula_id,concepto,vencimiento,valor) VALUES (?,?,?,?)',[need($d,'matricula_id'),need($d,'concepto'),need($d,'vencimiento'),$v]);reply(201,['estado'=>'creado']);}
    $id=need($d,'obligacion_id');db()->beginTransaction();$o=query('SELECT valor FROM obligacion WHERE id=? FOR UPDATE',[$id])->fetchColumn();if($o===false){db()->rollBack();reply(404,['error'=>'Obligación inexistente']);}$ok=query('SELECT CAST(? AS DECIMAL(12,2)) <= CAST(? AS DECIMAL(12,2))-COALESCE(SUM(valor),0) FROM pago WHERE obligacion_id=?',[$v,$o,$id])->fetchColumn();if(!$ok){db()->rollBack();reply(422,['error'=>'El pago supera el saldo']);}query('INSERT INTO pago (obligacion_id,usuario_id,fecha,valor) VALUES (?,?,NOW(),?)',[$id,$uid,$v]);db()->commit();reply(201,['estado'=>'registrado']);
   }
  }
  if(in_array($action,['saldo','reporte'],true)&&$method==='GET')reply(200,rows($saldo));
 }
 if($role==='Acudiente' && $method==='GET'){
  $link=' JOIN estudiante_acudiente ea ON ea.estudiante_id=m.estudiante_id JOIN acudiente ac ON ac.id=ea.acudiente_id WHERE ac.usuario_id=?';
  if($action==='saldo')reply(200,rows($saldo.' JOIN matricula m ON m.id=o.matricula_id'.$link,[$uid]));
  if($action==='horario')reply(200,rows('SELECT DISTINCT h.* FROM horario h JOIN matricula m ON m.categoria_id=h.categoria_id'.$link." AND m.estado='Activa'",[$uid]));
  if($action==='asistencia')reply(200,rows('SELECT a.*,s.fecha FROM asistencia a JOIN sesion s ON s.id=a.sesion_id JOIN matricula m ON m.id=a.matricula_id'.$link,[$uid]));
 }
 reply(403,['error'=>'Operación no autorizada o no disponible']);
}
