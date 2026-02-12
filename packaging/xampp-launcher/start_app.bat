@echo off
echo ========================================
echo  Barangay Documents Manager
echo  Starting Application...
echo ========================================
echo.

REM Get the directory where this script is located
set SCRIPT_DIR=%~dp0
cd /d %SCRIPT_DIR%

REM Check if .env file exists
if not exist "..\..\env" (
    echo Creating .env file from .env.example...
    copy /Y "..\..\env.example" "..\..\.env"
)

REM Start MySQL
echo Starting MySQL...
start /B xampp\mysql\bin\mysqld.exe --defaults-file=xampp\mysql\bin\my.ini
timeout /t 3 /nobreak > nul

REM Check if database is initialized
mysql\bin\mysql.exe -u root -e "USE barangay_app" 2>nul
if errorlevel 1 (
    echo Database not initialized. Running initialization...
    cd ..\..
    php scripts\init.php
    cd packaging\xampp-launcher
)

REM Start PHP built-in server
echo Starting web server...
cd ..\..
start /B php -S localhost:8080 -t public

REM Wait a moment for server to start
timeout /t 2 /nobreak > nul

REM Open browser
echo Opening application in browser...
start http://localhost:8080

echo.
echo ========================================
echo  Application is running!
echo  URL: http://localhost:8080
echo  Press Ctrl+C to stop the server
echo ========================================
echo.

REM Keep window open
cmd /k

