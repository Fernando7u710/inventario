# Sistema de Inventario - PHP CRUD

Una aplicación web simple pero potente para gestionar inventarios. Desarrollada con PHP puro, MySQL y Bootstrap.

## 🚀 Características

- **CRUD Completo**: Crear, leer, actualizar y eliminar productos
- **Búsqueda**: Busca rápidamente productos por nombre, descripción o categoría
- **Estadísticas**: Visualiza métricas importantes del inventario
- **Diseño Responsivo**: Interfaz moderna con Bootstrap 5
- **Base de Datos**: MySQL con PDO para seguridad
- **Docker**: Contenedores listos para producción y desarrollo
- **Validación**: Validación de datos en cliente y servidor

## 📋 Requisitos

- PHP 8.2+
- MySQL 8.0+
- Docker y Docker Compose (opcional)
- Composer (opcional)

## 🔧 Instalación Local

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/sistema-inventario.git
cd sistema-inventario
```

### 2. Configurar base de datos

```bash
# Crear base de datos e importar el script SQL
mysql -u root -p < database/init.sql
```

### 3. Configurar variables de entorno

Crea un archivo `.env` en la raíz del proyecto:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=tu_contraseña
DB_NAME=inventario
DB_PORT=3306
```

### 4. Servir la aplicación

```bash
# Usando PHP builtin server
php -S localhost:8000 -t public/
```

Abre `http://localhost:8000` en tu navegador.

## 🐳 Instalación con Docker

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/sistema-inventario.git
cd sistema-inventario
```

### 2. Ejecutar con Docker Compose

**Para producción:**
```bash
docker-compose up -d
```

**Para desarrollo (con phpMyAdmin):**
```bash
docker-compose -f docker-compose.dev.yml up -d
```

### 3. Acceder a la aplicación

- **Aplicación**: [http://localhost:8080](http://localhost:8080)
- **phpMyAdmin** (solo desarrollo): [http://localhost:8081](http://localhost:8081)
  - Usuario: `inventario_user`
  - Contraseña: `inventario_password`

## 📁 Estructura del Proyecto

```
.
├── public/                 # Carpeta raíz web
│   ├── index.php          # Punto de entrada
│   ├── css/
│   │   └── style.css      # Estilos personalizados
│   ├── js/
│   │   └── script.js      # JavaScript personalizado
│   └── views/             # Plantillas
│       ├── layout.php
│       ├── lista.php
│       ├── crear.php
│       ├── editar.php
│       └── confirmar_eliminar.php
├── src/
│   └── InventarioModel.php # Modelo CRUD
├── config/
│   ├── config.php         # Configuración general
│   └── Database.php       # Conexión a BD
├── database/
│   └── init.sql           # Script de inicialización
├── Dockerfile             # Imagen Docker producción
├── Dockerfile.dev         # Imagen Docker desarrollo
├── docker-compose.yml     # Orquestación producción
├── docker-compose.dev.yml # Orquestación desarrollo
└── README.md              # Este archivo
```

## 🎯 Uso de la Aplicación

### Listar Productos
- Ve a la pestaña "Productos" para ver todos los productos del inventario
- Visualiza estadísticas en tiempo real (total, cantidad, valor)

### Crear Producto
1. Haz clic en "Nuevo Producto"
2. Completa todos los campos requeridos
3. Haz clic en "Guardar Producto"

### Editar Producto
1. En la tabla de productos, haz clic en "Editar"
2. Modifica los datos necesarios
3. Haz clic en "Actualizar Producto"

### Eliminar Producto
1. En la tabla de productos, haz clic en "Eliminar"
2. Confirma la eliminación
3. El producto se eliminará permanentemente

### Buscar Productos
- Utiliza el campo de búsqueda en la parte superior
- Busca por nombre, descripción o categoría
- Los resultados se filtran automáticamente

## 🔐 Seguridad

- **PDO Prepared Statements**: Prevención de inyección SQL
- **Validación de datos**: En cliente y servidor
- **Escapado de salida**: Contra XSS
- **CSRF Protection**: Implementable fácilmente

## 📊 Campos de Producto

| Campo | Tipo | Descripción |
|-------|------|-------------|
| ID | INT | Identificador único (auto-incremento) |
| Nombre | VARCHAR(100) | Nombre del producto |
| Descripción | TEXT | Descripción detallada |
| Cantidad | INT | Stock disponible |
| Precio | DECIMAL(10,2) | Precio unitario |
| Categoría | VARCHAR(50) | Categoría del producto |
| Fecha Creación | TIMESTAMP | Fecha de creación |
| Fecha Actualización | TIMESTAMP | Última modificación |

## 🚀 Despliegue en Producción

### Con Docker

```bash
# Construir imagen
docker build -t inventario:latest .

# Ejecutar contenedor
docker run -d \
  -p 80:80 \
  -e DB_HOST=tu_db_host \
  -e DB_USER=tu_usuario \
  -e DB_PASS=tu_password \
  -e DB_NAME=inventario \
  inventario:latest
```

### En servidor Linux

```bash
# 1. Instalar dependencias
sudo apt update
sudo apt install php8.2 php8.2-mysql apache2

# 2. Clonar proyecto
git clone https://github.com/tu-usuario/sistema-inventario.git
sudo mv sistema-inventario /var/www/html/

# 3. Configurar Apache
sudo a2enmod rewrite

# 4. Cambiar permisos
sudo chown -R www-data:www-data /var/www/html/sistema-inventario

# 5. Configurar base de datos
mysql -u root -p < database/init.sql
```

## 📝 Variables de Entorno

```env
DB_HOST=localhost        # Host de la BD
DB_USER=root             # Usuario de BD
DB_PASS=password         # Contraseña de BD
DB_NAME=inventario       # Nombre de la BD
DB_PORT=3306             # Puerto de BD
APP_DEBUG=true           # Modo debug
```

## 🐛 Solución de Problemas

### Error de conexión a BD
- Verifica que MySQL esté ejecutándose
- Comprueba las credenciales en `.env`
- Asegúrate de que la BD está creada

### Error 500 en la página
- Habilita `display_errors` en `php.ini`
- Revisa los logs de Apache
- Comprueba los permisos de archivos

### Docker no funciona
- Asegúrate de que Docker está instalado
- Intenta `docker --version`
- Reinicia el servicio: `docker-compose restart`

## 🤝 Contribuir

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver `LICENSE` para más detalles.

## ✉️ Contacto

Tu Nombre - [@tu_usuario](https://twitter.com/tu_usuario) - email@example.com

## 🙏 Agradecimientos

- [Bootstrap](https://getbootstrap.com/) - Framework CSS
- [Bootstrap Icons](https://icons.getbootstrap.com/) - Iconos
- [PHP](https://www.php.net/) - Lenguaje
- [MySQL](https://www.mysql.com/) - Base de datos

---

**Hecho con ❤️ por [Tu Nombre]**
