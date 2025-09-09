# Setup de la Base de Datos para el Proyecto Laravel

Este archivo explica cómo inicializar la base de datos y crear las tablas necesarias para el proyecto.

## 1. Configurar la conexión a la base de datos

1. Abrir el archivo `.env` en la raíz del proyecto.
2. Configurar los datos de conexión a tu base de datos MySQL:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravelproyect
DB_USERNAME=root
DB_PASSWORD=


---

## 3. Crear la base de datos

Dentro de phpMyAdmin crear una base de datos llamada *laravelproyect*.

## 2. Crear la migración para la tabla OrderItem

En la terminal, ejecutar el siguiente comando para crear la migración:

```
php artisan make:migration OrderItem
```

> Esto creará un archivo de migración en `database/migrations` donde podrás definir los campos de la tabla.


---

## 3. Ejecutar las migraciones

Para crear las tablas en la base de datos, correr:

```
php artisan migrate
```

> Esto ejecutará todas las migraciones pendientes y creará las tablas necesarias.

---

## 4. Acceder al proyecto y correr el servidor

1. Navegar a la carpeta raíz del proyecto Laravel en la terminal:

```
cd ruta/a/tu/laravelproyect
```
o
```
cd laravelproyect
```

2. Correr el servidor de desarrollo de Laravel:

```
php artisan serve
```

3. Abrir tu navegador y acceder a la URL mostrada en la terminal (por defecto es `http://127.0.0.1:8000`).

> Esto iniciará el sitio y podrás ver tus vistas y probar la funcionalidad del proyecto.

---

## 5. Verificación

1. Abrir tu gestor de base de datos (MySQL Workbench, phpMyAdmin, etc.).
2. Verificar que la tabla `orderItem` fue creada correctamente con los campos:
   - id
   - unitPrice
   - quantity

---

Con esto, la base de datos y el proyecto Laravel estarán listos para funcionar correctamente con el modelo `OrderItem`.

