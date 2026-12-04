# Proyecto Final: Mi Biblioteca Digital
# Programación WEB 2026B
# JPMC

## Descripción

Mi Biblioteca Digital es una aplicación web desarrollada como proyecto final de la materia de Programación Web. Su objetivo es permitir que los usuarios registren libros y lleven un seguimiento de sus lecturas, además de contar con un administrador encargado de gestionar la información del sistema.

## Tecnologías utilizadas

* PHP: desarrollo de la lógica del sistema.
* MySQL: almacenamiento de la información.
* HTML y CSS: estructura y estilos de las páginas.
* Bootstrap: diseño de la interfaz.
* Chart.js: generación de gráficas.
* PDO: conexión y consultas a la base de datos.

## Funcionalidades principales

* Inicio de sesión con acceso diferenciado para administrador y usuarios.
* Registro y administración de libros.
* Seguimiento del estado de lectura: pendiente, leyendo y terminado.
* Edición de los libros registrados por cada usuario.
* Búsqueda de libros por título.
* Panel de administración para consultar y gestionar los libros de los usuarios.
* Gráficas para visualizar estadísticas de los libros registrados.

## Instalación y Uso Local
1. Copiar la carpeta del proyecto dentro del directorio del servidor local (por ejemplo, htdocs en XAMPP o www en WampServer).

2. Iniciar los servicios de Apache y MySQL.

3. Abrir phpMyAdmin, crear una base de datos llamada biblioteca e importar el archivo biblioteca.sql.

4. Verificar las credenciales de conexión en config/conexion.php (por defecto usuario root sin contraseña).

5. Acceder desde el navegador a http://localhost/proyecto_integrador/.

**Nota:** Si se utiliza un nombre de carpeta diferente o una configuración distinta de MySQL, será necesario ajustar la dirección de acceso o los datos de conexión correspondientes.

## Credenciales de demostración
Las siguientes cuentas están incluidas en la base de datos para probar las funcionalidades del sistema.

* **Administrador**
    * Correo: adminpablo@gmail.com
    * Contraseña: 12345admin

* **Usuario con libros registrados**
    * Correo: usuario1@gmail.com
    * Contraseña: 12345

* **Usuario sin libros registrados**
    * Correo: usuario2@gmail.com
    * Contraseña: 54321

**Nota:** La base de datos incluye una sola cuenta de administrador. Los usuarios registrados desde el sistema cuentan con permisos de usuario normal.
