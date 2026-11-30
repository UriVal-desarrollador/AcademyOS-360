-- Datos ficticios. Ejecutar una sola vez sobre tablas vacías.
-- Cuentas inactivas y hashes inutilizables: no son credenciales reales.
USE academyos;
START TRANSACTION;
INSERT INTO rol (id,nombre) VALUES (1,'Administrador'),(2,'Profesor'),(3,'Tesorero'),(4,'Acudiente');
INSERT INTO usuario (id,rol_id,correo,clave_hash,activo) VALUES
(1,1,'admin@example.invalid','NO_LOGIN',0),(2,2,'profesor@example.invalid','NO_LOGIN',0),(3,3,'tesorero@example.invalid','NO_LOGIN',0),(4,4,'acudiente@example.invalid','NO_LOGIN',0);
INSERT INTO estudiante VALUES (1,'Estudiante Demo Uno','DEMO001','2016-05-12'),(2,'Estudiante Demo Dos','DEMO002','2017-03-10');
INSERT INTO acudiente VALUES (1,'Acudiente Demo','0000000000',4);
INSERT INTO estudiante_acudiente VALUES (1,1,'Madre'),(2,1,'Madre');
INSERT INTO personal VALUES (1,'Profesor Demo','Profesor',2),(2,'Tesorero Demo','Tesorero',3),(3,'Administrador Demo','Administrador',1);
INSERT INTO categoria VALUES (1,'2016-2017');
INSERT INTO matricula VALUES (1,1,1,'2026','Activa'),(2,2,1,'2026','Activa');
INSERT INTO obligacion VALUES (1,1,'Mensualidad noviembre','2026-11-30',80000),(2,2,'Mensualidad noviembre','2026-11-30',80000);
INSERT INTO pago VALUES (1,1,3,'2026-11-20 10:00:00',30000);
-- Día ISO: lunes=1, domingo=7.
INSERT INTO horario VALUES (1,1,1,1,'15:00:00','17:00:00','Cancha Demo');
INSERT INTO sesion VALUES (1,1,'2026-11-23','Control de balón');
INSERT INTO asistencia VALUES (1,1,'Presente'),(1,2,'Ausente');
COMMIT;
