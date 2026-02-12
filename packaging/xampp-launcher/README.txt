Barangay Documents Manager - XAMPP Launcher
===========================================

INSTALLATION:
-------------
1. Extract the entire application folder to your desired location
   (e.g., C:\BarangayDocs)

2. Double-click "start_app.bat" to launch the application
   - This will start MySQL and the web server
   - Your default browser will open automatically

3. Login with default credentials:
   Username: admin
   Password: admin123

4. Change the default password immediately in Settings


STOPPING THE APPLICATION:
-------------------------
1. Double-click "stop_app.bat"
   OR
2. Close the command prompt window where start_app.bat is running


CREATING A DESKTOP SHORTCUT:
----------------------------
1. Right-click on "start_app.bat"
2. Select "Create shortcut"
3. Move the shortcut to your Desktop
4. (Optional) Right-click the shortcut, select Properties, and change the icon


TROUBLESHOOTING:
---------------
Problem: Port 8080 is already in use
Solution: Edit start_app.bat and change "8080" to another port (e.g., "8081")

Problem: MySQL fails to start
Solution: Check if another MySQL service is running. Stop it or change the MySQL port.

Problem: Application doesn't open in browser
Solution: Manually open your browser and go to http://localhost:8080


BACKUP & RESTORE:
-----------------
- Create backups regularly from Settings > Backup & Restore
- Store backups in a safe location (external drive, cloud storage)
- Backup files are stored in: storage/backups/


DATA LOCATION:
--------------
- Database: Uses local MySQL (data stored in xampp/mysql/data/barangay_app)
- Generated PDFs: storage/archives/
- Backups: storage/backups/


SUPPORT:
--------
For issues or questions, refer to the main README.md file in the project root.

