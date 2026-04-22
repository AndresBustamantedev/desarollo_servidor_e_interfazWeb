Sistema de Gestión de Eventos Tecnológicos
==========================================

Proyecto sencillo en PHP + MySQL + Bootstrap 5 (CRUD + login por archivo).

1) Base de datos
----------------
El SQL está en:
sql/eventos_tech.sql

Para probarlo en local con XAMPP:
- Abrimos phpMyAdmin: http://localhost/phpmyadmin
- Se importa la tabla: sql/eventos_tech.sql
- (esto creara la BD eventos_tech, la tabla eventos y mete datos de ejemplo)

2) Conexión a MySQL
-------------------
El archivo con credenciales reales NO se sube al repo:
config/conexion.php está en .gitignore.

Para que funcione (como lo hice yo):
1. Copia config/conexion.example.php y pégalo como config/conexion.php
2. Abre config/conexion.php y pon tu host/usuario/contraseña (y puerto si aplica)
3. Si estás en local con XAMPP, normalmente es:
   host = localhost
   user = root
   pass = (vacío)

En mi caso la base la dejé en remoto, en una instancia de MySQL en un VPS (srv).

3) Login
---------
El login se valida con:
data/usuarios.txt

Formato:
usuario:contraseña

4) Ejecutar en XAMPP
--------------------
1. Copia la carpeta a:
   C:\xampp\htdocs\PROYECTO GESTION EVENTOS
2. Enciende Apache y MySQL en XAMPP
3. Abre en el navegador (Apache):
   http://localhost/PROYECTO%20GESTION%20EVENTOS/

Si sale un error de conexión, revisa primero config/conexion.php.

5) Demo / Deploy
-----------------
El proyecto quedó subido aquí:
andresbustamante.dev/eventos
