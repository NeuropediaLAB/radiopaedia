# Guía de Instalación - Plugin Radiopaedia para Moodle

## Instalación Rápida (5 minutos)

### Opción 1: Instalación desde Moodle

1. **Descargar el plugin**
   ```bash
   cd /home/arkantu/docker/moodle-radiopaedia
   zip -r mod_radiopaedia.zip . -x "*.git*" -x "README.md" -x "INSTALL.md"
   ```

2. **Instalar en Moodle**
   - Accede a tu Moodle como administrador
   - Ve a: Administración del sitio > Plugins > Instalar plugins
   - Arrastra y suelta `mod_radiopaedia.zip`
   - Click en "Instalar plugin desde archivo ZIP"
   - Verifica que el tipo sea "Módulo de actividad (mod)"
   - Click en "Continuar"
   - Sigue las instrucciones de instalación

3. **Completar instalación**
   - Moodle detectará el nuevo plugin
   - Click en "Actualizar base de datos de Moodle"
   - ¡Listo!

### Opción 2: Instalación Manual (Servidor)

1. **Copiar archivos al servidor Moodle**
   
   Si tu Moodle está en el mismo servidor:
   ```bash
   cp -r /home/arkantu/docker/moodle-radiopaedia /path/to/moodle/mod/radiopaedia
   ```
   
   Si está en otro servidor:
   ```bash
   scp -r /home/arkantu/docker/moodle-radiopaedia usuario@servidor:/path/to/moodle/mod/radiopaedia
   ```

2. **Ajustar permisos**
   ```bash
   cd /path/to/moodle/mod/radiopaedia
   chmod -R 755 .
   chown -R www-data:www-data .  # O el usuario de tu servidor web
   ```

3. **Completar instalación**
   - Accede a tu Moodle como administrador
   - Moodle detectará el nuevo plugin automáticamente
   - Sigue las instrucciones en pantalla

### Opción 3: Desde Docker/Moodle Containerizado

Si tu Moodle corre en Docker:

```bash
# Identificar el contenedor de Moodle
docker ps | grep moodle

# Copiar plugin al contenedor
docker cp /home/arkantu/docker/moodle-radiopaedia nombre_contenedor:/var/www/html/mod/radiopaedia

# Ajustar permisos dentro del contenedor
docker exec -it nombre_contenedor chown -R www-data:www-data /var/www/html/mod/radiopaedia
```

## Verificación de Instalación

### 1. Verificar archivos

Estructura correcta en `/path/to/moodle/mod/radiopaedia/`:

```
radiopaedia/
├── version.php          ✓ Debe existir
├── lib.php              ✓ Debe existir
├── mod_form.php         ✓ Debe existir
├── view.php             ✓ Debe existir
├── db/
│   ├── access.php       ✓ Debe existir
│   └── install.xml      ✓ Debe existir
├── lang/en/
│   └── radiopaedia.php  ✓ Debe existir
└── classes/
    ├── event/
    │   └── course_module_viewed.php  ✓ Debe existir
    └── privacy/
        └── provider.php              ✓ Debe existir
```

### 2. Verificar en Moodle

1. **Lista de plugins**
   - Ve a: Administración del sitio > Plugins > Resumen de plugins
   - Busca "Caso Clínico Radiopaedia"
   - Debería aparecer en la categoría "Módulos de actividad"
   - Versión: 1.0
   - Estado: Habilitado

2. **Agregar al curso (prueba)**
   - Ve a cualquier curso
   - Activa la edición
   - Click en "Añadir una actividad o recurso"
   - Deberías ver "Caso Clínico Radiopaedia" en la lista
   - Si aparece, ¡la instalación fue exitosa!

## Configuración Post-Instalación

### No requiere configuración especial

Este plugin funciona inmediatamente después de la instalación. No hay configuraciones globales que ajustar.

### Permisos y Roles (Opcional)

Por defecto, estos roles pueden usar el plugin:
- ✅ Manager
- ✅ Teacher/Editing Teacher
- ✅ Student (solo visualización)
- ✅ Guest (solo visualización)

Para modificar permisos:
1. Ve a: Administración del sitio > Usuarios > Permisos > Definir roles
2. Selecciona un rol
3. Busca "mod/radiopaedia"
4. Ajusta las capacidades:
   - `mod/radiopaedia:addinstance` - Crear nuevas instancias
   - `mod/radiopaedia:view` - Ver casos

## Primer Uso

### Crear tu primer caso clínico

1. **Acceder a un curso**
   - Ve a cualquier curso donde seas profesor
   - Activa la edición

2. **Añadir actividad**
   - En cualquier sección, click en "Añadir una actividad o recurso"
   - Selecciona "Caso Clínico Radiopaedia"
   - Click en "Añadir"

