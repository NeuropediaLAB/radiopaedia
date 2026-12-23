# Plugin de Moodle: Casos Clínicos Radiopaedia

Plugin para Moodle que permite incrustar casos clínicos interactivos de Radiopaedia.org directamente en tus cursos.

## Descripción

Este plugin permite a los profesores añadir casos clínicos de Radiopaedia como actividades en sus cursos de Moodle. Los estudiantes pueden interactuar con imágenes médicas (CT, MRI, X-Ray) directamente dentro de la plataforma Moodle sin necesidad de salir del curso.

## Características

✅ **Fácil integración**: Simplemente pega la URL del caso de Radiopaedia
✅ **Visualizador interactivo**: Usa el visualizador de pantalla completa de Radiopaedia
✅ **Responsive**: Funciona en escritorio, tablet y móviles
✅ **Configuración flexible**: Ajusta ancho y alto del visor
✅ **Seguimiento de actividad**: Registro de visualizaciones para completitud
✅ **Compatible con GDPR**: No almacena datos personales

## Requisitos

- Moodle 4.0 o superior
- PHP 7.4 o superior
- Conexión a internet (para cargar contenido de Radiopaedia.org)

## Instalación

### Método 1: A través de la interfaz de Moodle

1. Descarga el plugin como archivo ZIP
2. Ve a Administración del sitio > Plugins > Instalar plugins
3. Sube el archivo ZIP
4. Sigue las instrucciones en pantalla
5. Completa la instalación

### Método 2: Manualmente

1. Descomprime el archivo en `/path/to/moodle/mod/radiopaedia`
2. Accede a tu sitio Moodle como administrador
3. Ve a Notificaciones para completar la instalación

### Método 3: Desde tu servidor

```bash
cd /path/to/moodle/mod
git clone https://github.com/yourusername/moodle-mod_radiopaedia.git radiopaedia
# O copia los archivos:
cp -r /path/to/moodle-radiopaedia /path/to/moodle/mod/radiopaedia
```

Luego accede como administrador para completar la instalación.

## Uso

### Para Profesores

1. Activa la edición en tu curso
2. Click en "Añadir una actividad o recurso"
3. Selecciona "Caso Clínico Radiopaedia"
4. Configura el caso:
   - **Nombre**: Título descriptivo del caso
   - **Descripción**: Contexto o instrucciones (opcional)
   - **URL del caso**: Pega la URL completa de Radiopaedia
   - **Ancho**: Porcentaje del ancho (1-100%)
   - **Alto**: Altura en píxeles (recomendado: 600-800)
   - **Pantalla completa**: Activar para mejor visualización
5. Guarda los cambios

### URLs Válidas

Ejemplos de URLs que puedes usar:

```
https://radiopaedia.org/cases/48328
https://radiopaedia.org/play/85715/entry/1670595/case/48328
https://radiopaedia.org/play/85715/entry/1670595/case/48328/studies/53224
https://radiopaedia.org/play/85715/entry/1670595/case/48328/studies/53224?new_full_screen_viewer=true
```

El plugin detectará automáticamente si la URL tiene visualizador interactivo.

### Para Estudiantes

1. Accede al curso
2. Click en la actividad "Caso Clínico Radiopaedia"
3. Interactúa con el caso directamente en la página
4. Click en "Ver caso en Radiopaedia" para abrir en una nueva pestaña (opcional)

## Configuración

### Opciones de Visualización

- **Ancho (%)**: Controla el ancho del iframe (1-100%)
  - 100% = Ancho completo del área de contenido
  - 50% = Mitad del ancho

- **Alto (píxeles)**: Controla la altura del iframe
  - Recomendado: 600-800px para casos complejos
  - Mínimo: 400px
  - Máximo: 1200px

- **Pantalla completa**: Activa el visualizador interactivo de Radiopaedia
  - Recomendado: Siempre activado
  - Proporciona mejor experiencia de usuario

## Casos de Uso Educativos

### Radiología

```
Nombre: Hemorragia Subaracnoidea - Caso de Emergencia
URL: https://radiopaedia.org/cases/12345
Descripción: Revisa este caso de HSA y identifica los hallazgos clave en la TC sin contraste.
```

