@echo off
REM Script de instalación para Windows - Sistema de Inventario

echo.
echo ================================
echo Sistema de Inventario - Instalacion
echo ================================
echo.

REM Verificar si Docker está instalado
docker --version >nul 2>&1
if errorlevel 1 (
    echo X Docker no está instalado
    echo Por favor instala Docker desde: https://www.docker.com/products/docker-desktop
    exit /b 1
)

echo + Docker detectado
echo.

REM Crear archivo .env si no existe
if not exist .env (
    echo Creando archivo .env...
    (
        echo DB_HOST=db
        echo DB_USER=inventario_user
        echo DB_PASS=inventario_password
        echo DB_NAME=inventario
        echo DB_PORT=3306
        echo APP_DEBUG=false
    ) > .env
    echo + Archivo .env creado
) else (
    echo ! Archivo .env ya existe
)

echo.
echo + Iniciando contenedores...
docker-compose up -d

echo + Esperando a que la base de datos esté lista...
timeout /t 10 /nobreak

echo.
echo ================================
echo + Instalacion completada!
echo ================================
echo.
echo Accede a la aplicacion en: http://localhost:8080
echo.
echo Comandos utiles:
echo   docker-compose logs -f          REM Ver logs
echo   docker-compose down             REM Detener contenedores
echo   docker-compose restart          REM Reiniciar
echo.
pause
