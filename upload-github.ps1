#!/usr/bin/env pwsh
# Script para subir el proyecto a Github

Write-Host "╔═══════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║     Sistema de Inventario - Subir a GitHub                   ║" -ForegroundColor Cyan
Write-Host "╚═══════════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

# Alias para git
$gitPath = "C:\Program Files\Git\bin\git.exe"

Write-Host "PASO 1: Crear repositorio en GitHub" -ForegroundColor Yellow
Write-Host "──────────────────────────────────────" -ForegroundColor Gray
Write-Host "1. Ve a: https://github.com/new" -ForegroundColor White
Write-Host "2. Completa los campos:" -ForegroundColor White
Write-Host "   - Repository name: sistema-inventario" -ForegroundColor Cyan
Write-Host "   - Description: Aplicación CRUD de Inventario con PHP y Docker" -ForegroundColor Cyan
Write-Host "   - Public/Private: Elige según prefieras" -ForegroundColor Cyan
Write-Host "3. NO marques 'Initialize with README'" -ForegroundColor Cyan
Write-Host "4. Crea el repositorio" -ForegroundColor Cyan
Write-Host ""

$repoUrl = Read-Host "Pega la URL de tu repositorio (ej: https://github.com/usuario/sistema-inventario.git)"

if ([string]::IsNullOrWhiteSpace($repoUrl)) {
    Write-Host "Error: Debes proporcionar la URL del repositorio" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "PASO 2: Inicializar repositorio local" -ForegroundColor Yellow
Write-Host "──────────────────────────────────────" -ForegroundColor Gray

# Cambiar a la carpeta del proyecto
$projectPath = Get-Location
Write-Host "Directorio: $projectPath" -ForegroundColor Cyan

# Verificar si ya existe un repositorio
if (Test-Path "$projectPath\.git") {
    Write-Host "Ya existe un repositorio .git" -ForegroundColor Yellow
    $confirm = Read-Host "¿Deseas reiniciarlo? (S/N)"
    if ($confirm -eq "S" -or $confirm -eq "s") {
        Remove-Item "$projectPath\.git" -Recurse -Force
        Write-Host "Repositorio antiguo eliminado" -ForegroundColor Green
    }
}

Write-Host "Inicializando repositorio..." -ForegroundColor Cyan
& $gitPath init
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error al inicializar el repositorio" -ForegroundColor Red
    exit 1
}
Write-Host "✓ Repositorio inicializado" -ForegroundColor Green

Write-Host ""
Write-Host "PASO 3: Agregar archivos" -ForegroundColor Yellow
Write-Host "──────────────────────────" -ForegroundColor Gray
Write-Host "Agregando todos los archivos..." -ForegroundColor Cyan
& $gitPath add .
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error al agregar archivos" -ForegroundColor Red
    exit 1
}
Write-Host "✓ Archivos agregados" -ForegroundColor Green

Write-Host ""
Write-Host "PASO 4: Crear commit inicial" -ForegroundColor Yellow
Write-Host "────────────────────────────" -ForegroundColor Gray
Write-Host "Creando primer commit..." -ForegroundColor Cyan
& $gitPath commit -m "Inicial: Aplicación CRUD de Inventario con PHP y Docker"
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error al crear el commit" -ForegroundColor Red
    exit 1
}
Write-Host "✓ Commit creado" -ForegroundColor Green

Write-Host ""
Write-Host "PASO 5: Cambiar rama a 'main'" -ForegroundColor Yellow
Write-Host "──────────────────────────────" -ForegroundColor Gray
Write-Host "Cambiando nombre de rama..." -ForegroundColor Cyan
& $gitPath branch -M main
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error al cambiar la rama" -ForegroundColor Red
    exit 1
}
Write-Host "✓ Rama renombrada a 'main'" -ForegroundColor Green

Write-Host ""
Write-Host "PASO 6: Agregar repositorio remoto" -ForegroundColor Yellow
Write-Host "───────────────────────────────────" -ForegroundColor Gray
Write-Host "Agregando origin: $repoUrl" -ForegroundColor Cyan
& $gitPath remote add origin $repoUrl
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error al agregar el remoto" -ForegroundColor Red
    exit 1
}
Write-Host "✓ Repositorio remoto agregado" -ForegroundColor Green

Write-Host ""
Write-Host "PASO 7: Subir cambios a GitHub" -ForegroundColor Yellow
Write-Host "───────────────────────────────" -ForegroundColor Gray
Write-Host "Esto te pedirá autenticación en GitHub..." -ForegroundColor Cyan
Write-Host "Presiona Enter para continuar..."
Read-Host

Write-Host "Subiendo cambios..." -ForegroundColor Cyan
& $gitPath push -u origin main
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error al subir los cambios" -ForegroundColor Red
    Write-Host "Posibles soluciones:" -ForegroundColor Yellow
    Write-Host "1. Verifica que la URL del repositorio es correcta" -ForegroundColor Gray
    Write-Host "2. Asegúrate de estar autenticado en GitHub" -ForegroundColor Gray
    Write-Host "3. Si usas 2FA, usa un Personal Access Token en lugar de contraseña" -ForegroundColor Gray
    exit 1
}
Write-Host "✓ Cambios subidos a GitHub" -ForegroundColor Green

Write-Host ""
Write-Host "╔═══════════════════════════════════════════════════════════════╗" -ForegroundColor Green
Write-Host "║                    ¡ÉXITO!                                   ║" -ForegroundColor Green
Write-Host "╚═══════════════════════════════════════════════════════════════╝" -ForegroundColor Green
Write-Host ""
Write-Host "Tu proyecto está en GitHub:" -ForegroundColor Cyan
Write-Host $repoUrl -ForegroundColor Yellow
Write-Host ""
Write-Host "Próximos comandos útiles:" -ForegroundColor Yellow
Write-Host "  git status      - Ver cambios" -ForegroundColor Gray
Write-Host "  git log         - Ver historial" -ForegroundColor Gray
Write-Host "  git pull        - Descargar cambios" -ForegroundColor Gray
Write-Host "  git push        - Subir cambios" -ForegroundColor Gray
Write-Host ""