### Neuropediatría

```
Nombre: Malformación de Chiari Tipo I
URL: https://radiopaedia.org/cases/67890  
Descripción: Analiza las imágenes de RM y describe los hallazgos característicos.
```

### Evaluación

```
Nombre: Caso Clínico Semanal #1
URL: https://radiopaedia.org/cases/11111
Descripción: Estudia este caso y responde las preguntas en el foro a continuación.
```

## Solución de Problemas

### El iframe no carga

**Problema**: El contenido de Radiopaedia no se muestra

**Soluciones**:
1. Verifica que la URL sea válida y accesible
2. Comprueba la conexión a internet
3. Verifica que tu navegador permita iframes de radiopaedia.org
4. Comprueba la configuración de CSP (Content Security Policy) de tu servidor

### Error "URL inválida"

**Problema**: El formulario no acepta la URL

**Solución**:
- Asegúrate de que la URL comience con `https://radiopaedia.org`
- Copia la URL completa desde el navegador
- No uses URLs acortadas

### El visualizador no se ve bien en móviles

**Solución**:
- Ajusta el ancho a 100%
- Usa una altura de 500-600px para móviles
- Activa la opción "Pantalla completa"

## Estructura del Plugin

```
mod/radiopaedia/
├── version.php                 # Información de versión
├── lib.php                     # Funciones principales
├── mod_form.php                # Formulario de configuración
├── view.php                    # Visualización del caso
├── README.md                   # Este archivo
├── INSTALL.md                  # Guía de instalación
├── LICENSE                     # Licencia GPL v3
├── db/
│   ├── access.php             # Capacidades
│   └── install.xml            # Esquema de base de datos
├── lang/
│   └── en/
│       └── radiopaedia.php    # Strings en inglés/español
├── classes/
│   ├── event/
│   │   └── course_module_viewed.php
│   └── privacy/
│       └── provider.php       # GDPR compliance
└── pix/
    └── icon.svg               # Ícono del módulo
```

## Desarrollo

### Requisitos para desarrollo

- Moodle 4.0+ (entorno de desarrollo)
- PHP 7.4+
- Conocimientos de:
  - Moodle Plugin API
  - PHP
  - JavaScript/HTML/CSS

### Contribuir

Las contribuciones son bienvenidas:

1. Fork el repositorio
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## Changelog

### Versión 1.0 (2024-10-27)

- ✅ Versión inicial
- ✅ Soporte para casos individuales de Radiopaedia
- ✅ Visualizador de pantalla completa
- ✅ Opciones de personalización (ancho/alto)
- ✅ Compatible con Moodle 4.0+
- ✅ Cumplimiento GDPR

## Licencia

Este plugin está licenciado bajo GNU GPL v3 o posterior.

Ver [LICENSE](LICENSE) para más detalles.

## Créditos

**Desarrollado por**: Tu Institución
**Año**: 2024
**Propósito**: Educación médica

**Radiopaedia.org**: Este plugin utiliza contenido de Radiopaedia.org. Todos los casos clínicos y imágenes pertenecen a sus respectivos autores en Radiopaedia.org. 

Por favor, respeta los términos de servicio de Radiopaedia y cita siempre la fuente original.

## Soporte

- **Documentación**: Ver README.md e INSTALL.md
- **Issues**: [GitHub Issues](https://github.com/yourusername/moodle-mod_radiopaedia/issues)
- **Preguntas**: [Moodle Forums](https://moodle.org/mod/forum/)

## Agradecimientos

- **Radiopaedia.org**: Por proporcionar un excelente recurso educativo
- **Comunidad Moodle**: Por la plataforma y documentación
- **Contribuidores**: Todos los que ayudan a mejorar este plugin

## Disclaimer

Este plugin no está afiliado oficialmente con Radiopaedia.org. Es una herramienta educativa independiente que facilita la integración de contenido público de Radiopaedia en Moodle.

El uso de este plugin debe respetar los términos de servicio de Radiopaedia.org y todas las leyes aplicables de copyright.

---

**¿Tienes preguntas?** Consulta INSTALL.md o abre un issue en GitHub.