3. **Configurar el caso**
   ```
   Nombre: Hemorragia Subaracnoidea - Caso 1
   
   Descripción: Revisa este caso de emergencia y identifica 
   los hallazgos clave en la TC sin contraste.
   
   URL del caso: https://radiopaedia.org/play/85715/entry/1670595/case/48328/studies/53224?new_full_screen_viewer=true
   
   Ancho: 100 %
   Alto: 700 píxeles
   Pantalla completa: ✓ Activado
   ```

4. **Guardar**
   - Click en "Guardar y mostrar"
   - Deberías ver el caso incrustado

5. **¡Éxito!**
   - Los estudiantes ya pueden acceder al caso

## Ubicaciones de Instalación por Tipo de Moodle

### Moodle Standard
```
/var/www/html/moodle/mod/radiopaedia/
```

### Moodle en Ubuntu/Debian
```
/var/www/moodle/mod/radiopaedia/
/usr/share/moodle/mod/radiopaedia/
```

### Moodle en Docker (Bitnami)
```
/bitnami/moodle/mod/radiopaedia/
```

### Moodle en Docker (oficial)
```
/var/www/html/mod/radiopaedia/
```

## Solución de Problemas

### "Plugin no aparece en lista"

**Causa**: Archivos no copiados correctamente o permisos incorrectos

**Solución**:
```bash
# Verificar que version.php existe
ls -la /path/to/moodle/mod/radiopaedia/version.php

# Verificar permisos
chmod -R 755 /path/to/moodle/mod/radiopaedia
chown -R www-data:www-data /path/to/moodle/mod/radiopaedia

# Limpiar cache de Moodle
cd /path/to/moodle
php admin/cli/purge_caches.php
```

### "Error en instalación de base de datos"

**Causa**: Problema con install.xml

**Solución**:
```bash
# Verificar sintaxis del XML
xmllint /path/to/moodle/mod/radiopaedia/db/install.xml

# Si hay errores, el archivo install.xml está corrupto
# Descarga de nuevo el plugin
```

### "No se puede añadir al curso"

**Causa**: Permisos insuficientes

**Solución**:
1. Ve a Administración del sitio > Usuarios > Permisos > Definir roles
2. Edita el rol "Teacher"
3. Busca "mod/radiopaedia:addinstance"
4. Asegúrate que esté en "Permitir"

### "Plugin instalado pero no funciona"

**Solución**: Purgar todas las cachés
```bash
# Método 1: CLI
php /path/to/moodle/admin/cli/purge_caches.php

# Método 2: Interfaz web
Administración del sitio > Desarrollo > Purgar todas las cachés
```

## Desinstalación

Si necesitas desinstalar el plugin:

### Desde Moodle
1. Ve a: Administración del sitio > Plugins > Resumen de plugins
2. Busca "Caso Clínico Radiopaedia"
3. Click en "Desinstalar"
4. Confirma la desinstalación
5. Moodle eliminará las tablas y configuraciones

### Manual
```bash
# Borrar archivos
rm -rf /path/to/moodle/mod/radiopaedia

# Limpiar cache
php /path/to/moodle/admin/cli/purge_caches.php

# Las tablas de BD se eliminarán automáticamente
```

## Actualización del Plugin

Cuando salga una nueva versión:

1. **Backup** (importante)
   ```bash
   # Backup de archivos
   cp -r /path/to/moodle/mod/radiopaedia /tmp/radiopaedia.backup
   
   # Backup de BD (opcional, Moodle lo maneja)
   mysqldump -u root -p moodle radiopaedia > radiopaedia_backup.sql
   ```

2. **Reemplazar archivos**
   ```bash
   rm -rf /path/to/moodle/mod/radiopaedia
   cp -r /nueva/version/radiopaedia /path/to/moodle/mod/radiopaedia
   ```

3. **Acceder a Moodle**
   - Moodle detectará la nueva versión
   - Seguir instrucciones de actualización

## Checklist de Instalación

- [ ] Archivos copiados a `/path/to/moodle/mod/radiopaedia/`
- [ ] Permisos ajustados (755 para directorios, 644 para archivos)
- [ ] Propietario correcto (www-data o usuario del servidor web)
- [ ] Acceso como administrador a Moodle
- [ ] Plugin aparece en lista de plugins
- [ ] Plugin instalado correctamente
- [ ] Se puede añadir a un curso
- [ ] Se puede configurar con una URL de Radiopaedia
- [ ] El caso se visualiza correctamente
- [ ] Prueba desde perspectiva de estudiante

## Recursos Adicionales

- **Documentación Moodle**: https://docs.moodle.org/
- **Plugin Development**: https://docs.moodle.org/dev/
- **Radiopaedia**: https://radiopaedia.org/

## Soporte

¿Problemas con la instalación?

1. Revisa los logs de Moodle: `Administración del sitio > Informes > Logs`
2. Revisa los logs del servidor: `/var/log/apache2/error.log` o `/var/log/nginx/error.log`
3. Consulta la documentación: README.md

---

**¡Instalación completada!** Ahora puedes incrustar casos clínicos de Radiopaedia en tus cursos.
