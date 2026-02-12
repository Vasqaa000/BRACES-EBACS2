# 📄 Barangay Documents Manager (EBACS2)

> A comprehensive, offline-first web application for managing barangay documents, resident records, and appointments.

[![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-blue)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-orange)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/License-Open%20Source-green)](LICENSE)

**EBACS2** (Electronic Barangay Administration and Certification System) is a powerful, privacy-first document management system built specifically for Philippine barangays. Manage resident records, generate official documents, schedule appointments, and maintain complete audit trails—all while keeping data secure and local.

## 📑 Table of Contents

- [Features](#-features)
- [Requirements](#-requirements)
- [Installation](#-installation)
- [First Run Setup](#first-run-setup)
- [Usage Guide](#usage-guide)
- [Security Features](#security-features)
- [File Structure](#file-structure)
- [Troubleshooting](#troubleshooting)
- [Development](#development)
- [Contributing](#contributing)
- [License](#license)
- [Quick Start Summary](#quick-start-summary)

## 📸 Screenshots

> **Note**: Add screenshots of your application here to showcase the interface.
>
> Recommended screenshots:
> - Dashboard view
> - Person management interface
> - Document generation form
> - Generated PDF sample
> - Appointment calendar
> - Settings page

## ✨ Features

### Core Functionality
- 👥 **Person Management** - CRUD operations for resident records with consent tracking
- 📝 **Document Generation** - Create printable PDFs from customizable HTML templates
- 📋 **Template Editor** - Manage document templates (Barangay Clearance, Certificate of Residency, Certificate of Indigency, etc.)
- 📅 **Appointment Scheduling** - Calendar view with optional email and Google Calendar sync
- 🔍 **Audit Logging** - Complete audit trail of all actions with timestamps and IP tracking
- 💾 **Backup & Restore** - Easy data backup and restoration with one-click functionality

### Security & Privacy
- 🔒 **Privacy-First Design** - All data stored locally, optional online features require explicit opt-in
- ✅ **Consent Tracking** - Explicit consent required for all personal data collection
- 🔐 **Encrypted Storage** - Sensitive settings encrypted at rest
- 🛡️ **SQL Injection Prevention** - PDO prepared statements throughout
- 🔑 **Secure Authentication** - Bcrypt password hashing

### Advanced Features
- 👨‍💼 **Multi-User Support** - User management with role-based access and signup approval system
- 📧 **Email Integration** - Optional SMTP email for appointment reminders
- 📆 **Google Calendar Sync** - Optional integration with Google Calendar
- 🌐 **Offline Operation** - Works completely offline by default
- 📊 **Comprehensive Reporting** - Audit logs and activity tracking

## 🔧 Requirements

### System Requirements
- **Operating System**: Windows 10/11 (primary), Linux/macOS (compatible)
- **PHP**: 8.1 or higher
- **MySQL**: 8.0+ or MariaDB 10.x+
- **Composer**: Latest version for dependency management
- **Web Browser**: Modern browser (Chrome, Firefox, Edge, Safari)

### Required PHP Extensions
- ✅ PDO
- ✅ PDO_MySQL
- ✅ JSON
- ✅ OpenSSL
- ✅ ZipArchive
- ✅ mbstring (recommended)

### Hardware Recommendations
- **Processor**: Dual-core 2.0 GHz or better
- **RAM**: 4GB minimum, 8GB recommended
- **Storage**: 500MB for application + space for documents and backups

## 🚀 Installation

### Option A: Quick Install (Recommended)

1. **Install Portable XAMPP**
   ```
   - Download portable XAMPP from https://www.apachefriends.org/
   - Extract to C:\BarangayDocs\xampp
   ```

2. **Clone/Extract Application**
   ```bash
   cd C:\BarangayDocs
   # Extract or clone this repository here
   ```

3. **Install Dependencies**
   ```bash
   composer install
   ```

4. **Configure Environment**
   ```bash
   # Copy .env.example to .env
   copy .env.example .env
   
   # Edit .env and set your database credentials
   # See .env.example for all available configuration options
   ```
   
   **Important:** The `.env` file contains sensitive information and should never be committed to version control. It is already included in `.gitignore`.

5. **Initialize Database**
   ```bash
   # Start MySQL first
   xampp\mysql\bin\mysqld.exe
   
   # Run initialization script
   php scripts\init.php
   ```

6. **Start Application**
   ```bash
   # Option 1: Use the start server script
   start-server.bat
   
   # Option 2: Manual start with PHP built-in server
   php -S localhost:8080 -t public public\router.php
   
   # Option 3: Use init and start (initializes DB first)
   init-and-start.bat
   ```

### Option B: Using Composer Directly (Simplest)

1. **Clone or Download Repository**
   ```bash
   git clone https://github.com/YOUR_USERNAME/EBACS2.git
   cd EBACS2
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Configure Environment**
   ```bash
   copy .env.example .env
   # Edit .env with your database credentials
   ```

4. **Initialize Database**
   ```bash
   php scripts\init.php
   ```

5. **Start Server**
   ```bash
   start-server.bat
   # Or: php -S localhost:8080 -t public public\router.php
   ```

## First Run Setup

1. **Access the Application**
   - Open http://localhost:8080 in your browser
   - Or launch via desktop shortcut/PHP Desktop

2. **Default Login Credentials**
   ```
   Username: admin
   Password: admin123
   ```
   
   **⚠️ SECURITY WARNING:** The default password is publicly known. You MUST change it immediately after first login to secure your system.

3. **Important First Steps**
   - **CRITICAL:** Change the default admin password immediately
   - Configure barangay information in Settings
   - Review and customize document templates
   - Set up regular backups
   - Review the security features section below

## 📖 Usage Guide

### Managing Persons

1. Navigate to **Persons** from the sidebar
2. Click **Add Person** to create a new record
3. **Important**: Check the consent box after reading the privacy notice
4. Fill in personal information and address details
5. Optionally add ID information (stored securely)
6. Click **Save Person**

**Privacy Notice Text** (shown to users):
> This system stores personal information (name, address, ID references) for the sole purpose of processing barangay documents and scheduling appointments. Records are stored locally on this device. By proceeding you consent to this data being stored locally. Contact the barangay data controller for requests to access or delete your records.

### Generating Documents

1. Navigate to **Documents** → **Generate Document**
2. Select a document template
3. Either:
   - Select an existing person (auto-fills information), OR
   - Enter information manually
4. Fill in additional fields (purpose, issue date, etc.)
5. Click **Preview Document** to review
6. If correct, click **Generate PDF**
7. The PDF will open in a new tab for printing

### Managing Templates

1. Navigate to **Templates**
2. Three templates are pre-loaded:
   - Barangay Clearance
   - Certificate of Residency
   - Certificate of Indigency
3. Click **Create Template** to add new ones
4. Use `{{token_name}}` syntax for dynamic fields:
   - `{{first_name}}`, `{{last_name}}`, `{{middle_name}}`
   - `{{barangay}}`, `{{municipality}}`, `{{province}}`
   - `{{birthdate}}`, `{{gender}}`
   - `{{purpose}}`, `{{issued_on}}`, `{{issued_by}}`
5. Include complete HTML with inline styles

### Scheduling Appointments

1. Navigate to **Appointments**
2. Use **Calendar View** for visual scheduling
3. Click **Create Appointment**
4. Fill in details (title, date/time, person, location)
5. Optionally link to a person record
6. If Google Calendar is configured, appointment syncs automatically

### Settings Configuration

#### Barangay Information
- Configure your barangay name, municipality, and province
- Set the barangay captain name for document signatures

#### SMTP Email (Optional)
To enable email reminders:
1. Go to **Settings**
2. Enter SMTP server details:
   - Host: `smtp.gmail.com` (for Gmail)
   - Port: `587`
   - Username: Your email address
   - Password: Your email password (stored encrypted)
3. Click **Save Settings**

**Gmail Setup**:
- Use an App Password (not your regular password)
- Enable 2-factor authentication
- Generate App Password at: https://myaccount.google.com/apppasswords

#### Google Calendar (Optional)
To sync appointments with Google Calendar:
1. Create a Google Cloud Project
2. Enable Google Calendar API
3. Create OAuth 2.0 credentials
4. Get refresh token using OAuth2 flow
5. Enter Client ID, Client Secret, and Refresh Token in Settings
6. All values are stored encrypted

### Backup & Restore

#### Creating a Backup
1. Navigate to **Settings** → **Backup & Restore**
2. Click **Download Backup**
3. Save the ZIP file to a safe location (external drive, cloud storage)
4. Backup includes:
   - Complete database dump
   - All generated PDF documents

#### Restoring a Backup
1. Navigate to **Settings** → **Backup & Restore**
2. Click **Choose File** and select your backup ZIP
3. Click **Restore Backup**
4. Confirm the action (this overwrites current data!)

**Backup Best Practices**:
- Create backups daily or weekly
- Store in multiple locations
- Keep backups for at least 7 years (default retention policy)
- Test restore process periodically

## 🔒 Security Features

### Data Protection
- **Consent Tracking**: All person records require explicit consent
- **Encrypted Secrets**: SMTP passwords and OAuth tokens encrypted at rest
- **Audit Logging**: All actions logged with user, timestamp, and IP
- **Parameterized Queries**: SQL injection prevention via PDO prepared statements
- **Password Hashing**: Bcrypt hashing for user passwords
- **Data Minimization**: Only essential fields stored

### Changing Admin Password

**Method 1: Through the Application (Recommended)**
1. Login with default credentials
2. Navigate to User Management or Settings
3. Select "Change Password"
4. Enter your new secure password
5. Save changes

**Method 2: Direct Database Update (If locked out)**
1. Generate a password hash:
   ```bash
   php -r "echo password_hash('your_new_password', PASSWORD_BCRYPT);"
   ```
2. Update the database:
   ```sql
   UPDATE users 
   SET password_hash = 'paste_generated_hash_here' 
   WHERE username = 'admin';
   ```

**Password Requirements:**
- Minimum 8 characters
- Mix of uppercase and lowercase letters recommended
- Include numbers and special characters for better security

## 📁 File Structure

```
EBACS2/
├── app/
│   ├── Controllers/      # Request handlers (Auth, User, Person, Document, etc.)
│   ├── Models/          # Database models (User, Person, Document, Template, Appointment)
│   ├── Services/        # Business logic (PDF, Email, Google Calendar)
│   ├── Core/            # Core utilities (Database, Encryption, Security, AuditLog)
│   └── Views/           # UI templates (HTML/PHP views)
│       ├── layouts/     # Header and footer
│       ├── users/       # User management views
│       ├── persons/     # Person management views
│       ├── documents/   # Document generation views
│       ├── templates/   # Template management views
│       ├── appointments/# Appointment scheduling views
│       └── settings/    # Settings and configuration views
├── bootstrap/
│   ├── bootstrap.php    # Application bootstrap
│   ├── Autoloader.php   # PSR-4 autoloader
│   └── EnvLoader.php    # Environment variable loader
├── database/
│   ├── migrations/      # Database schema migrations (001-006)
│   └── seeds/           # Sample data (document templates)
├── public/
│   ├── index.php        # Application entry point
│   ├── router.php       # Built-in server router
│   ├── setup.php        # Web-based setup wizard
│   ├── assets/          # CSS, JS, images
│   │   └── js/          # JavaScript files
│   └── uploads/         # User uploaded files (excluded from git)
├── scripts/
│   ├── init.php         # Database initialization script
│   ├── backup.php       # Backup utility
│   ├── restore.php      # Restore utility
│   └── generate_key.php # Encryption key generator
├── storage/
│   ├── archives/        # Generated PDFs by year (excluded from git)
│   ├── backups/         # Database backups (excluded from git)
│   ├── logs/            # Application logs (excluded from git)
│   └── secret.key       # Encryption key (excluded from git)
├── packaging/           # Deployment configurations
│   ├── xampp-launcher/  # XAMPP launcher scripts
│   └── php-desktop-config/ # PHP Desktop configuration
├── vendor/              # Composer dependencies (excluded from git)
├── .env                 # Environment configuration (excluded from git)
├── .env.example         # Environment template (committed)
├── .gitignore           # Git exclusions
├── composer.json        # PHP dependencies
├── composer.lock        # Dependency lock file
├── start-server.bat     # Server start script
├── init-and-start.bat   # Initialize and start script
├── stop-server.bat      # Server stop script
└── README.md           # This file
```

## 🔧 Troubleshooting

For detailed troubleshooting, see **`TROUBLESHOOTING.md`**.

### Common Issues

#### Application Won't Start
**Problem**: Port 8080 already in use  
**Solution**: Change port in start_app.bat or use `php -S localhost:8081`

**Problem**: MySQL connection failed  
**Solution**: 
- Check MySQL is running
- Verify credentials in .env file
- Test connection: `mysql -u root -p`

### PDF Generation Fails
**Problem**: mPDF errors  
**Solution**:
- Ensure storage/archives has write permissions
- Check PHP memory limit (increase to 256M if needed)
- Verify mPDF installed: `composer require mpdf/mpdf`

### Database Issues
**Problem**: Tables don't exist  
**Solution**: Run initialization script: `php scripts\init.php`

**Problem**: Migrations fail  
**Solution**: 
- Check MySQL is running
- Manually import: `mysql -u root < database/migrations/001_init.sql`

### Email Not Sending
**Problem**: SMTP connection fails  
**Solution**:
- Verify SMTP credentials
- For Gmail, use App Password not regular password
- Check firewall isn't blocking port 587

## 💻 Development

### Testing the Application

For comprehensive testing instructions, see `LOCAL_TESTING_GUIDE.md`.

**Quick Manual Testing Checklist:**
1. Login with default credentials (admin/admin123)
2. Change admin password
3. Create a person record with consent
4. Generate a document from template
5. View and print PDF
6. Create an appointment
7. Test backup and restore functionality
8. Configure settings (barangay info, SMTP, etc.)
9. Test user management and signup approval (if multi-user enabled)

### Adding New Document Templates
1. Create HTML template with `{{tokens}}`
2. Add via UI: Templates → Create Template
3. Or insert directly into database:
```sql
INSERT INTO document_templates (name, description, html_content)
VALUES ('Template Name', 'Description', '<html>...</html>');
```

### Customizing Styles
- Edit `app/Views/layouts/header.php` for global styles
- Use Bootstrap 5 classes throughout
- Inline styles in document templates for PDF generation

## 🗂️ Data Retention & Privacy

### Legal Compliance
- Default retention: 7 years (configurable in Settings)
- Audit logs track all data access and modifications
- Consent captured and timestamped for each person
- Data stored locally only (no cloud sync by default)

### GDPR/Privacy Considerations
- Right to access: Persons can view their records
- Right to deletion: Admin can delete records (logged in audit trail)
- Data minimization: Only essential fields collected
- Consent required: Cannot create person without consent
- Privacy notice displayed before data collection

### Deleting Old Records
**Warning**: Consult legal counsel before deleting records.

To delete records older than retention period:
```sql
-- Backup first!
-- Find old records
SELECT * FROM persons 
WHERE created_at < DATE_SUB(NOW(), INTERVAL 7 YEAR);

-- Delete (if legally permitted)
DELETE FROM persons 
WHERE created_at < DATE_SUB(NOW(), INTERVAL 7 YEAR);
```

## 💬 Support & Updates

### Getting Help
- Review this README thoroughly
- Check `LOCAL_TESTING_GUIDE.md` for testing instructions
- Check `TROUBLESHOOTING.md` for common issues
- Review audit logs for error tracking: `storage/logs/`

### Updating the Application
1. **ALWAYS create a backup first!**
2. Pull latest changes from repository
3. Run `composer install` to update dependencies
4. Run any new database migrations
5. Clear any caches if applicable
6. Test thoroughly in a development environment first

### Common Customizations
- **Change app name**: Edit `.env` → `APP_NAME`
- **Add document templates**: Templates → Create Template
- **Modify fields**: Update Models and Views
- **Change retention period**: Settings → Data Retention

### Security Best Practices
- Never commit `.env` file to version control
- Change default passwords immediately
- Keep PHP and MySQL updated
- Regular backups (daily recommended)
- Review audit logs regularly
- Use strong passwords for all accounts
- Keep the application on a secure network

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request. For major changes, please open an issue first to discuss what you would like to change.

### Development Guidelines
- Follow PSR-4 autoloading standards
- Use PDO prepared statements for all database queries
- Implement proper error handling and logging
- Add comments for complex logic
- Test thoroughly before submitting PR

## 📄 License

This application is provided as-is for barangay use. Modify as needed for your specific requirements.

**Note:** This is an open-source project. Feel free to fork, modify, and distribute according to your needs.

## 🙏 Credits & Acknowledgments

### Built With
- **PHP 8.1+**
- **MySQL 8.0**
- **mPDF** - PDF generation
- **PHPMailer** - Email functionality
- **Google API Client** - Calendar integration
- **Bootstrap 5** - UI framework
- **FullCalendar** - Calendar view

---

---

## ⚡ Quick Start Summary

### For First-Time Setup

1. **Prerequisites**: Install PHP 8.1+, MySQL 8.0+, and Composer
2. **Clone Repository**: `git clone https://github.com/YOUR_USERNAME/EBACS2.git`
3. **Install Dependencies**: `composer install`
4. **Configure**: Copy `.env.example` to `.env` and edit database credentials
5. **Initialize Database**: `php scripts\init.php`
6. **Start Server**: `start-server.bat` or `php -S localhost:8080 -t public public\router.php`
7. **Access**: Open `http://localhost:8080` in your browser
8. **Login**: Use `admin` / `admin123`
9. **⚠️ CRITICAL**: Immediately change the default password!
10. **Configure**: Set up barangay information in Settings
11. **Start Using**: Begin managing documents and appointments!

### Default Credentials
```
Username: admin
Password: admin123
```
**⚠️ SECURITY WARNING**: Change this password immediately after first login!

### Important Documentation Files

- **`README.md`** - This file (main documentation)
- **`LOCAL_TESTING_GUIDE.md`** - Comprehensive testing procedures
- **`TROUBLESHOOTING.md`** - Common issues and solutions
- **`QUICK_START.md`** - Quick start guide
- **`DEVELOPER_SETUP.md`** - Developer setup instructions
- **`ADMIN_SETTINGS_GUIDE.md`** - Settings configuration guide
- **`GOOGLE_CALENDAR_USER_GUIDE.md`** - Google Calendar integration
- **`EMAIL_TROUBLESHOOTING_GUIDE.md`** - Email setup and troubleshooting
- **`.env.example`** - Environment configuration template

### Security Reminders

⚠️ **NEVER commit these files to version control:**
- `.env` (contains database credentials and secrets)
- `storage/secret.key` (encryption key)
- `storage/backups/*` (database backups with real data)
- `storage/archives/*` (generated PDFs with personal information)
- `storage/logs/*` (application logs)
- `public/uploads/*` (user uploaded files)

✅ **Safe to commit:**
- `.env.example` (template with placeholder values)
- All application code (PHP, JS, CSS)
- Database migrations and seeds
- Documentation files
- Configuration templates

### Getting Help

1. Check the documentation files listed above
2. Review `TROUBLESHOOTING.md` for common issues
3. Check application logs in `storage/logs/web.log`
4. Open an issue on GitHub for bugs or feature requests

### Tech Stack

- **Backend**: PHP 8.1+ with custom MVC architecture
- **Database**: MySQL 8.0 / MariaDB 10.x
- **Frontend**: Bootstrap 5, JavaScript, FullCalendar
- **PDF Generation**: mPDF
- **Email**: PHPMailer with SMTP support
- **Calendar Integration**: Google Calendar API
- **Dependencies**: Managed via Composer

---

**Made with ❤️ for Philippine Barangays**

