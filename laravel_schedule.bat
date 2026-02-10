@echo off
echo ==========================================
echo Ejecutando programador de Laravel
echo Fecha: %date% %time%
echo ==========================================

REM Cambiar al directorio del proyecto
cd /d C:\xampp\htdocs\8vo\Platform

REM Ejecutar el schedule de Laravel
C:\xampp\php\php.exe artisan schedule:run

echo ==========================================
echo Tarea completada
echo ==========================================