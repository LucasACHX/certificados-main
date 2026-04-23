# Guía de Configuración Manual - Panel de Certificados INFOUNA

## Requisitos
- PHP 8.2+ con extensión PDO MySQL habilitada
- MySQL 8.0+ 
- Servidor web (PHP Built-in Server para desarrollo)

## Configuración Manual

### Paso 1: Habilitar PDO MySQL en PHP
1. Busca el archivo `php.ini` (usualmente en `C:\php\` o instalación XAMPP/WAMP)
2. Busca y descomenta la línea:
   ```ini
   ;extension=pdo_mysql
   extension=pdo_mysql
   ```
3. Reinicia el servidor web

### Paso 2: Configurar Base de Datos MySQL
Abre MySQL Command Line Client o MySQL Workbench y ejecuta:

```sql
CREATE DATABASE infouna_certificados CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE infouna_certificados;

CREATE TABLE certificados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    dni VARCHAR(15) NOT NULL,
    grado VARCHAR(200) NOT NULL,
    tipo_certificado ENUM('Diplomado', 'Certificado') NOT NULL,
    nro_registro VARCHAR(50) NOT NULL,
    fecha DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuarios (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

CREATE TABLE logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    accion VARCHAR(100) NOT NULL,
    descripcion TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE USER 'infouna_php'@'localhost' IDENTIFIED BY 'infouna2026';
GRANT ALL PRIVILEGES ON infouna_certificados.* TO 'infouna_php'@'localhost';
FLUSH PRIVILEGES;
```

### Paso 3: Ejecutar el Servidor PHP
```bash
cd "c:/Users/ADMI/Documents/proyecto infouna/certificado"
php -S localhost:8000
```

## Uso del Sistema

### Verificación de Certificados
- Accede a la URL principal: http://localhost:8000/
- Usa el parámetro `?codigo=TU_CODIGO` para verificar un certificado
- Ejemplo: http://localhost:8000/?codigo=CERT001

### Panel de Administración
- Accede a: http://localhost:8000/admin/
- Usuario: `admin`
- Contraseña: `password`
- Desde aquí puedes:
  - Crear nuevos certificados
  - Editar certificados existentes
  - Eliminar certificados
  - Ver todos los certificados registrados
  - Ver logs de actividad

## Estructura de la Base de Datos

### Tabla: certificados
- `id`: Identificador único (auto-incremental)
- `codigo`: Código único del certificado (VARCHAR 20)
- `nombre`: Nombre completo del titular (VARCHAR 150)
- `dni`: DNI del titular (VARCHAR 15)
- `grado`: Grado académico obtenido (VARCHAR 200)
- `tipo_certificado`: Tipo ('Diplomado' o 'Certificado')
- `nro_registro`: Número de registro (VARCHAR 50)
- `fecha`: Fecha de emisión (DATE)
- `created_at`: Fecha de creación (TIMESTAMP)

### Tabla: usuarios
- `id`: Identificador único (auto-incremental)
- `username`: Nombre de usuario único (VARCHAR 50)
- `password`: Contraseña hasheada (VARCHAR 255)
- `created_at`: Fecha de creación (TIMESTAMP)

### Tabla: logs
- `id`: Identificador único (auto-incremental)
- `usuario_id`: ID del usuario que realizó la acción
- `accion`: Tipo de acción realizada (VARCHAR 100)
- `descripcion`: Descripción detallada (TEXT)
- `created_at`: Fecha del log (TIMESTAMP)

## Configuración Personalizada

Si necesitas cambiar las credenciales de la base de datos, edita el archivo `db.php`:

```php
$host = 'localhost';        // Servidor MySQL
$db   = 'infouna_certificados';  // Nombre de la base de datos
$user = 'infouna_php';      // Usuario de la base de datos
$pass = 'infouna2026';      // Contraseña
```

## Troubleshooting

### Error: "could not find driver"
- Habilita la extensión PDO MySQL en `php.ini`
- Reinicia el servidor web

### Error de conexión a la base de datos
- Verifica que MySQL esté en ejecución
- Confirma que las credenciales en `db.php` sean correctas
- Asegúrate de que la base de datos `infouna_certificados` exista

### Error 404
- Verifica que el servidor PHP esté corriendo en el puerto correcto
- Confirma que estás accediendo a la URL correcta

## Estructura del Proyecto

```
certificado/
|-- index.php          # Página principal de verificación
|-- db.php            # Configuración de la base de datos
|-- setup_database.sql # Script SQL para crear la BD
|-- admin/            # Panel de administración
|   |-- index.php     # Listado de certificados
|   |-- crear.php     # Crear nuevo certificado
|   |-- editar.php    # Editar certificado existente
|   |-- eliminar.php  # Eliminar certificado
```
