# AcademyOS 360 — versión integrada de desarrollo 0.3

## Requisitos
PHP 8.1 o superior con pdo_mysql, MySQL 8.0.16 o superior, navegador moderno. En Windows 10/11 instale PHP y MySQL y añada sus ejecutables al PATH; en Linux Mint puede instalar PHP y su extensión MySQL con `sudo apt install php-cli php-mysql` y disponer de un servidor MySQL 8 compatible. Apache es opcional para la prueba local.

## Base de datos
En MySQL Workbench, conectado como administrador de MySQL, ejecute en orden los archivos de database/: 00, 01, 02 y, para verificar, 03. Utilice una base nueva; no repita los INSERT sobre datos existentes.
Cree un usuario local de aplicación con una contraseña propia (reemplace CLAVE_LOCAL):
```sql
CREATE USER 'academyos_app'@'127.0.0.1' IDENTIFIED BY 'CLAVE_LOCAL';
GRANT SELECT, INSERT, UPDATE ON academyos.* TO 'academyos_app'@'127.0.0.1';
```
## Configuración y ejecución
Abra una terminal en la raíz del proyecto. En PowerShell:
```powershell
$env:DB_HOST='127.0.0.1'
$env:DB_USER='academyos_app'
$env:DB_PASSWORD='CLAVE_LOCAL'
```
En Linux Mint (Bash):
```bash
export DB_HOST=127.0.0.1 DB_USER=academyos_app
read -rs -p 'Contraseña MySQL: ' DB_PASSWORD; export DB_PASSWORD; echo
```
Active el administrador de demostración con `php bin/activar_admin.php admin@example.invalid`. Introduzca una contraseña propia de 12 a 72 caracteres y termine la entrada con Ctrl+D en Linux o Ctrl+Z seguido de Enter en Windows. No reutilice contraseñas reales. Las otras cuentas de prueba permanecen inactivas.
Ejecute `php -S 127.0.0.1:8000 -t public` y abra http://127.0.0.1:8000/app.html. Compruebe la conexión en http://127.0.0.1:8000/index.php?action=health. Inicie sesión con el correo de demostración y la contraseña elegida.
Para Apache configure DocumentRoot exclusivamente en public/ y las variables de entorno del proceso PHP. No exponga src/, bin/ ni database/. Use HTTPS antes de cualquier publicación.

## Alcance y pendientes
Paquete integrado de los archivos previos, sin afirmar que el software esté terminado. CSS propio, no Bootstrap. Faltan operaciones de eliminación, edición de usuarios, exportación de reportes, validaciones adicionales, separación MVC completa y pruebas reales de MySQL y navegador. El servidor PHP integrado es solo para desarrollo. No publicar en producción sin revisar seguridad y permisos. BACKEND.md y FRONTEND.md conservan las notas originales.
