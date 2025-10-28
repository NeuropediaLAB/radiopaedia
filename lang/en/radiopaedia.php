<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * English language strings for radiopaedia module
 *
 * @package    mod_radiopaedia
 * @copyright  2024 Your Institution
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['modulename'] = 'Caso Clínico Radiopaedia';
$string['modulenameplural'] = 'Casos Clínicos Radiopaedia';
$string['modulename_help'] = 'El módulo de Casos Clínicos Radiopaedia permite incrustar casos clínicos interactivos de Radiopaedia.org directamente en tu curso de Moodle.

Los estudiantes pueden:
* Ver imágenes médicas interactivas (CT, MRI, X-Ray)
* Navegar por estudios radiológicos completos
* Acceder a información clínica y diagnósticos
* Aprender con casos reales de alta calidad

Simplemente pega la URL de cualquier caso de Radiopaedia y el módulo lo incrustará automáticamente.';

$string['pluginadministration'] = 'Administración de Radiopaedia';
$string['pluginname'] = 'Caso Clínico Radiopaedia';

// Settings
$string['radiopaedianame'] = 'Nombre del caso';
$string['radiopaedianame_help'] = 'Nombre descriptivo para identificar este caso clínico en tu curso.';
$string['caseurl'] = 'URL del caso de Radiopaedia';
$string['caseurl_help'] = 'Pega la URL completa del caso de Radiopaedia que quieres mostrar. 

Ejemplos de URLs válidas:
* https://radiopaedia.org/cases/48328
* https://radiopaedia.org/play/85715/entry/1670595/case/48328
* https://radiopaedia.org/play/85715/entry/1670595/case/48328/studies/53224?new_full_screen_viewer=true

El módulo detectará automáticamente si tiene visualizador interactivo.';

$string['displayoptions'] = 'Opciones de visualización';
$string['width'] = 'Ancho (%)';
$string['width_help'] = 'Ancho del visor como porcentaje del espacio disponible (1-100).';
$string['height'] = 'Alto (píxeles)';
$string['height_help'] = 'Altura del visor en píxeles. Recomendado: 600-800 para una buena visualización.';
$string['fullscreen'] = 'Usar visualizador de pantalla completa';
$string['fullscreen_help'] = 'Si está disponible, usar el visualizador interactivo de pantalla completa de Radiopaedia para mejor experiencia.';

// Errors
$string['invalidurl'] = 'URL de Radiopaedia inválida';
$string['urlempty'] = 'Debes proporcionar una URL de Radiopaedia';
$string['urlnotradiopaedia'] = 'La URL debe ser de radiopaedia.org';

// View page
$string['viewcase'] = 'Ver caso en Radiopaedia';
$string['openinfullscreen'] = 'Abrir en pantalla completa';
$string['radiopaediasource'] = 'Fuente: Radiopaedia.org';

// Capabilities
$string['radiopaedia:addinstance'] = 'Añadir un nuevo caso de Radiopaedia';
$string['radiopaedia:view'] = 'Ver casos de Radiopaedia';

// Privacy
$string['privacy:metadata'] = 'El plugin de Casos Clínicos Radiopaedia no almacena ningún dato personal.';
