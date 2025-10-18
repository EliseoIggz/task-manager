@echo off
setlocal enabledelayedexpansion
chcp 65001 >nul
title Gestor - Sistema de Tareas
color 0A

set PROJECT_DIR=%~dp0
set XAMPP_DIR=%PROJECT_DIR%xampp

:MENU
cls
echo ════════════════════════════════════════════════════════
echo          GESTOR - SISTEMA DE TAREAS
echo ════════════════════════════════════════════════════════
echo.
echo  [1] Descomprimir XAMPP
echo  [2] Abrir panel de control XAMPP
echo  [3] Configurar base de datos
echo  [4] Sincronizar proyecto
echo  [5] Ejecutar aplicación
echo  [0] Salir
echo.
echo ════════════════════════════════════════════════════════
echo.
set /p opcion="Seleccione opcion: "

if "%opcion%"=="1" goto DESCOMPRIMIR
if "%opcion%"=="2" goto ABRIR_XAMPP
if "%opcion%"=="3" goto CONFIG_BD
if "%opcion%"=="4" goto SINCRONIZAR
if "%opcion%"=="5" goto EJECUTAR
if "%opcion%"=="0" goto SALIR
goto MENU

:DESCOMPRIMIR
cls
echo ════════════════════════════════════════════════════════
echo              DESCOMPRIMIR XAMPP
echo ════════════════════════════════════════════════════════
echo.

if exist "%XAMPP_DIR%\xampp-control.exe" (
    echo [INFO] XAMPP ya esta descomprimido en:
    echo %XAMPP_DIR%
    echo.
    choice /C SN /M "¿Desea descomprimir nuevamente"
    if errorlevel 2 goto MENU
    echo.
    echo Eliminando XAMPP anterior...
    rmdir /s /q "%XAMPP_DIR%" 2>nul
)

echo Buscando archivo comprimido...
echo.

set XAMPP_FILE=
if exist "%PROJECT_DIR%xampp.7z" set XAMPP_FILE=%PROJECT_DIR%xampp.7z
if exist "%PROJECT_DIR%xampp.zip" set XAMPP_FILE=%PROJECT_DIR%xampp.zip
if exist "%PROJECT_DIR%xampp-portable.7z" set XAMPP_FILE=%PROJECT_DIR%xampp-portable.7z
if exist "%PROJECT_DIR%xampp-portable.zip" set XAMPP_FILE=%PROJECT_DIR%xampp-portable.zip

if "%XAMPP_FILE%"=="" (
    echo [ERROR] No se encontro archivo XAMPP comprimido.
    echo.
    echo Coloque un archivo con nombre:
    echo   - xampp.7z
    echo   - xampp.zip
    echo   - xampp-portable.7z
    echo   - xampp-portable.zip
    echo.
    echo En la carpeta: %PROJECT_DIR%
    echo.
    pause
    goto MENU
)

echo [OK] Archivo encontrado: %XAMPP_FILE%
echo.
echo Descomprimiendo...
echo Por favor espere, esto puede tomar varios minutos...
echo.

REM Detectar extension
echo %XAMPP_FILE% | findstr /i ".7z" >nul
if %errorlevel% equ 0 (
    REM Archivo .7z
    set SEVENZIP=
    if exist "C:\Program Files\7-Zip\7z.exe" set SEVENZIP="C:\Program Files\7-Zip\7z.exe"
    if exist "C:\Program Files (x86)\7-Zip\7z.exe" set SEVENZIP="C:\Program Files (x86)\7-Zip\7z.exe"
    
    if "!SEVENZIP!"=="" (
        echo [ERROR] 7-Zip no esta instalado.
        echo Instale 7-Zip desde: https://www.7-zip.org/
        echo O use un archivo .zip en su lugar.
        pause
        goto MENU
    )
    
    !SEVENZIP! x "%XAMPP_FILE%" -o"%PROJECT_DIR%" -y >nul
) else (
    REM Archivo .zip
    powershell -command "Expand-Archive -Path '%XAMPP_FILE%' -DestinationPath '%PROJECT_DIR%' -Force" >nul 2>&1
)

if exist "%XAMPP_DIR%\xampp-control.exe" (
    echo.
    echo [OK] XAMPP descomprimido correctamente.
    echo.
    echo Configurando rutas de XAMPP...
    
    REM Ejecutar setup de XAMPP para configurar rutas
    if exist "%XAMPP_DIR%\setup_xampp.bat" (
        cd /d "%XAMPP_DIR%"
        echo y | call setup_xampp.bat >nul 2>&1
        cd /d "%PROJECT_DIR%"
        echo [OK] XAMPP configurado correctamente.
    )
) else (
    echo.
    echo [ERROR] Error al descomprimir XAMPP.
)
echo.
pause
goto MENU

:ABRIR_XAMPP
cls
echo ════════════════════════════════════════════════════════
echo           ABRIR PANEL DE CONTROL XAMPP
echo ════════════════════════════════════════════════════════
echo.

if not exist "%XAMPP_DIR%\xampp-control.exe" (
    echo [ERROR] XAMPP no encontrado.
    echo Ejecute primero la opcion [1] Descomprimir XAMPP
    echo.
    pause
    goto MENU
)

REM Verificar si XAMPP necesita configuracion inicial
if exist "%XAMPP_DIR%\setup_xampp.bat" (
    cd /d "%XAMPP_DIR%"
    echo y | call setup_xampp.bat >nul 2>&1
    cd /d "%PROJECT_DIR%"
)

echo Abriendo panel de control...
start "" "%XAMPP_DIR%\xampp-control.exe"
echo.
echo [OK] Panel de control abierto.
echo.
echo Desde el panel puede:
echo   - Iniciar/detener Apache
echo   - Iniciar/detener MySQL
echo   - Acceder a configuraciones
echo.
pause
goto MENU

