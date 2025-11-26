# Instrucciones para Github

## Requisitos previos:
1. Tener Git instalado: https://git-scm.com/download
2. Tener una cuenta en Github: https://github.com
3. Haber configurado Git globalmente

## Pasos para subir a Github:

### 1. Configurar Git (primera vez)
```bash
git config --global user.name "Tu Nombre"
git config --global user.email "tu.email@example.com"
```

### 2. Crear un repositorio en Github
- Ve a https://github.com/new
- Nombre: `sistema-inventario`
- Descripción: `Aplicación CRUD de Inventario con PHP y Docker`
- Elige público o privado
- NO inicialices con README (ya tenemos uno)
- Copia la URL del repositorio

### 3. En tu carpeta del proyecto, abre PowerShell y ejecuta:

```powershell
# Inicializar repositorio local
git init

# Agregar todos los archivos
git add .

# Crear primer commit
git commit -m "Inicial: Crear aplicación CRUD de inventario"

# Agregar repositorio remoto (reemplaza URL)
git remote add origin https://github.com/TU_USUARIO/sistema-inventario.git

# Cambiar rama principal a main
git branch -M main

# Subir cambios a Github
git push -u origin main
```

### 4. Verificar en Github
- Ve a https://github.com/tu-usuario/sistema-inventario
- Deberías ver tu código en línea

## Comandos Git útiles para el futuro:

```powershell
# Ver estado de cambios
git status

# Ver cambios realizados
git diff

# Agregar cambios
git add .

# Commit con mensaje
git commit -m "Descripción del cambio"

# Subir cambios
git push

# Ver histórico
git log

# Crear rama nueva
git checkout -b feature/nueva-caracteristica

# Cambiar de rama
git checkout main

# Fusionar rama
git merge feature/nueva-caracteristica

# Eliminar rama
git branch -d feature/nueva-caracteristica
```

## Flujo de trabajo recomendado:

1. Hacer cambios locales
2. `git add .` - Agregar cambios
3. `git commit -m "Mensaje descriptivo"` - Confirmar cambios
4. `git push` - Subir a Github

¡Listo! Tu proyecto estará en Github. 🎉
