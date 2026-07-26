@echo off
REM Krayin CRM - cPanel Deployment Script for Windows (FIXED VERSION)
REM This script prepares your Laravel application for deployment

echo =========================================
echo Krayin CRM - Deployment Preparation Script
echo =========================================
echo.

set DEPLOY_DIR=deploy
set DOMAIN=studentportal.snzventures.com

REM Check if we're in the right directory
if not exist "artisan" (
    echo [ERROR] artisan file not found. Please run this script from the project root.
    pause
    exit /b 1
)

echo [OK] Found Laravel project

REM Create deployment directory
echo.
echo Step 1: Creating deployment directory...
if exist %DEPLOY_DIR% rmdir /s /q %DEPLOY_DIR%
mkdir %DEPLOY_DIR%
echo [OK] Deployment directory created: %DEPLOY_DIR%

REM Copy necessary files and directories
echo.
echo Step 2: Copying project files...

REM Directories to copy
set DIRS=app bootstrap config database lang packages public resources routes storage tests

for %%d in (%DIRS%) do (
    if exist "%%d" (
        echo [INFO] Copying %%d\...
        xcopy "%%d" "%DEPLOY_DIR%\%%d" /E /I /H /Y >nul 2>&1
        echo [OK] Copied: %%d\
    ) else (
        echo [WARNING] Directory not found: %%d\
    )
)

REM Files to copy
if exist "composer.json" (
    copy "composer.json" "%DEPLOY_DIR%\composer.json" >nul
    echo [OK] Copied: composer.json
)

if exist "composer.lock" (
    copy "composer.lock" "%DEPLOY_DIR%\composer.lock" >nul
    echo [OK] Copied: composer.lock
)

if exist "artisan" (
    copy "artisan" "%DEPLOY_DIR%\artisan" >nul
    echo [OK] Copied: artisan
)

echo [OK] All files copied

REM Copy vendor folder if exists
if exist "vendor" (
    echo [INFO] Copying vendor\ folder (this may take a while)...
    xcopy "vendor" "%DEPLOY_DIR%\vendor" /E /I /H /Y >nul 2>&1
    echo [OK] Copied: vendor\
) else (
    echo [WARNING] vendor\ folder not found. You need to run: composer install
)

REM Create production .env if it doesn't exist
echo.
echo Step 3: Setting up .env file...
if not exist "%DEPLOY_DIR%\.env" (
    if exist ".env.production.example" (
        copy ".env.production.example" "%DEPLOY_DIR%\.env" >nul
        echo [OK] Created .env from .env.production.example
        echo [WARNING] Please update %DEPLOY_DIR%\.env with your production settings
    ) else (
        if exist ".env.example" (
            copy ".env.example" "%DEPLOY_DIR%\.env" >nul
        ) else (
            echo APP_ENV=production > "%DEPLOY_DIR%\.env"
        )
        echo [WARNING] Created basic .env file. Please update it with production settings.
    )
) else (
    echo [OK] .env already exists in deploy directory
)

REM Remove development files
echo.
echo Step 4: Removing development files...

if exist "%DEPLOY_DIR%\node_modules" (
    rmdir /s /q "%DEPLOY_DIR%\node_modules"
    echo [OK] Removed: node_modules\
)

if exist "%DEPLOY_DIR%\.git" (
    rmdir /s /q "%DEPLOY_DIR%\.git"
    echo [OK] Removed: .git\
)

if exist "%DEPLOY_DIR%\.github" (
    rmdir /s /q "%DEPLOY_DIR%\.github"
    echo [OK] Removed: .github\
)

REM Remove log files
if exist "%DEPLOY_DIR%\storage\logs" (
    del /q "%DEPLOY_DIR%\storage\logs\*.log" 2>nul
    echo [OK] Removed log files
)

REM Remove cached files
if exist "%DEPLOY_DIR%\bootstrap\cache" (
    del /q "%DEPLOY_DIR%\bootstrap\cache\*.php" 2>nul
    echo [OK] Removed cached files
)

REM Set proper permissions (Windows doesn't have chmod, but we'll try)
echo.
echo Step 5: Setting file permissions...
echo [INFO] Please set permissions manually on server: 755 for storage/ and bootstrap/cache/
echo [OK] Permissions note added

REM Create deployment info file
echo.
echo Step 6: Creating deployment info...
(
echo Deployment Package
echo ==================
echo Generated: %date% %time%
echo Domain: %DOMAIN%
echo Project: Krayin CRM
echo.
echo Next Steps:
echo 1. Upload this entire 'deploy' folder to your cPanel server
echo 2. Move contents to: /home2/origamic/studentportal.snzventures.com/
echo 3. Update .env file with your production database credentials
echo 4. Run: composer install --no-dev --optimize-autoloader
echo 5. Run: php artisan key:generate
echo 6. Run: php artisan migrate --force
echo 7. Run: php artisan config:cache
echo 8. Run: php artisan route:cache
echo 9. Run: php artisan view:cache
echo 10. Set permissions: chmod -R 755 storage/ bootstrap/cache/
echo.
echo For detailed instructions, see DEPLOYMENT.md
) > "%DEPLOY_DIR%\DEPLOYMENT_INFO.txt"
echo [OK] Created DEPLOYMENT_INFO.txt

REM Create zip archive
echo.
echo Step 7: Creating deployment archive...
if exist "deploy.zip" del /f "deploy.zip"
echo [INFO] Creating deploy.zip (this may take a few minutes)...
powershell -Command "Compress-Archive -Path '%DEPLOY_DIR%\*' -DestinationPath 'deploy.zip' -Force" 2>nul
if exist "deploy.zip" (
    echo [OK] Created deploy.zip
) else (
    echo [WARNING] Could not create deploy.zip. You can manually zip the deploy folder.
)

REM Summary
echo.
echo =========================================
echo [OK] Deployment Preparation Complete!
echo =========================================
echo.
echo Deployment package location: %DEPLOY_DIR%\
echo Archive location: deploy.zip
echo.
echo Next steps:
echo 1. Review and update %DEPLOY_DIR%\.env with production settings
echo 2. Upload deploy.zip to cPanel OR upload the deploy/ folder contents
echo 3. Follow the post-upload steps in DEPLOYMENT.md
echo.
echo Quick upload options:
echo   Option A: Upload deploy.zip and extract in cPanel File Manager
echo   Option B: Upload deploy/ folder contents via FTP
echo   Option C: Use cPanel's File Manager to upload individual files
echo.
echo [WARNING] Remember to:
echo   - Update .env with correct database credentials
echo   - Install SSL certificate
echo   - Set proper file permissions
echo   - Run composer install on server (if vendor/ not uploaded)
echo.
echo [INFO] Check deploy.zip size - it should be 50-100MB for a complete Laravel app
echo.
pause