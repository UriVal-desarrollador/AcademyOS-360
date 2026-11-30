USE academyos;
-- 1. Deben existir 13 tablas.
SELECT COUNT(*) AS tablas FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE';
-- 2. Cuatro roles y sus cuentas.
SELECT r.nombre,u.correo,u.activo FROM rol r LEFT JOIN usuario u ON u.rol_id=r.id;
-- 3. Dos estudiantes vinculados al acudiente.
SELECT e.nombre,a.nombre AS acudiente,ea.parentesco FROM estudiante e JOIN estudiante_acudiente ea ON ea.estudiante_id=e.id JOIN acudiente a ON a.id=ea.acudiente_id;
-- 4. Matrículas por categoría.
SELECT e.nombre,c.nombre AS categoria,m.periodo,m.estado FROM matricula m JOIN estudiante e ON e.id=m.estudiante_id JOIN categoria c ON c.id=m.categoria_id;
-- 5. Saldos esperados: 50000 y 80000.
SELECT o.id,e.nombre,o.valor,COALESCE(SUM(p.valor),0) AS abonado,o.valor-COALESCE(SUM(p.valor),0) AS saldo FROM obligacion o JOIN matricula m ON m.id=o.matricula_id JOIN estudiante e ON e.id=m.estudiante_id LEFT JOIN pago p ON p.obligacion_id=o.id GROUP BY o.id,e.nombre,o.valor;
-- 6. Recaudo esperado: 30000.
SELECT COALESCE(SUM(valor),0) AS recaudo FROM pago;
-- 7. Horario y sesión.
SELECT s.fecha,c.nombre AS categoria,pe.nombre AS profesor,h.inicio,h.fin,h.lugar,s.objetivo FROM sesion s JOIN horario h ON h.id=s.horario_id JOIN categoria c ON c.id=h.categoria_id JOIN personal pe ON pe.id=h.personal_id;
-- 8. Una presencia y una ausencia.
SELECT s.fecha,e.nombre,a.estado FROM asistencia a JOIN sesion s ON s.id=a.sesion_id JOIN matricula m ON m.id=a.matricula_id JOIN estudiante e ON e.id=m.estudiante_id;
-- 9. Inconsistencias de categoría: cero filas esperadas.
SELECT a.* FROM asistencia a JOIN matricula m ON m.id=a.matricula_id JOIN sesion s ON s.id=a.sesion_id JOIN horario h ON h.id=s.horario_id WHERE m.categoria_id<>h.categoria_id;
-- 10. Sobrepagos: cero filas esperadas.
SELECT o.id,o.valor,SUM(p.valor) AS abonado FROM obligacion o JOIN pago p ON p.obligacion_id=o.id GROUP BY o.id,o.valor HAVING SUM(p.valor)>o.valor;
