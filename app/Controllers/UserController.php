<?php

namespace App\Controllers;

use App\Models\User;
use App\Core\AuditLogger;

class UserController
{
    private $userModel;
    private $audit;
    private $authController;

    public function __construct()
    {
        $this->userModel = new User();
        $this->audit = new AuditLogger();
        $this->authController = new AuthController();
    }

    public function index()
    {
        $this->authController->requireAdmin();
        
        $users = $this->userModel->getAllUsers();
        $pendingUsers = $this->userModel->getPendingUsers();
        $pageTitle = 'User Management';
        
        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/users/index.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    public function view($userId)
    {
        $this->authController->requireAdmin();
        
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: /users');
            exit;
        }
        
        $pageTitle = 'View User';
        
        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/users/view.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    public function edit($userId)
    {
        $this->authController->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $user = $this->userModel->findById($userId);
            
            if (!$user) {
                $_SESSION['error'] = 'User not found.';
                header('Location: /users');
                exit;
            }
            
            $pageTitle = 'Edit User';
            
            require __DIR__ . '/../Views/layouts/header.php';
            require __DIR__ . '/../Views/users/edit.php';
            require __DIR__ . '/../Views/layouts/footer.php';
        } else {
            // POST - Update user
            $firstName = trim($_POST['first_name'] ?? '');
            $lastName = trim($_POST['last_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role = $_POST['role'] ?? 'staff';

            if (empty($firstName) || empty($lastName) || empty($email)) {
                $_SESSION['error'] = 'All fields are required.';
                header("Location: /users/$userId/edit");
                exit;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error'] = 'Invalid email format.';
                header("Location: /users/$userId/edit");
                exit;
            }

            try {
                $this->userModel->updateUser($userId, $firstName, $lastName, $email, $role);
                $this->audit->log('user_updated', 'users', $userId, [
                    'name' => "$firstName $lastName",
                    'email' => $email,
                    'role' => $role
                ], $_SESSION['user_id']);
                
                $_SESSION['success'] = 'User updated successfully.';
                header("Location: /users/$userId");
                exit;
            } catch (Exception $e) {
                $_SESSION['error'] = 'Failed to update user: ' . $e->getMessage();
                header("Location: /users/$userId/edit");
                exit;
            }
        }
    }

    public function toggleStatus($userId)
    {
        $this->authController->requireAdmin();
        
        // Prevent admin from deactivating themselves
        if ($userId == $_SESSION['user_id']) {
            $_SESSION['error'] = 'You cannot deactivate your own account.';
            header('Location: /users');
            exit;
        }
        
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: /users');
            exit;
        }
        
        try {
            if ($user['is_active']) {
                $this->userModel->deactivateUser($userId);
                $action = 'deactivated';
            } else {
                $this->userModel->activateUser($userId);
                $action = 'activated';
            }
            
            $this->audit->log("user_$action", 'users', $userId, [
                'name' => $user['display_name']
            ], $_SESSION['user_id']);
            
            $_SESSION['success'] = "User $action successfully.";
            header('Location: /users');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = 'Failed to update user status: ' . $e->getMessage();
            header('Location: /users');
            exit;
        }
    }

    public function changePassword($userId = null)
    {
        $this->authController->requireAuth();
        
        // If no userId provided, use current user
        if ($userId === null) {
            $userId = $_SESSION['user_id'];
        } else {
            // Only admin can change other users' passwords
            if ($userId != $_SESSION['user_id']) {
                $this->authController->requireAdmin();
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $user = $this->userModel->findById($userId);
            
            if (!$user) {
                $_SESSION['error'] = 'User not found.';
                header('Location: /users');
                exit;
            }
            
            $pageTitle = 'Change Password';
            
            require __DIR__ . '/../Views/layouts/header.php';
            require __DIR__ . '/../Views/users/change_password.php';
            require __DIR__ . '/../Views/layouts/footer.php';
        } else {
            // POST - Update password
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            $user = $this->userModel->findById($userId);
            
            // If changing own password, verify current password
            if ($userId == $_SESSION['user_id']) {
                if (!$this->userModel->verifyPassword($currentPassword, $user['password_hash'])) {
                    $_SESSION['error'] = 'Current password is incorrect.';
                    header("Location: /users/$userId/change-password");
                    exit;
                }
            }

            if (empty($newPassword) || strlen($newPassword) < 6) {
                $_SESSION['error'] = 'New password must be at least 6 characters long.';
                header("Location: /users/$userId/change-password");
                exit;
            }

            if ($newPassword !== $confirmPassword) {
                $_SESSION['error'] = 'Passwords do not match.';
                header("Location: /users/$userId/change-password");
                exit;
            }

            try {
                $this->userModel->updatePassword($userId, $newPassword);
                $this->audit->log('password_changed', 'users', $userId, [
                    'changed_by' => $_SESSION['display_name']
                ], $_SESSION['user_id']);
                
                $_SESSION['success'] = 'Password changed successfully.';
                
                if ($userId == $_SESSION['user_id']) {
                    header('Location: /');
                } else {
                    header("Location: /users/$userId");
                }
                exit;
            } catch (Exception $e) {
                $_SESSION['error'] = 'Failed to change password: ' . $e->getMessage();
                header("Location: /users/$userId/change-password");
                exit;
            }
        }
    }

    public function pendingApplications()
    {
        $this->authController->requireAdmin();
        
        $pendingUsers = $this->userModel->getPendingApplications();
        $pageTitle = 'Pending Applications';
        
        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/users/pending_applications.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    public function approveApplication($userId)
    {
        $this->authController->requireAdmin();
        
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: /users/pending');
            exit;
        }
        
        if ($user['approval_status'] !== 'pending') {
            $_SESSION['error'] = 'This application has already been processed.';
            header('Location: /users/pending');
            exit;
        }
        
        try {
            $this->userModel->approveUser($userId, $_SESSION['user_id']);
            
            // Send approval email
            $this->sendApprovalEmail($user, true);
            
            $_SESSION['success'] = "Account approved for {$user['first_name']} {$user['last_name']}. Approval email sent.";
            header('Location: /users/pending');
            exit;
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Failed to approve application: ' . $e->getMessage();
            header('Location: /users/pending');
            exit;
        }
    }

    public function denyApplication($userId)
    {
        $this->authController->requireAdmin();
        
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: /users/pending');
            exit;
        }
        
        if ($user['approval_status'] !== 'pending') {
            $_SESSION['error'] = 'This application has already been processed.';
            header('Location: /users/pending');
            exit;
        }
        
        $reason = trim($_POST['denial_reason'] ?? 'No reason provided');
        
        try {
            $this->userModel->denyUser($userId, $_SESSION['user_id'], $reason);
            
            // Send denial email
            $this->sendApprovalEmail($user, false, $reason);
            
            $_SESSION['success'] = "Account denied for {$user['first_name']} {$user['last_name']}. Notification email sent.";
            header('Location: /users/pending');
            exit;
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Failed to deny application: ' . $e->getMessage();
            header('Location: /users/pending');
            exit;
        }
    }

    private function sendApprovalEmail($user, $approved, $reason = null)
    {
        // Get SMTP settings
        $db = \App\Core\Database::getInstance();
        $sql = "SELECT `key`, `value` FROM settings WHERE `key` IN ('smtp_host', 'smtp_port', 'smtp_username', 'smtp_password_enc')";
        $results = $db->fetchAll($sql);
        
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['key']] = $row['value'];
        }
        
