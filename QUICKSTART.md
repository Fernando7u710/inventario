# Guía de Inicio Rápido

## 🚀 Opciones de Instalación

### Opción 1: Docker (Recomendado)

**Windows:**
```batch
install.bat
```

**Linux/macOS:**
```bash
bash install.sh
```

La aplicación estará disponible en `http://localhost:8080`

### Opción 2: Instalación Manual

#### Requisitos:
- PHP 8.2 o superior
- MySQL 8.0 o superior
- Apache (opcional, puedes usar el servidor integrado de PHP)

#### Pasos:

1. **Clonar/Descargar el proyecto**
```bash
git clone <tu-repositorio>
cd sistema-inventario
```

2. **Configurar base de datos**
```bash
# En MySQL CLI
mysql -u root -p < database/init.sql
```

3. **Crear archivo .env**
```bash
# En Linux/macOS
cp .env.example .env

# En Windows
copy .env.example .env
```

4. **Editar variables de entorno**
```env
DB_HOST=localhost
DB_USER=root
DB_PASS=tu_password
DB_NAME=inventario
DB_PORT=3306
```

5. **Ejecutar servidor**
```bash
# Opción A: PHP integrado
php -S localhost:8000 -t public/

# Opción B: Apache (requiere configuración previa)
# Apunta DocumentRoot a la carpeta /public
```

6. **Acceder**
- PHP: http://localhost:8000
- Apache: http://localhost (o tu dominio configurado)

## 📋 Primeros Pasos

1. **Listar Productos** - Ve a la sección de productos
2. **Crear Producto** - Haz clic en "Nuevo Producto"
3. **Editar Producto** - Haz clic en "Editar" en la tabla
4. **Eliminar Producto** - Haz clic en "Eliminar" (requiere confirmación)
5. **Buscar** - Usa la barra de búsqueda en la parte superior

## 🐳 Comandos Docker Útiles

```bash
# Ver estado de contenedores
docker-compose ps

# Ver logs de la aplicación
docker-compose logs -f web

# Ver logs de la base de datos
docker-compose logs -f db

# Detener contenedores
docker-compose down

# Reiniciar contenedores
docker-compose restart

# Ejecutar comando en contenedor
docker-compose exec web php artisan command
```

## 🗄️ Acceso a Base de Datos

### Con phpMyAdmin (solo en docker-compose.dev.yml)

- URL: `http://localhost:8081`
- Usuario: `inventario_user`
- Contraseña: `inventario_password`

### Con MySQL CLI

```bash
mysql -h localhost -u inventario_user -p inventario
```

## 🔧 Solución de Problemas

### Error: "Conexión rechazada a la base de datos"

1. Verifica que MySQL está ejecutándose
2. Comprueba las credenciales en `.env`
3. Asegúrate de que la base de datos está creada

**Docker:**
```bash
docker-compose restart db
```

### Error: "No se puede escribir en el directorio"

```bash
# Linux/macOS
chmod -R 755 storage/
chmod -R 755 public/

# Docker
docker-compose exec web chown -R www-data:www-data /var/www/html
```

### Error 500

1. Habilita el modo debug en `.env`:
```env
APP_DEBUG=true
```

2. Revisa los logs:
```bash
# Docker
docker-compose logs -f web

# Local
tail -f error.log
```

## 📝 Configuración Adicional

### HTTPS/SSL

Para usar HTTPS en Docker, añade a `docker-compose.yml`:

```yaml
web:
  ports:
    - "443:443"
  volumes:
    - ./certs:/etc/apache2/certs
```

### Base de Datos Remota

En `.env`:
```env
DB_HOST=tu-servidor-remoto.com
DB_USER=usuario
DB_PASS=contraseña
DB_NAME=inventario
DB_PORT=3306
```

## ✅ Verificación de Instalación

```bash
# Verificar PHP
php -v

# Verificar MySQL
mysql --version

# Verificar Docker
docker --version

# Verificar Docker Compose
docker-compose --version
```

## 📚 Más Información

- [Documentación completa](README.md)
- [Contribuir al proyecto](CONTRIBUTING.md)
- [Licencia](LICENSE)

¡Disfruta usando el Sistema de Inventario! 🎉
