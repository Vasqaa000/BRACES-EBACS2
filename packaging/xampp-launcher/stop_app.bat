@echo off
echo ========================================
echo  Barangay Documents Manager
echo  Stopping Application...
echo ========================================
echo.

REM Kill PHP processes
echo Stopping web server...
taskkill /F /IM php.exe 2>nul

REM Kill MySQL processes
echo Stopping MySQL...
taskkill /F /IM mysqld.exe 2>nul

echo.
echo ========================================
echo  Application stopped successfully!
echo ========================================
echo.

timeout /t 3

