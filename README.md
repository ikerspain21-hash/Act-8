# CRUD de Superhéroes en Laravel 7

En este proyecto se desarrolló un CRUD en Laravel 7 para registrar superhéroes. El sistema permite agregar, consultar, editar y eliminar registros desde una interfaz web conectada a una base de datos MySQL.

Cada superhéroe guarda la siguiente información:

- nombre real
- nombre del superhéroe
- URL de la foto
- información adicional

## Lo que incluye

- listado general de superhéroes
- formulario para registrar un nuevo superhéroe
- vista para consultar el detalle de cada registro
- formulario para editar la información
- opción para eliminar registros

## Cómo ejecutarlo

1. Iniciar Apache y MySQL desde XAMPP.
2. Entrar a la carpeta del proyecto.
3. Verificar que la base de datos `superheroes` exista.
4. Ejecutar las migraciones.
5. Levantar el servidor de Laravel.

Comandos usados:

```powershell
cd "c:\Users\ASUS\Documents\tecmi\Diseño de aplicaciones web\act 8\superheroes"
C:\php74\php.exe artisan migrate --force
C:\php74\php.exe artisan serve
```

Después de eso, el proyecto se puede abrir en:

```text
http://127.0.0.1:8000/superheroes
```

## Base de datos

- motor: MySQL
- base de datos: `superheroes`
- usuario: `root`
- contraseña: vacía por defecto en XAMPP

## Repositorio

El proyecto fue trabajado para cumplir con la actividad de crear un CRUD funcional en Laravel 7 con operaciones completas sobre la tabla de superhéroes.