:CONFIG_BD
cls
echo ════════════════════════════════════════════════════════
echo            CONFIGURAR BASE DE DATOS
echo ════════════════════════════════════════════════════════
echo.

if not exist "%XAMPP_DIR%\mysql\bin\mysql.exe" (
    echo [ERROR] MySQL no encontrado.
    echo Ejecute primero la opcion [1] Descomprimir XAMPP
    echo.
    pause
    goto MENU
)

echo Verificando si MySQL esta ejecutandose...
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if %errorlevel% neq 0 (
    echo [AVISO] MySQL no esta ejecutandose.
    echo Iniciando MySQL...
    start /B "" "%XAMPP_DIR%\mysql\bin\mysqld.exe" --defaults-file="%XAMPP_DIR%\mysql\bin\my.ini" --standalone
    timeout /t 3 >nul
)

echo Verificando base de datos...
"%XAMPP_DIR%\mysql\bin\mysql.exe" -u root -e "USE task_manager;" 2>nul
if %errorlevel% equ 0 (
    echo [INFO] La base de datos ya existe.
    echo [AVISO] Esto eliminara todos los datos existentes.
    echo.
    choice /C SN /M "¿Desea recrearla"
    if errorlevel 2 (
        echo.
        echo Base de datos mantenida.
        echo.
        pause
        goto MENU
    )
    echo.
    echo Eliminando base de datos anterior...
    "%XAMPP_DIR%\mysql\bin\mysql.exe" -u root -e "DROP DATABASE task_manager;" 2>nul
)

echo Creando base de datos...
echo.

set SQL_FILE=%XAMPP_DIR%\htdocs\task-manager\database\schema.sql
if not exist "%SQL_FILE%" (
    set SQL_FILE=%PROJECT_DIR%database\schema.sql
)

if not exist "%SQL_FILE%" (
    echo [ERROR] Archivo schema.sql no encontrado.
    echo Ejecute primero la opcion [4] Sincronizar proyecto
    echo.
    pause
    goto MENU
)

"%XAMPP_DIR%\mysql\bin\mysql.exe" -u root < "%SQL_FILE%"

if %errorlevel% equ 0 (
    echo [OK] Base de datos creada correctamente.
    echo.
    echo Base de datos: task_manager
    echo Tablas: users, tasks
    echo Usuario admin: admin@taskmanager.com / admin123
) else (
    echo [ERROR] Error al crear la base de datos.
    echo Verifique que MySQL este ejecutandose.
)
echo.
pause
goto MENU

:SINCRONIZAR
cls
echo ════════════════════════════════════════════════════════
echo            SINCRONIZAR PROYECTO
echo ════════════════════════════════════════════════════════
echo.

if not exist "%XAMPP_DIR%\htdocs" (
    echo [ERROR] XAMPP no encontrado.
    echo Ejecute primero la opcion [1] Descomprimir XAMPP
    echo.
    pause
    goto MENU
)

echo Sincronizando archivos del proyecto...
echo.

set DEST=%XAMPP_DIR%\htdocs\task-manager

if exist "%DEST%" (
    echo [INFO] Eliminando version anterior...
    rmdir /s /q "%DEST%" 2>nul
)

echo Copiando archivos...

mkdir "%DEST%" 2>nul
xcopy "%PROJECT_DIR%app" "%DEST%\app\" /E /I /Y /Q >nul
xcopy "%PROJECT_DIR%public" "%DEST%\public\" /E /I /Y /Q >nul
xcopy "%PROJECT_DIR%api" "%DEST%\api\" /E /I /Y /Q >nul
xcopy "%PROJECT_DIR%database" "%DEST%\database\" /E /I /Y /Q >nul

if exist "%PROJECT_DIR%.htaccess" copy "%PROJECT_DIR%.htaccess" "%DEST%\.htaccess" /Y >nul

if exist "%DEST%\public\index.php" (
    echo [OK] Proyecto sincronizado correctamente.
    echo.
    echo Ubicacion: %DEST%
) else (
    echo [ERROR] Error al sincronizar el proyecto.
)
echo.
pause
goto MENU

:EJECUTAR
cls
echo ════════════════════════════════════════════════════════
echo            EJECUTAR APLICACION
echo ════════════════════════════════════════════════════════
echo.

REM Detectar puerto real de Apache
set APP_PORT=80
netstat -ano | findstr "LISTENING" | findstr ":80 " >nul 2>&1
if errorlevel 1 (
    REM Puerto 80 no esta en uso, verificar 8080
    netstat -ano | findstr "LISTENING" | findstr ":8080 " >nul 2>&1
    if not errorlevel 1 (
        set APP_PORT=8080
    )
)

echo Abriendo aplicacion en el navegador...
echo Puerto detectado: %APP_PORT%
echo.

if "%APP_PORT%"=="80" (
    echo URL: http://localhost/task-manager/public/index.php
    start http://localhost/task-manager/public/index.php
) else (
    echo URL: http://localhost:%APP_PORT%/task-manager/public/index.php
    start http://localhost:%APP_PORT%/task-manager/public/index.php
)

timeout /t 2 >nul

echo.
echo [OK] Navegador abierto.
echo.
echo Credenciales de acceso:
echo   Email: admin@taskmanager.com
echo   Password: admin123
echo.
echo NOTA: Si no carga, asegurese de:
echo   - Apache y MySQL estan iniciados (opcion 2)
echo   - Base de datos configurada (opcion 3)
echo   - Proyecto sincronizado (opcion 4)
echo.
pause
goto MENU

:SALIR
cls
echo.
echo Gracias por usar el Sistema de Gestion de Tareas.
echo.
timeout /t 2 >nul
exit

