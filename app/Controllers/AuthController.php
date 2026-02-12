<?php

namespace App\Controllers;

use App\Models\User;
use App\Core\AuditLogger;

class AuthController
{
    private $userModel;
    private $audit;

    public function __construct()
    {
        $this->userModel = new User();
        $this->audit = new AuditLogger();
    }

    public function showLogin()
    {
        if ($this->isLoggedIn()) {
            header('Location: /');
            exit;
        }
        require __DIR__ . '/../Views/login.php';
    }

    public function login()
    {
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $passcode = $_POST['passcode'] ?? '';

        if (empty($firstName) || empty($lastName)) {
            $_SESSION['error'] = 'First name and last name are required.';
            header('Location: /login');
            exit;
        }

        $user = $this->userModel->findByName($firstName, $lastName);

        // Check if user exists and is active
        if (!$user) {
            $this->audit->log('login_failed', 'users', null, ['name' => "$firstName $lastName"], null);
            $_SESSION['error'] = 'Invalid credentials or user not found.';
            header('Location: /login');
            exit;
        }

        // Check if user account is pending approval
        if (isset($user['approval_status']) && $user['approval_status'] === 'pending') {
            $_SESSION['error'] = 'Your account is pending admin approval. You will receive an email once your account is approved.';
            header('Location: /login');
            exit;
        }

        // Check if user account was denied
        if (isset($user['approval_status']) && $user['approval_status'] === 'denied') {
            $_SESSION['error'] = 'Your account application was not approved. Please contact the administrator for more information.';
            header('Location: /login');
            exit;
        }

        // Check if user is active
        if (isset($user['is_active']) && !$user['is_active']) {
            $_SESSION['error'] = 'Your account has been deactivated. Please contact the administrator.';
            header('Location: /login');
            exit;
        }

        // Check if password needs to be set (first-time login)
        if (empty($user['password_hash'])) {
            // Password not set yet - redirect to first-time setup
            $_SESSION['needs_password_setup'] = true;
            $_SESSION['setup_user_id'] = $user['id'];
            $_SESSION['setup_name'] = $user['display_name'];
            header('Location: /first-time-setup');
            exit;
        }

        // Validate passcode (normal login)
        if (empty($passcode)) {
            $_SESSION['error'] = 'Passcode is required.';
            header('Location: /login');
            exit;
        }

        if (!$this->userModel->verifyPassword($passcode, $user['password_hash'])) {
            $this->audit->log('login_failed', 'users', null, ['name' => "$firstName $lastName"], null);
            $_SESSION['error'] = 'Invalid credentials.';
            header('Location: /login');
            exit;
        }

        // Login successful
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['display_name'] = $user['display_name'];

        $this->userModel->updateLastLogin($user['id']);
        $this->audit->log('login_success', 'users', $user['id'], ['name' => $user['display_name']]);

        header('Location: /');
        exit;
    }

    public function logout()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $this->audit->log('logout', 'users', $userId);

