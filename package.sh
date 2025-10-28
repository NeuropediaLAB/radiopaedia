#!/bin/bash

# Script para empaquetar el plugin de Moodle - Radiopaedia

echo "📦 Empaquetando plugin mod_radiopaedia para Moodle..."
echo ""

PLUGIN_NAME="mod_radiopaedia"
VERSION=$(grep "plugin->version" version.php | grep -oP '\d+' | head -1)
DATE=$(date +%Y%m%d)
ZIP_NAME="${PLUGIN_NAME}_v${VERSION}_${DATE}.zip"

# Crear directorio temporal
TEMP_DIR=$(mktemp -d)
PLUGIN_DIR="$TEMP_DIR/radiopaedia"

echo "→ Creando estructura en $PLUGIN_DIR"
mkdir -p "$PLUGIN_DIR"

# Copiar archivos esenciales
echo "→ Copiando archivos..."

cp -r \
  version.php \
  lib.php \
  mod_form.php \
  view.php \
  README.md \
  INSTALL.md \
  db/ \
  lang/ \
  classes/ \
  pix/ \
  "$PLUGIN_DIR/"

# Limpiar archivos innecesarios
find "$PLUGIN_DIR" -name ".DS_Store" -delete
find "$PLUGIN_DIR" -name "Thumbs.db" -delete
find "$PLUGIN_DIR" -name "*~" -delete

# Crear ZIP
echo "→ Creando archivo ZIP..."
cd "$TEMP_DIR"
zip -r "$ZIP_NAME" radiopaedia/ -q

# Mover ZIP al directorio original
mv "$ZIP_NAME" "$OLDPWD/"

# Limpiar
rm -rf "$TEMP_DIR"

echo ""
echo "✅ Plugin empaquetado exitosamente!"
echo ""
echo "📄 Archivo: $ZIP_NAME"
echo "📊 Tamaño: $(du -h "$ZIP_NAME" | cut -f1)"
echo ""
echo "Siguiente paso:"
echo "  1. Sube este archivo a Moodle:"
echo "     Administración > Plugins > Instalar plugins"
echo ""
echo "  2. O cópialo manualmente:"
echo "     unzip $ZIP_NAME -d /path/to/moodle/mod/"
echo ""
