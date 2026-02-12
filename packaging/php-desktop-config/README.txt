Barangay Documents Manager - PHP Desktop Version
=================================================

INSTALLATION WITH PHP DESKTOP:
------------------------------
1. Download PHP Desktop (Chrome edition) from:
   https://github.com/cztomczak/phpdesktop/releases

2. Extract PHP Desktop to a folder (e.g., C:\BarangayDocs)

3. Copy the entire Barangay app to the PHP Desktop "www" folder

4. Copy settings.json from this folder to the PHP Desktop root folder
   (overwrite the existing settings.json)

5. Install MySQL separately or use portable MySQL:
   - Extract portable MySQL to "mysql" folder
   - Configure MySQL connection in .env file

6. Run the application:
   - Double-click phpdesktop-chrome.exe
   - On first run, it will initialize the database
   - Login with default credentials (admin / admin123)


CREATING AN INSTALLER:
----------------------
Use Inno Setup to create a Windows installer:

1. Download Inno Setup from: https://jrsoftware.org/isdl.php

2. Create a script (installer.iss) with these sections:
   [Setup]
   AppName=Barangay Documents Manager
   AppVersion=1.0
   DefaultDirName={autopf}\BarangayDocs
   DefaultGroupName=Barangay Documents
   OutputDir=output
   OutputBaseFilename=BarangayDocumentsSetup
   
   [Files]
   Source: "phpdesktop-chrome.exe"; DestDir: "{app}"
   Source: "www\*"; DestDir: "{app}\www"; Flags: recursesubdirs
   Source: "mysql\*"; DestDir: "{app}\mysql"; Flags: recursesubdirs
   
   [Icons]
   Name: "{group}\Barangay Documents"; Filename: "{app}\phpdesktop-chrome.exe"
   Name: "{autodesktop}\Barangay Documents"; Filename: "{app}\phpdesktop-chrome.exe"
   
   [Run]
   Filename: "{app}\phpdesktop-chrome.exe"; Description: "Launch application"; Flags: postinstall nowait

3. Compile with Inno Setup to create the installer .exe


DISTRIBUTION:
-------------
Your final installer package should include:
- PHP Desktop executable
- Complete application code
- Portable MySQL (optional, or require separate installation)
- Installation instructions
- Desktop shortcut creation


ADVANTAGES OF PHP DESKTOP:
--------------------------
- Native Windows application appearance
- No browser address bar visible
- Better user experience for non-technical users
- Can be distributed as single installer
- Offline operation guaranteed


NOTES:
------
- First launch will initialize the database
- All data is stored locally
- Create regular backups from Settings > Backup & Restore
- For updates, replace www folder contents and restart

