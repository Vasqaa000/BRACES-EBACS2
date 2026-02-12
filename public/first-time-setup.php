<?php
/**
 * First-Time Password Setup
 * Used when admin logs in for the first time with empty password
 */

session_start();
require_once __DIR__ . '/../bootstrap/bootstrap.php';

use App\Core\Database;

// Check if user needs password setup
$needsSetup = $_SESSION['needs_password_setup'] ?? false;
$username = $_SESSION['setup_username'] ?? null;

if (!$needsSetup || !$username) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($password)) {
        $error = 'Password is required';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Password is valid, update database
        try {
            $db = Database::getInstance()->getConnection();
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            
            $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE username = ?");
            $stmt->execute([$passwordHash, $username]);
            
            if ($stmt->rowCount() > 0) {
                // Password set successfully
                $success = true;
                
                // Log the user in
                unset($_SESSION['needs_password_setup']);
                unset($_SESSION['setup_username']);
                
                // Get user ID
                $stmt = $db->prepare("SELECT id, display_name FROM users WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $username;
                $_SESSION['display_name'] = $user['display_name'];
                
                // Redirect to dashboard after 2 seconds
                header("Refresh: 2; url=index.php");
            } else {
                $error = 'Failed to set password. Please try again.';
            }
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First-Time Setup - BRACES</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
            overflow: hidden;
        }
        .header {
            background: #4a5568;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        .content {
            padding: 40px;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-error {
            background: #fed7d7;
            color: #742a2a;
            border-left: 4px solid #f56565;
        }
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border-left: 4px solid #48bb78;
        }
        .alert-info {
            background: #bee3f8;
            color: #2c5282;
            border-left: 4px solid #4299e1;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #4a5568;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #cbd5e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #4299e1;
        }
        .password-requirements {
            font-size: 12px;
            color: #718096;
            margin-top: 5px;
        }
        .password-requirements ul {
            margin-left: 20px;
            margin-top: 5px;
        }
        .btn {
            width: 100%;
            padding: 14px;
            background: #48bb78;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn:hover {
            background: #38a169;
        }
        .btn:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
        }
        .security-note {
            background: #fffbeb;
            border: 1px solid #f59e0b;
            border-radius: 5px;
            padding: 15px;
            margin-top: 20px;
            font-size: 13px;
            color: #78350f;
        }
        .security-note strong {
            display: block;
            margin-bottom: 5px;
            color: #92400e;
        }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #48bb78;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 First-Time Setup</h1>
            <p>Welcome, <?php echo htmlspecialchars($username); ?>!</p>
        </div>
        
        <div class="content">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <strong>✅ Password Set Successfully!</strong><br>
                    Your password has been saved securely. Redirecting to dashboard...
                </div>
                <div class="spinner"></div>
            <?php else: ?>
                <div class="alert alert-info">
                    <strong>🎉 Welcome to BRACES (Barangay Records, Actions, and Civil E-Services)!</strong><br>
                    This is your first login. Please set a secure password for your account.
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <strong>❌ Error:</strong> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="post">
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="password" id="password" required 
                               minlength="8" placeholder="Enter your new password">
                        <div class="password-requirements">
                            <strong>Password Requirements:</strong>
                            <ul>
                                <li>At least 8 characters long</li>
                                <li>Use a mix of letters, numbers, and symbols</li>
                                <li>Avoid common words or patterns</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" required 
                               minlength="8" placeholder="Re-enter your password">
                    </div>
                    
                    <button type="submit" class="btn">Set Password & Continue</button>
                </form>
                
                <div class="security-note">
                    <strong>🔒 Security Note:</strong>
                    Once set, your password can only be reset by a system administrator.
                    Make sure to remember it or store it securely!
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Client-side validation
        document.querySelector('form')?.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            
            if (password !== confirm) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long!');
                return false;
            }
        });
    </script>
</body>
</html>

