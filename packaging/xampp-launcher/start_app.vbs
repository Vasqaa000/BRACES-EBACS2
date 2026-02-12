Option Explicit

' Alternative launcher for clients - VBScript version
' Use this if start_app.bat doesn't work

Dim WshShell, objFSO, installDir, cmdCommand
Dim intReturn, strMessage, mysqlCheck

Set WshShell = CreateObject("WScript.Shell")
Set objFSO = CreateObject("Scripting.FileSystemObject")

' Get installation directory (go up two levels from packaging/xampp-launcher)
installDir = objFSO.GetParentFolderName(objFSO.GetParentFolderName(WScript.ScriptFullName))

' Check if PHP is available
On Error Resume Next
intReturn = WshShell.Run("php --version", 0, True)
On Error GoTo 0

If intReturn <> 0 Then
    MsgBox "PHP is not installed or not in PATH!" & vbCrLf & vbCrLf & _
           "Please make sure XAMPP is installed.", vbCritical, "Error Starting Application"
    WScript.Quit 1
End If

' Check if MySQL is running
mysqlCheck = WshShell.Run("cmd /c netstat -an | findstr :3306", 0, True)
If mysqlCheck <> 0 Then
    strMessage = "MySQL is not running!" & vbCrLf & vbCrLf & _
                 "Please:" & vbCrLf & _
                 "1. Open XAMPP Control Panel" & vbCrLf & _
                 "2. Click 'Start' next to MySQL" & vbCrLf & _
                 "3. Wait for it to turn green" & vbCrLf & _
                 "4. Run this launcher again" & vbCrLf & vbCrLf & _
                 "Click OK to open XAMPP Control Panel now."
    MsgBox strMessage, vbExclamation, "MySQL Required"
    
    ' Try to open XAMPP Control Panel
    On Error Resume Next
    WshShell.Run "C:\xampp\xampp-control.exe"
    On Error GoTo 0
    
    WScript.Quit 1
End If

' Check if server is already running
Dim serverCheck
serverCheck = WshShell.Run("cmd /c netstat -an | findstr :8000", 0, True)

If serverCheck = 0 Then
    ' Server already running, just open browser
    WshShell.Run "http://localhost:8000"
    MsgBox "Application is already running!" & vbCrLf & vbCrLf & _
           "Your browser will open now.", vbInformation, "Already Running"
Else
    ' Start PHP built-in server
    cmdCommand = "cmd /c cd /d " & Chr(34) & installDir & Chr(34) & " && " & _
                 "start " & Chr(34) & "Barangay Documents Manager - Server" & Chr(34) & _
                 " /MIN cmd /k " & _
                 "title Barangay Documents Manager - Server (Do not close) && " & _
                 "color 0A && " & _
                 "echo ============================================================ && " & _
                 "echo   BARANGAY DOCUMENTS MANAGER - SERVER && " & _
                 "echo ============================================================ && " & _
                 "echo. && " & _
                 "echo Server is running on: http://localhost:8000 && " & _
                 "echo. && " & _
                 "echo Keep this window open while using the application. && " & _
                 "echo You can minimize it, but DO NOT CLOSE it. && " & _
                 "echo. && " & _
                 "echo To stop the application: && " & _
                 "echo   - Close this window, OR && " & _
                 "echo   - Press Ctrl+C && " & _
                 "echo. && " & _
                 "echo ============================================================ && " & _
                 "echo. && " & _
                 "php -S localhost:8000 -t public"
    
    WshShell.Run cmdCommand, 1, False
    
    ' Wait for server to start
    WScript.Sleep 3000
    
    ' Open browser
    WshShell.Run "http://localhost:8000"
    
    ' Show helpful message
    strMessage = "Barangay Documents Manager is starting..." & vbCrLf & vbCrLf & _
                 "• Your browser will open automatically" & vbCrLf & _
                 "• A minimized window is running the server" & vbCrLf & _
                 "• Keep the server window open while using the app" & vbCrLf & _
                 "• To close the app, close the server window" & vbCrLf & vbCrLf & _
                 "If your browser doesn't open, go to:" & vbCrLf & _
                 "http://localhost:8000"
    
    MsgBox strMessage, vbInformation, "Application Started"
End If

WScript.Quit 0

