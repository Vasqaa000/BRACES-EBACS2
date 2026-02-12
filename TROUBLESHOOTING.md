# EBACS2 Troubleshooting Guide

## Problem: Initialization Hangs at "Running database migrations..."

### Cause
The old `init.php` was calling external `mysql` command which hangs in Windows PowerShell.

### Solution
**FIXED** - New `init.php` uses PDO directly (no external commands).

---

## Problem: "Nothing loads" when opening localhost:8000

### Diagnostic Steps

**Step 1: Test health endpoint**
```
http://localhost:8000/health
```
- If shows "OK" → Server works, issue is in the app
- If doesn't load → Server/port issue

**Step 2: Run connection test**
```bash
php test-connection.php
```
This will show exactly what's wrong.

**Step 3: Check logs**
```
storage/logs/web.log
storage/logs/php_errors.log
```

### Common Causes

#### 1. MySQL Not Running
**Symptoms:**
- Connection test fails
- "Connection timed out" or "Connection refused"

**Fix:**
1. Open XAMPP Control Panel
2. Click "Start" next to MySQL
3. Wait for it to show "Running"
4. Try again

#### 2. Database Doesn't Exist
**Symptoms:**
- Connection test shows "Database 'barangay_app' does NOT exist"

**Fix:**
```bash
php scripts/init.php
```

#### 3. Wrong .env Variables
**Symptoms:**
- Connection test shows wrong host/port/database name

**Fix:**
Edit `.env` file:
```ini
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=barangay_app
DB_USERNAME=root
DB_PASSWORD=
```

#### 4. Port 8000 Already in Use
**Symptoms:**
- "Address already in use" error

**Fix:**
Use different port:
```bash
php -S localhost:8080 -t public public/router.php
```

#### 5. Vendor Folder Missing
**Symptoms:**
- "vendor/autoload.php not found"
- Connection test shows vendor missing

**Fix:**
```bash
composer install
```

---

## Quick Fixes

### Reset Everything
```bash
# 1. Stop any running servers
stop-server.bat

# 2. Test connection
php test-connection.php

# 3. If database missing, initialize
php scripts/init.php

# 4. Start server
start-simple.bat
```

### Manual Database Creation
If `init.php` still has issues, create database manually:

**Option A: phpMyAdmin**
1. Open http://localhost/phpmyadmin
2. Click "New" in left sidebar
3. Database name: `barangay_app`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"
6. Click "Import" tab
7. Choose file: `database/migrations/001_init.sql`
8. Click "Go"
9. Repeat for `database/seeds/seed_templates.sql`

**Option B: Command Line** (if not hanging)
```bash
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE barangay_app;"
C:\xampp\mysql\bin\mysql.exe -u root barangay_app < database/migrations/001_init.sql
C:\xampp\mysql\bin\mysql.exe -u root barangay_app < database/seeds/seed_templates.sql
```

---

## Startup Options (Choose One)

### Option 1: Simple Start (Recommended if DB exists)
```
start-simple.bat
```
- Fastest
- No database checks
- Use if you've already run init.php before

### Option 2: Full Init and Start
```
init-and-start.bat
```
- Runs init.php first
- Use for first-time setup
- May hang if MySQL not responding

### Option 3: Manual Steps
```bash
# Test first
php test-connection.php

# If needed, initialize
php scripts/init.php

# Then start
php -S localhost:8000 -t public public/router.php
```

---

## Still Having Issues?

### Get Detailed Error Info

**1. Enable full error display**

Edit `public/router.php`, line 30-31, change to:
```php
error_reporting(E_ALL);
ini_set('display_errors', '1');
```

**2. Check PHP error log**
```bash
type storage\logs\php_errors.log
```

**3. Check web log**
```bash
type storage\logs\web.log
```

**4. Test PHP directly**
```bash
php -r "echo 'PHP works';"
php -m | findstr pdo
```

**5. Test MySQL directly**
```bash
C:\xampp\mysql\bin\mysql.exe -u root -e "SHOW DATABASES;"
```

---

## Error Messages Explained

### "Database connection failed: SQLSTATE[HY000] [2002] Connection timed out"
**Meaning:** MySQL not responding  
**Fix:** Start MySQL in XAMPP Control Panel

### "Database connection failed: SQLSTATE[HY000] [1049] Unknown database 'barangay_app'"
**Meaning:** Database doesn't exist  
**Fix:** Run `php scripts/init.php`

### "vendor/autoload.php not found"
**Meaning:** Composer dependencies not installed  
**Fix:** Run `composer install`

### "Fatal error: Class 'App\...' not found"
**Meaning:** Autoloader issue  
**Fix:** Check `bootstrap/bootstrap.php` exists and is readable

### Page just shows "OK"
**Meaning:** You're on the health check endpoint  
**Fix:** Go to http://localhost:8000/ (not /health)

---

## Performance Issues

### Slow Page Load
- Check `storage/logs/web.log` for slow queries
- Ensure MySQL has enough memory
- Check for large files in `storage/archives/`

### High CPU Usage
- Check for infinite loops in logs
- Restart PHP server
- Check MySQL process in Task Manager

---

## Contact / Support

If none of these solutions work:

1. Run `php test-connection.php` and save output
2. Check `storage/logs/web.log` for errors
3. Note exact error message from browser
4. Share these details for further help
