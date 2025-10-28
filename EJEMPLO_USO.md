# Ejemplo de Uso - Plugin Radiopaedia para Moodle

## Vista del Profesor

### 1. Añadir Actividad

Cuando el profesor edita el curso y añade una actividad:

```
┌─────────────────────────────────────────────────────────────┐
│ Añadir una actividad o recurso                              │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│ Actividades                                                 │
│  ☑ Tarea                                                    │
│  ☑ Foro                                                     │
│  ☑ Cuestionario                                            │
│  ☑ Caso Clínico Radiopaedia  ← NUEVO!                     │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### 2. Formulario de Configuración

```
╔══════════════════════════════════════════════════════════════╗
║ Agregar Caso Clínico Radiopaedia                            ║
╠══════════════════════════════════════════════════════════════╣
║                                                              ║
║ General                                                      ║
║ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━    ║
║                                                              ║
║ Nombre del caso *                                            ║
║ [Hemorragia Subaracnoidea - Caso de Emergencia          ]   ║
║                                                              ║
║ Descripción                                                  ║
║ ┌──────────────────────────────────────────────────────┐    ║
║ │ Revisa este caso de HSA y identifica los hallazgos   │    ║
║ │ clave en la TC sin contraste. Presta especial        │    ║
║ │ atención a las cisternas basales.                    │    ║
║ └──────────────────────────────────────────────────────┘    ║
║                                                              ║
║ URL del caso de Radiopaedia *                                ║
║ [https://radiopaedia.org/play/85715/entry/1670595/case/]    ║
║ [48328/studies/53224?new_full_screen_viewer=true       ]    ║
║   ℹ️ Pega la URL completa del caso de Radiopaedia           ║
║                                                              ║
║ Opciones de visualización                                    ║
║ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━    ║
║                                                              ║
║ Ancho (%) *            Alto (píxeles) *                      ║
║ [100        ]          [700         ]                        ║
║                                                              ║
║ ☑ Usar visualizador de pantalla completa                    ║
║   ℹ️ Recomendado para mejor experiencia                     ║
║                                                              ║
║ [ Guardar y mostrar ]  [ Guardar y regresar ]  [ Cancelar ] ║
║                                                              ║
╚══════════════════════════════════════════════════════════════╝
```

## Vista del Estudiante

### 3. Vista del Caso en el Curso

```
╔══════════════════════════════════════════════════════════════════╗
║ Curso: Radiología de Emergencias                                ║
╠══════════════════════════════════════════════════════════════════╣
║                                                                  ║
║ Semana 3: Neuroimagen en Urgencias                              ║
║                                                                  ║
║ ├─ 📄 Presentación: TC de Cráneo en Urgencias                   ║
║ ├─ 📺 Video: Interpretación de TC Cerebral                      ║
║ ├─ 🏥 Hemorragia Subaracnoidea - Caso de Emergencia  ← ESTE    ║
║ ├─ 💬 Foro: Discusión de Casos                                  ║
║ └─ 📝 Cuestionario: Evaluación Semanal                          ║
║                                                                  ║
╚══════════════════════════════════════════════════════════════════╝
```

### 4. Visualización del Caso

Cuando el estudiante hace clic en la actividad:

```
╔══════════════════════════════════════════════════════════════════════════╗
║ Hemorragia Subaracnoidea - Caso de Emergencia                           ║
╠══════════════════════════════════════════════════════════════════════════╣
║                                                                          ║
║ Revisa este caso de HSA y identifica los hallazgos clave en la TC sin   ║
║ contraste. Presta especial atención a las cisternas basales.            ║
║                                                                          ║
║ [ 🔗 Ver caso en Radiopaedia ]  Fuente: Radiopaedia.org                ║
║                                                                          ║
║ ┌────────────────────────────────────────────────────────────────────┐  ║
║ │                                                                    │  ║
║ │  ╔════════════════════════════════════════════════════════╗       │  ║
║ │  ║ RADIOPAEDIA.ORG - VISUALIZADOR INTERACTIVO            ║       │  ║
║ │  ╠════════════════════════════════════════════════════════╣       │  ║
║ │  ║                                                        ║       │  ║
║ │  ║         [Imagen de TC de cráneo]                      ║       │  ║
║ │  ║                                                        ║       │  ║
║ │  ║     ┌─────────────────────────────────┐               ║       │  ║
║ │  ║     │   Controles del visualizador   │               ║       │  ║
║ │  ║     │  [←] [→] [↺] [⊕] [⊖] [⛶]      │               ║       │  ║
║ │  ║     └─────────────────────────────────┘               ║       │  ║
║ │  ║                                                        ║       │  ║
║ │  ║  Slice: 45/120  [═════════════════════▓]              ║       │  ║
║ │  ║  Window: Brain  Zoom: 100%                            ║       │  ║
║ │  ║                                                        ║       │  ║
║ │  ╚════════════════════════════════════════════════════════╝       │  ║
║ │                                                                    │  ║
║ └────────────────────────────────────────────────────────────────────┘  ║
║                                                                          ║
║ Información del caso:                                                    ║
║ • Diagnóstico: Hemorragia Subaracnoidea                                 ║
║ • Modalidad: TC sin contraste                                           ║
║ • Hallazgos: Sangre en cisternas basales, fisuras de Silvio            ║
║                                                                          ║
╚══════════════════════════════════════════════════════════════════════════╝
```

## Ventajas del Plugin

### Para el Profesor:

```
✓ Integración Directa
  └─ No necesita copiar/pegar HTML
  └─ Solo pega la URL

✓ Configuración Sencilla
  └─ Formulario intuitivo
  └─ Opciones preconfiguradas

✓ Seguimiento
  └─ Moodle registra visualizaciones
  └─ Completitud automática

✓ Organización
  └─ Casos integrados en el flujo del curso
  └─ Agrupación por semana/tema
```

### Para el Estudiante:

```
✓ Acceso Directo
  └─ Un click desde el curso
  └─ Sin salir de Moodle

✓ Experiencia Completa
  └─ Visualizador interactivo
  └─ Todas las funciones de Radiopaedia

✓ Responsive
  └─ Funciona en escritorio
  └─ Funciona en tablet
  └─ Funciona en móvil

✓ Contextualizado
  └─ Descripción del profesor
  └─ Instrucciones específicas
```

## Comparación: Antes vs Después

### Antes (sin plugin)

Profesor debe:
1. Copiar código iframe de Radiopaedia
2. Crear recurso "Página" o "Etiqueta"
3. Cambiar a modo HTML
4. Pegar el código
5. Ajustar manualmente width/height
6. Probar en diferentes dispositivos
7. Repetir para cada caso

Estudiante ve:
- Iframe básico sin contexto
- Puede no funcionar en móvil
- Sin seguimiento de actividad

### Después (con plugin)

Profesor debe:
1. Añadir "Caso Clínico Radiopaedia"
2. Pegar URL
3. (Opcional) Ajustar tamaño
4. Guardar

Estudiante ve:
- Actividad profesional integrada
- Responsive automáticamente
- Completitud registrada
- Mejor presentación

## Escenarios de Uso Real

### Escenario 1: Curso de Radiología

```
Curso: Radiología Básica
─────────────────────────

Semana 1: Introducción a la TC
├─ Teoría
└─ 3 casos de Radiopaedia (plugin)

Semana 2: RM Cerebral
├─ Teoría
└─ 5 casos de Radiopaedia (plugin)

Semana 3: Radiografía de Tórax
├─ Teoría
└─ 4 casos de Radiopaedia (plugin)

Total: 12 casos integrados fácilmente
```

### Escenario 2: Evaluación con Casos

```
Estructura de Evaluación
────────────────────────

1. Caso Clínico (Radiopaedia plugin)
   ↓
2. Preguntas de Discusión (Foro)
   "¿Qué hallazgos observas?"
   "¿Cuál es tu diagnóstico diferencial?"
   ↓
3. Cuestionario Final
   Basado en los hallazgos del caso
```

### Escenario 3: Biblioteca de Casos

```
Curso: Atlas de Neuropediatría
───────────────────────────────

Tema 1: Malformaciones
├─ Caso 1: Chiari I (plugin)
├─ Caso 2: Dandy-Walker (plugin)
└─ Caso 3: Holoprosencefalia (plugin)

Tema 2: Tumores
├─ Caso 1: Meduloblastoma (plugin)
├─ Caso 2: Astrocitoma (plugin)
└─ Caso 3: Craneofaringioma (plugin)

Cada caso con:
• Descripción clínica
• Preguntas guía
• Referencias adicionales
```

## Tips para Profesores

### ✏️ Nombres Descriptivos

```
✓ BUENO: "HSA - Paciente 45a con cefalea súbita"
✗ MALO: "Caso 1"

✓ BUENO: "Neumonía COVID-19 - TC tórax con vidrio esmerilado"
✗ MALO: "Imagen de tórax"
```

### 📝 Descripciones Útiles

```
✓ BUENO:
"Paciente masculino de 45 años con cefalea súbita severa.
Revisa la TC y busca sangre en los espacios subaracnoideos.
Pregunta de discusión: ¿Qué arterias están afectadas?"

✗ MALO:
"Ver el caso"
```

### 🎯 Organización por Objetivos

```
Objetivo de Aprendizaje: Identificar HSA en TC

├─ Presentación teórica
├─ Caso típico (Radiopaedia)  ← Ejemplo claro
├─ Caso atípico (Radiopaedia) ← Desafío
└─ Evaluación
```

## Métricas de Seguimiento

Lo que Moodle registra automáticamente:

```
Para cada estudiante:
• ¿Vio el caso? ✓
• ¿Cuándo lo vio? (fecha/hora)
• ¿Cuántas veces? (contador)
• ¿Completó la actividad? ✓

Para el profesor:
• % de estudiantes que vieron cada caso
• Tiempo promedio de visualización
• Casos más/menos visitados
```

## Conclusión

El plugin transforma la experiencia de usar Radiopaedia en Moodle:

```
Antes: Complicado, manual, inconsistente
  └─> Ahora: Simple, automático, profesional

Antes: Solo para avanzados en HTML
  └─> Ahora: Cualquier profesor puede usarlo

Antes: Casos aislados
  └─> Ahora: Actividades integradas en el curso

Antes: Sin seguimiento
  └─> Ahora: Completitud y estadísticas
```

---

**¿Listo para empezar?**

```bash
cd /home/arkantu/docker/moodle-radiopaedia
./package.sh
# ¡Y a enseñar con casos reales!
```
