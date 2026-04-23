# Comandos para Subir a Repositorio Git

## 1. Inicializar Repositorio
```bash
cd "c:/Users/ADMI/Documents/proyecto infouna/certificado"
git init
```

## 2. Configurar Usuario (si es la primera vez)
```bash
git config --global user.name "Tu Nombre"
git config --global user.email "tu.email@example.com"
```

## 3. Agregar Archivos
```bash
git add .
```

## 4. Hacer Commit Inicial
```bash
git commit -m "Inicial: Panel de certificados INFOUNA"
```

## 5. Conectar a Repositorio Remoto
```bash
git remote add origin https://github.com/tu-usuario/nombre-repo.git
```

## 6. Subir al Repositorio
```bash
git push -u origin main
```

## Comandos Útiles Adicionales

### Ver Estado
```bash
git status
```

### Ver Historial
```bash
git log --oneline
```

### Ver Archivos en el Staging
```bash
git diff --cached
```

### Si necesitas cambiar el nombre de la rama a main
```bash
git branch -M main
```

## Estructura que se Subirá
- `index.php` - Página principal de verificación
- `db.php` - Configuración de base de datos
- `setup_database.sql` - Script SQL completo
- `README_LOCAL.md` - Documentación de configuración
- `admin/` - Panel de administración completo
- `.gitignore` - Archivos ignorados por Git

## Notas Importantes
- El archivo `.gitignore` ya está configurado para ignorar archivos sensibles
- Asegúrate de no subir credenciales reales en archivos de configuración
- El README incluye toda la documentación necesaria para la configuración