        $smtp = [
            'host' => $settings['smtp_host'] ?? null,
            'port' => $settings['smtp_port'] ?? '587',
            'username' => $settings['smtp_username'] ?? null,
            'password' => !empty($settings['smtp_password_enc']) ? 
                \App\Core\Encryption::decrypt($settings['smtp_password_enc']) : null
        ];

        if (empty($smtp['host']) || empty($smtp['username'])) {
            // SMTP not configured, log but don't fail
            error_log('SMTP not configured. Email not sent for user approval/denial.');
            return false;
        }

        $subject = $approved ? 
            'Your BRACES Account Has Been Approved' : 
            'Your BRACES Account Application';

        if ($approved) {
            $message = "
                <h2>Account Approved!</h2>
                <p>Dear {$user['first_name']} {$user['last_name']},</p>
                <p>Great news! Your account application for BRACES (Barangay Records, Actions, & Civil E-Services System) has been approved.</p>
                <p><strong>You can now login using:</strong></p>
                <ul>
                    <li>First Name: {$user['first_name']}</li>
                    <li>Last Name: {$user['last_name']}</li>
                    <li>Passcode: The one you set during registration</li>
                </ul>
                <p>Login here: <a href='" . $_SERVER['HTTP_HOST'] . "/login'>" . $_SERVER['HTTP_HOST'] . "/login</a></p>
                <p>Thank you for using our system!</p>
            ";
        } else {
            $message = "
                <h2>Account Application Update</h2>
                <p>Dear {$user['first_name']} {$user['last_name']},</p>
                <p>Thank you for your interest in BRACES (Barangay Records, Actions, & Civil E-Services System).</p>
                <p>Unfortunately, your account application has not been approved at this time.</p>
                <p><strong>Reason:</strong> {$reason}</p>
                <p>If you have questions or would like to reapply, please contact the system administrator.</p>
            ";
        }

        try {
            $emailService = new \App\Services\EmailService();
            $emailService->send($user['email'], $subject, $message);
            return true;
        } catch (\Exception $e) {
            error_log('Failed to send approval/denial email: ' . $e->getMessage());
            return false;
        }
    }
}
