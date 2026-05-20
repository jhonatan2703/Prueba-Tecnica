# Sistema de Gestión de Productos - Laravel

Aplicación web desarrollada en Laravel para la gestión de productos con autenticación de usuarios y CRUD completo para una prueba del sistema.

## Características

- **Autenticación de Usuarios**: Registro, inicio y cierre de sesión
- **CRUD de Productos**: Crear, leer, actualizar y eliminar productos
- **Gestión de Imágenes**: Subida y almacenamiento de imágenes de productos
- **Cálculo Automático**: Precio de venta calculado con margen del 30%
- **Validaciones Completas**: Validaciones en servidor para todos los campos
- **Diseño Responsivo**: Interfaz adaptable a dispositivos móviles
- **Paginación**: Listado de productos con paginación automática

## Requisitos del Sistema

- PHP >= 8.2
- Composer
- MySQL o MariaDB
- Node.js y npm (opcional, para assets)

## Instalación

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd prueba
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Configurar variables de entorno

Copiar el archivo de ejemplo y configurar la base de datos:

```bash
copy .env.example .env
php artisan key:generate
```

Editar el archivo `.env` y configurar los datos de conexión a la base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventario_empresa
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Crear la base de datos

```sql
CREATE DATABASE inventario_empresa;
```

### 5. Ejecutar migraciones

```bash
php artisan migrate
```

### 6. Crear enlace simbólico para almacenamiento

ejecutar el comando de Laravel:

```bash
php artisan storage:link
```

### 7. Poblar la base de datos con datos de prueba (opcional)

```bash
php artisan db:seed
```

**Usuarios de prueba creados:**
- **Demo**: demo@demo.com / password123
- **Admin**: admin@admin.com / admin123

## Ejecución

### Servidor de desarrollo

```bash
php artisan serve
```

La aplicación estará disponible en: http://localhost:8000


## Estructura del Proyecto

```
prueba/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php      # Controlador de autenticación
│   │   │   └── ProductController.php   # Controlador de productos
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php                    # Modelo de usuario
│   │   └── Product.php                 # Modelo de producto
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   └── 2026_05_20_100408_create_products_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── index.blade.php             # Página de inicio
│       ├── login.blade.php             # Formulario de login
│       ├── register.blade.php          # Formulario de registro
│       └── products/
│           ├── index.blade.php         # Listado de productos
│           ├── create.blade.php        # Formulario de creación
│           ├── edit.blade.php          # Formulario de edición
│           └── show.blade.php          # Detalles del producto
├── routes/
│   └── web.php                         # Definición de rutas
└── storage/
    └── app/
        └── public/
            └── products/               # Imágenes de productos
```

## Autenticación

El sistema incluye autenticación completa:

- **Registro**: Los usuarios pueden crear una cuenta nueva
- **Login**: Inicio de sesión con email y contraseña
- **Logout**: Cierre de sesión seguro
- **Protección de rutas**: Las rutas de productos requieren autenticación

## Gestión de Productos

### Campos del Producto

| Campo | Tipo | Requerido | Descripción |
|-------|------|-----------|-------------|
| Nombre | String (255) | Sí | Nombre del producto |
| Descripción | Text | No | Descripción opcional |
| Costo | Decimal (10,2) | Sí | Costo del producto |
| Precio Venta | Decimal (10,2) | Auto | Calculado automáticamente (costo + 30%) |
| Imagen | File | Sí | Imagen del producto |

### Validaciones

- **Nombre**: Requerido, máximo 255 caracteres
- **Costo**: Requerido, numérico, mínimo 0
- **Imagen**: Requerida (solo en creación), formato de imagen válido, máximo 2MB
- **Descripción**: Opcional

### Cálculo de Precio

El precio de venta se calcula automáticamente aplicando un margen del 30% sobre el costo:

```
Precio Venta = Costo + (Costo × 0.30)
```

##  Almacenamiento de Imágenes

Las imágenes se almacenan en `storage/app/public/products` y son accesibles a través del enlace simbólico `public/storage`.

**Formatos soportados**: JPEG, PNG, JPG, GIF, WebP
**Tamaño máximo**: 2MB

## Rutas

### Rutas Públicas
- `GET /` - Página de inicio
- `GET /login` - Formulario de inicio de sesión
- `POST /login` - Procesar inicio de sesión
- `GET /register` - Formulario de registro
- `POST /register` - Procesar registro

### Rutas Protegidas (Requieren Autenticación)
- `GET /dashboard` - Dashboard (redirige a productos)
- `GET /products` - Listado de productos
- `GET /products/create` - Formulario de creación
- `POST /products` - Guardar producto
- `GET /products/{id}` - Ver detalles
- `GET /products/{id}/edit` - Formulario de edición
- `PUT /products/{id}` - Actualizar producto
- `DELETE /products/{id}` - Eliminar producto
- `POST /logout` - Cerrar sesión

## Pruebas

Para ejecutar las pruebas del sistema:

```bash
php artisan test
```

## Tecnologías Utilizadas

- **Laravel 12** - Framework PHP
- **Blade** - Motor de plantillas
- **MySQL** - Base de datos
- **CSS3** - Estilos (sin frameworks externos)
- **JavaScript** - Interactividad del lado del cliente

## Desarrollo

### Comandos útiles

```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Ver rutas
php artisan route:list

# Modo mantenimiento
php artisan down
php artisan up
```

## Licencia

Este proyecto está desarrollado con fines educativos como parte de una prueba técnica.

## Contribución

Este es un proyecto de demostración. Para reportar problemas o sugerencias, por favor crear un issue en el repositorio.

## Contacto

Para consultas sobre este proyecto, por favor contactar al desarrollador.

---

**Nota**: Este proyecto fue desarrollado como parte de una prueba técnica para demostrar habilidades en el desarrollo con Laravel.