        session_destroy();
        header('Location: /login?logged_out=1');
        exit;
    }

    public function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    public function requireAuth()
    {
        if (!$this->isLoggedIn()) {
            header('Location: /login');
            exit;
        }
    }

    public function requireAdmin()
    {
        $this->requireAuth();
        if (!$this->isAdmin()) {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            header('Location: /');
            exit;
        }
    }

    public function isAdmin()
    {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    public function showSignup()
    {
        $auth = new AuthController();
        $auth->requireAdmin(); // Only admins can create new users
        require __DIR__ . '/../Views/users/create.php';
    }

    public function signup()
    {
        $this->requireAdmin(); // Only admins can create new users

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $passcode = $_POST['passcode'] ?? '';
        $confirmPasscode = $_POST['confirm_passcode'] ?? '';
        $role = $_POST['role'] ?? 'staff';

        // Validation
        if (empty($firstName) || empty($lastName) || empty($email)) {
            $_SESSION['error'] = 'First name, last name, and email are required.';
            header('Location: /users/create');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Invalid email format.';
            header('Location: /users/create');
            exit;
        }

        if (empty($passcode) || strlen($passcode) < 6) {
            $_SESSION['error'] = 'Passcode must be at least 6 characters long.';
            header('Location: /users/create');
            exit;
        }

        if ($passcode !== $confirmPasscode) {
            $_SESSION['error'] = 'Passcodes do not match.';
            header('Location: /users/create');
            exit;
        }

        // Check if email already exists
        $existingUser = $this->userModel->findByEmail($email);
        if ($existingUser) {
            $_SESSION['error'] = 'Email already registered.';
            header('Location: /users/create');
            exit;
        }

        // Check if name combination already exists
        $existingUser = $this->userModel->findByName($firstName, $lastName);
        if ($existingUser) {
            $_SESSION['error'] = 'A user with this name already exists.';
            header('Location: /users/create');
            exit;
        }

        try {
            $userId = $this->userModel->create($firstName, $lastName, $email, $passcode, $role);
            $this->audit->log('user_created', 'users', $userId, ['name' => "$firstName $lastName", 'role' => $role], $_SESSION['user_id']);
            
            $_SESSION['success'] = 'User created successfully.';
            header('Location: /users');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = 'Failed to create user: ' . $e->getMessage();
            header('Location: /users/create');
            exit;
        }
    }

    public function showFirstTimeSetup()
    {
        if (!isset($_SESSION['needs_password_setup'])) {
            header('Location: /login');
            exit;
        }
        require __DIR__ . '/../Views/first_time_setup.php';
    }

    public function firstTimeSetup()
    {
        if (!isset($_SESSION['needs_password_setup']) || !isset($_SESSION['setup_user_id'])) {
            header('Location: /login');
            exit;
        }

        $passcode = $_POST['passcode'] ?? '';
        $confirmPasscode = $_POST['confirm_passcode'] ?? '';

        if (empty($passcode) || strlen($passcode) < 6) {
            $_SESSION['error'] = 'Passcode must be at least 6 characters long.';
            header('Location: /first-time-setup');
            exit;
        }

        if ($passcode !== $confirmPasscode) {
            $_SESSION['error'] = 'Passcodes do not match.';
            header('Location: /first-time-setup');
            exit;
        }

        $userId = $_SESSION['setup_user_id'];
        $this->userModel->updatePassword($userId, $passcode);
        $this->audit->log('password_set', 'users', $userId);

        // Log the user in
        $user = $this->userModel->findById($userId);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['display_name'] = $user['display_name'];
        
        unset($_SESSION['needs_password_setup']);
        unset($_SESSION['setup_user_id']);
        unset($_SESSION['setup_name']);

        $this->userModel->updateLastLogin($userId);

        $_SESSION['success'] = 'Passcode set successfully. Welcome!';
        header('Location: /');
        exit;
    }

    public function showForgotPassword()
    {
        require __DIR__ . '/../Views/forgot_password.php';
    }

    public function sendResetOTP()
    {
        $email = trim($_POST['email'] ?? '');

        if (empty($email)) {
            $_SESSION['error'] = 'Email is required.';
            header('Location: /forgot-password');
            exit;
        }

        $user = $this->userModel->findByEmail($email);
        
        if (!$user) {
            // Don't reveal if email exists or not for security
            $_SESSION['success'] = 'If the email exists, an OTP has been sent.';
            header('Location: /forgot-password');
            exit;
        }

        // Generate OTP
        $otp = $this->userModel->generateOTP($user['id']);

        // Send OTP via email (using EmailService)
        $emailService = new \App\Services\EmailService();
        
        if (!$emailService->isEnabled()) {
            $_SESSION['error'] = 'Email service is not configured. Please contact the administrator.';
            header('Location: /forgot-password');
            exit;
        }
        
        $userName = $user['first_name'] . ' ' . $user['last_name'];
        $sent = $emailService->sendOTP($email, $otp, $userName);
        
        if ($sent) {
            $_SESSION['reset_user_id'] = $user['id'];
            $_SESSION['reset_user_name'] = $userName;
            $_SESSION['reset_user_email'] = $email;
            $_SESSION['toast_success'] = 'OTP sent to your email. Please check your inbox.';
            header('Location: /verify-otp');
            exit;
        } else {
            $_SESSION['error'] = 'Failed to send OTP. Please try again or contact the administrator.';
            header('Location: /forgot-password');
            exit;
        }
    }

    public function resendOTP()
    {
        if (!isset($_SESSION['reset_user_id'])) {
            header('Location: /forgot-password');
            exit;
        }

        $userId = $_SESSION['reset_user_id'];
        $user = $this->userModel->findById($userId);

        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: /forgot-password');
            exit;
        }

        // Generate new OTP
        $otp = $this->userModel->generateOTP($userId);

        // Send OTP via email
        $emailService = new \App\Services\EmailService();
        
        if (!$emailService->isEnabled()) {
            $_SESSION['toast_error'] = 'Email service is not configured.';
            header('Location: /verify-otp');
            exit;
        }
        
        $userName = $user['first_name'] . ' ' . $user['last_name'];
        $sent = $emailService->sendOTP($user['email'], $otp, $userName);
        
        if ($sent) {
            $_SESSION['toast_success'] = 'New OTP sent to your email!';
        } else {
            $_SESSION['toast_error'] = 'Failed to resend OTP. Please try again.';
        }
        
        header('Location: /verify-otp');
        exit;
    }

    public function showVerifyOTP()
    {
        if (!isset($_SESSION['reset_user_id'])) {
            header('Location: /forgot-password');
            exit;
        }
        require __DIR__ . '/../Views/verify_otp.php';
    }

    public function verifyOTP()
    {
        if (!isset($_SESSION['reset_user_id'])) {
            header('Location: /forgot-password');
            exit;
        }

        $otp = trim($_POST['otp'] ?? '');

        if (empty($otp)) {
            $_SESSION['error'] = 'OTP is required.';
            header('Location: /verify-otp');
            exit;
        }

        $userId = $_SESSION['reset_user_id'];
        
        // Debug log
        error_log("OTP Verification - User ID: $userId, OTP entered: '$otp'");
        
        if ($this->userModel->verifyOTP($userId, $otp)) {
            $_SESSION['otp_verified'] = true;
            unset($_SESSION['success']); // Clear any previous success messages
            $_SESSION['success'] = 'OTP verified successfully!';
            header('Location: /reset-password');
            exit;
        } else {
            $_SESSION['error'] = 'Invalid or expired OTP. Please check the code and try again.';
            header('Location: /verify-otp');
            exit;
        }
    }

    public function showResetPassword()
    {
        if (!isset($_SESSION['reset_user_id']) || !isset($_SESSION['otp_verified'])) {
            header('Location: /forgot-password');
            exit;
        }
        require __DIR__ . '/../Views/reset_password.php';
    }

    public function resetPassword()
    {
        if (!isset($_SESSION['reset_user_id']) || !isset($_SESSION['otp_verified'])) {
            header('Location: /forgot-password');
            exit;
        }

        $passcode = $_POST['passcode'] ?? '';
        $confirmPasscode = $_POST['confirm_passcode'] ?? '';

        if (empty($passcode) || strlen($passcode) < 6) {
            $_SESSION['error'] = 'Passcode must be at least 6 characters long.';
            header('Location: /reset-password');
            exit;
        }

        if ($passcode !== $confirmPasscode) {
            $_SESSION['error'] = 'Passcodes do not match.';
            header('Location: /reset-password');
            exit;
        }

        $userId = $_SESSION['reset_user_id'];
        $this->userModel->updatePassword($userId, $passcode);
        $this->audit->log('password_reset', 'users', $userId);

        unset($_SESSION['reset_user_id']);
        unset($_SESSION['otp_verified']);

        $_SESSION['success'] = 'Password reset successfully. Please login with your new passcode.';
        header('Location: /login');
        exit;
    }

    public function showPublicSignup()
    {
        // Check if user is already logged in
        if (isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }
        
        require __DIR__ . '/../Views/public_signup.php';
    }

    public function publicSignup()
    {
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $passcode = $_POST['passcode'] ?? '';
        $confirmPasscode = $_POST['confirm_passcode'] ?? '';

        // Validation
        if (empty($firstName) || empty($lastName) || empty($email)) {
            $_SESSION['error'] = 'First name, last name, and email are required.';
            header('Location: /signup');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Invalid email format.';
            header('Location: /signup');
            exit;
        }

        if (empty($passcode) || strlen($passcode) < 6) {
            $_SESSION['error'] = 'Passcode must be at least 6 characters long.';
            header('Location: /signup');
            exit;
        }

        if ($passcode !== $confirmPasscode) {
            $_SESSION['error'] = 'Passcodes do not match.';
            header('Location: /signup');
            exit;
        }

        // Check if email already exists
        if ($this->userModel->emailExists($email)) {
            $_SESSION['error'] = 'This email address is already registered. Please use a different email or try logging in.';
            header('Location: /signup');
            exit;
        }

        // Check if name combination already exists
        if ($this->userModel->nameExists($firstName, $lastName)) {
            $_SESSION['error'] = 'An account with this name already exists. Please use a different name or contact the administrator.';
            header('Location: /signup');
            exit;
        }

        // Create pending user
        try {
            $userId = $this->userModel->createPendingUser([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => $passcode
            ]);

            $this->audit->log('user_signup_submitted', 'users', $userId, [
                'name' => "$firstName $lastName",
                'email' => $email
            ]);

            $_SESSION['signup_success'] = true;
            $_SESSION['signup_email'] = $email;
            header('Location: /signup-submitted');
            exit;
        } catch (\Exception $e) {
            // Check for specific database errors
            $errorMessage = $e->getMessage();
            
            if (strpos($errorMessage, 'Duplicate entry') !== false) {
                if (strpos($errorMessage, 'email') !== false) {
                    $_SESSION['error'] = 'This email address is already registered. Please use a different email or try logging in.';
                } elseif (strpos($errorMessage, 'username') !== false) {
                    $_SESSION['error'] = 'An account with this name already exists. Please use a different name combination.';
                } else {
                    $_SESSION['error'] = 'This account information is already registered. Please try different details.';
                }
            } else {
                $_SESSION['error'] = 'An error occurred during signup. Please try again later. If the problem persists, contact the administrator.';
                error_log('Signup error: ' . $errorMessage);
            }
            
            header('Location: /signup');
            exit;
        }
    }

    public function showSignupSubmitted()
    {
        if (!isset($_SESSION['signup_success'])) {
            header('Location: /signup');
            exit;
        }

        $email = $_SESSION['signup_email'] ?? '';
        unset($_SESSION['signup_success']);
        unset($_SESSION['signup_email']);

        require __DIR__ . '/../Views/signup_submitted.php';
    }
}

