#!/bin/bash

# Script de instalación para el Sistema de Inventario

echo "================================"
echo "Sistema de Inventario - Instalación"
echo "================================"

# Verificar si Docker está instalado
if ! command -v docker &> /dev/null; then
    echo "❌ Docker no está instalado"
    echo "Por favor instala Docker desde: https://www.docker.com/products/docker-desktop"
    exit 1
fi

echo "✅ Docker detectado"

# Crear archivo .env si no existe
if [ ! -f .env ]; then
    echo "📝 Creando archivo .env..."
    cat > .env << EOF
DB_HOST=db
DB_USER=inventario_user
DB_PASS=inventario_password
DB_NAME=inventario
DB_PORT=3306
APP_DEBUG=false
EOF
    echo "✅ Archivo .env creado"
else
    echo "⚠️ Archivo .env ya existe"
fi

# Iniciar Docker Compose
echo ""
echo "🚀 Iniciando contenedores..."
docker-compose up -d

# Esperar a que la BD esté lista
echo "⏳ Esperando a que la base de datos esté lista..."
sleep 10

echo ""
echo "================================"
echo "✅ Instalación completada!"
echo "================================"
echo ""
echo "🌐 Accede a la aplicación en: http://localhost:8080"
echo ""
echo "Comandos útiles:"
echo "  docker-compose logs -f          # Ver logs"
echo "  docker-compose down             # Detener contenedores"
echo "  docker-compose restart          # Reiniciar"
echo ""
