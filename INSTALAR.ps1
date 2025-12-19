# ====================================================================
# SCRIPT DE INSTALACIÓN AUTOMÁTICA - PROYECTO INGÉNESIS LARAVEL
# ====================================================================

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  INSTALACIÓN PROYECTO INGÉNESIS" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Rutas
$PROYECTO = "C:\Users\merin\OneDrive\Escritorio\proyecto_de_servicio"
$ZIP_SOURCE = "C:\Users\merin\Downloads\ingenesis-laravel-completo.zip"

Write-Host "📂 Carpeta del proyecto: $PROYECTO" -ForegroundColor Yellow
Write-Host ""

# Verificar si existe el ZIP
if (Test-Path $ZIP_SOURCE) {
    Write-Host "✅ Archivo ZIP encontrado" -ForegroundColor Green
    
    # Extraer archivos
    Write-Host "📦 Extrayendo archivos..." -ForegroundColor Yellow
    Expand-Archive -Path $ZIP_SOURCE -DestinationPath "$env:TEMP\ingenesis_temp" -Force
    
    # Copiar archivos
    Write-Host "📁 Copiando archivos al proyecto..." -ForegroundColor Yellow
    
    # Copiar resources/views
    Copy-Item -Path "$env:TEMP\ingenesis_temp\ingenesis-proyecto\resources\views\*" -Destination "$PROYECTO\resources\views\" -Recurse -Force
    
    # Copiar routes
    Copy-Item -Path "$env:TEMP\ingenesis_temp\ingenesis-proyecto\routes\*" -Destination "$PROYECTO\routes\" -Recurse -Force
    
    # Public ya está copiado, solo verificamos
    Write-Host "✅ Archivos copiados correctamente" -ForegroundColor Green
    
    # Limpiar archivos temp
    Remove-Item -Path "$env:TEMP\ingenesis_temp" -Recurse -Force
    
} else {
    Write-Host "❌ No se encontró el archivo ZIP" -ForegroundColor Red
    Write-Host "   Descarga primero el ZIP 'ingenesis-laravel-completo.zip'" -ForegroundColor Yellow
    Write-Host "   y colócalo en: C:\Users\merin\Downloads\" -ForegroundColor Yellow
    exit
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  CONFIGURACIÓN ADICIONAL NECESARIA" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Para completar la instalación de Laravel, ejecuta estos comandos:" -ForegroundColor Yellow
Write-Host ""
Write-Host "cd $PROYECTO" -ForegroundColor White
Write-Host "composer install" -ForegroundColor White
Write-Host "copy .env.example .env" -ForegroundColor White
Write-Host "php artisan key:generate" -ForegroundColor White
Write-Host "php artisan serve" -ForegroundColor White
Write-Host ""

Write-Host "========================================" -ForegroundColor Green
Write-Host "  ¡INSTALACIÓN COMPLETADA!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""

# Abrir la carpeta del proyecto
Write-Host "¿Deseas abrir la carpeta del proyecto? (S/N)" -ForegroundColor Yellow
$respuesta = Read-Host
if ($respuesta -eq "S" -or $respuesta -eq "s") {
    Start-Process explorer.exe $PROYECTO
}
