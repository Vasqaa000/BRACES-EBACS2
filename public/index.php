<?php

// Ensure errors are visible when using built-in server (router sets these too; this is fallback)
if (php_sapi_name() === 'cli-server') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

// Start session
session_start();

// Load custom bootstrap (replaces Composer)
try {
    require __DIR__ . '/../bootstrap/bootstrap.php';
} catch (Throwable $e) {
    $logDir = __DIR__ . '/../storage/logs';
    if (is_dir($logDir) && is_writable($logDir)) {
        @file_put_contents($logDir . '/web.log', date('Y-m-d H:i:s') . ' BOOTSTRAP ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() . "\n", FILE_APPEND | LOCK_EX);
    }
    throw $e;
}

// Import controllers
use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\PersonController;
use App\Controllers\DocumentController;
use App\Controllers\TemplateController;
use App\Controllers\AppointmentController;
use App\Controllers\SettingsController;
use App\Core\Database;

// Simple router
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Initialize auth controller
$authController = new AuthController();

// Public routes (no authentication required)
if ($uri === '/login' && $method === 'GET') {
    $authController->showLogin();
    exit;
}

if ($uri === '/login' && $method === 'POST') {
    $authController->login();
    exit;
}

if ($uri === '/logout') {
    $authController->logout();
    exit;
}

// Public signup routes
if ($uri === '/signup' && $method === 'GET') {
    $authController->showPublicSignup();
    exit;
}

if ($uri === '/signup' && $method === 'POST') {
    $authController->publicSignup();
    exit;
}

if ($uri === '/signup-submitted' && $method === 'GET') {
    $authController->showSignupSubmitted();
    exit;
}

// Password reset routes (public)
if ($uri === '/forgot-password' && $method === 'GET') {
    $authController->showForgotPassword();
    exit;
}

if ($uri === '/forgot-password' && $method === 'POST') {
    $authController->sendResetOTP();
    exit;
}

if ($uri === '/verify-otp' && $method === 'GET') {
    $authController->showVerifyOTP();
    exit;
}

if ($uri === '/verify-otp' && $method === 'POST') {
    $authController->verifyOTP();
    exit;
}

if ($uri === '/resend-otp' && $method === 'POST') {
    $authController->resendOTP();
    exit;
}

if ($uri === '/reset-password' && $method === 'GET') {
    $authController->showResetPassword();
    exit;
}

if ($uri === '/reset-password' && $method === 'POST') {
    $authController->resetPassword();
    exit;
}

// First-time setup routes (semi-public - requires session flag)
if ($uri === '/first-time-setup' && $method === 'GET') {
    $authController->showFirstTimeSetup();
    exit;
}

if ($uri === '/first-time-setup' && $method === 'POST') {
    $authController->firstTimeSetup();
    exit;
}

// Landing page (public) - show only when not logged in
if ($uri === '/' && $method === 'GET' && !isset($_SESSION['user_id'])) {
    require __DIR__ . '/../app/Views/landing.php';
    exit;
}

// All other routes require authentication
$authController->requireAuth();

// Dashboard (authenticated users)
if ($uri === '/' || $uri === '/dashboard') {
    $db = Database::getInstance();
    
    // Get TODAY's statistics only
    $today = date('Y-m-d');
    $stats = [
        'documents_today' => $db->fetchOne("SELECT COUNT(*) as count FROM documents WHERE DATE(issued_at) = ?", [$today])['count'] ?? 0,
        'appointments_today' => $db->fetchOne("SELECT COUNT(*) as count FROM appointments WHERE DATE(start_datetime) = ?", [$today])['count'] ?? 0,
    ];
    
    // Get recent documents
    $recent_documents = $db->fetchAll("
        SELECT d.*, p.first_name, p.last_name, t.name as template_name 
        FROM documents d 
        LEFT JOIN persons p ON d.person_id = p.person_id 
        LEFT JOIN document_templates t ON d.template_id = t.template_id 
        WHERE d.status = 'issued'
        ORDER BY d.issued_at DESC 
        LIMIT 5
    ");
    
    // Get upcoming appointments for calendar
    $upcoming_appointments = $db->fetchAll("
        SELECT a.*
        FROM appointments a
        WHERE a.start_datetime >= NOW()
        ORDER BY a.start_datetime ASC
        LIMIT 50
    ");
    
    require __DIR__ . '/../app/Views/dashboard.php';
    exit;
}

// Dashboard API for live appointments refresh
if ($uri === '/dashboard/api/appointments' && $method === 'GET') {
    $db = Database::getInstance();
    
    $upcoming_appointments = $db->fetchAll("
        SELECT a.*
        FROM appointments a
        WHERE a.start_datetime >= NOW()
        ORDER BY a.start_datetime ASC
        LIMIT 50
    ");
    
    ob_start();
    if (!empty($upcoming_appointments)):
        $currentMonth = '';
        foreach ($upcoming_appointments as $apt): 
            $aptDate = date('F Y', strtotime($apt['start_datetime']));
            if ($aptDate !== $currentMonth):
                $currentMonth = $aptDate;
    ?>
        <h6 class="text-primary mt-3 mb-2"><?= $aptDate ?></h6>
    <?php endif; ?>
        <div class="border-start border-3 border-primary ps-3 pb-3 mb-2">
            <div class="d-flex justify-content-between">
                <strong><?= date('M d, D', strtotime($apt['start_datetime'])) ?></strong>
                <span class="badge bg-info"><?= date('g:i A', strtotime($apt['start_datetime'])) ?></span>
            </div>
            <div><?= htmlspecialchars($apt['title']) ?></div>
            <?php if (!empty($apt['location'])): ?>
                <small class="text-muted">
                    <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($apt['location']) ?>
                </small>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <?php else: ?>
        <p class="text-muted text-center py-4">
            <i class="bi bi-calendar-x" style="font-size: 2rem;"></i><br>
            No upcoming appointments
        </p>
    <?php endif; ?>
    <div class="text-center mt-3">
        <a href="/appointments" class="btn btn-sm btn-outline-primary">View All Appointments</a>
    </div>
    <?php
    $html = ob_get_clean();
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'html' => $html]);
    exit;
}

// Person routes
if (preg_match('#^/persons$#', $uri) && $method === 'GET') {
    $controller = new PersonController();
    $controller->index();
    exit;
}

if (preg_match('#^/persons/create$#', $uri)) {
    $controller = new PersonController();
    $controller->create();
    exit;
}

if (preg_match('#^/persons/(\d+)$#', $uri, $matches) && $method === 'GET') {
    $controller = new PersonController();
    $controller->view($matches[1]);
    exit;
}

if (preg_match('#^/persons/(\d+)/edit$#', $uri, $matches)) {
    $controller = new PersonController();
    $controller->edit($matches[1]);
    exit;
}

if (preg_match('#^/persons/(\d+)/delete$#', $uri, $matches) && $method === 'POST') {
    $controller = new PersonController();
    $controller->delete($matches[1]);
    exit;
}

if (preg_match('#^/persons/(\d+)/restore$#', $uri, $matches) && $method === 'POST') {
    $controller = new PersonController();
    $controller->restore($matches[1]);
    exit;
}

if (preg_match('#^/persons/check-duplicate$#', $uri) && $method === 'GET') {
    $controller = new PersonController();
    $controller->checkDuplicate();
    exit;
}

if (preg_match('#^/persons/api/search$#', $uri) && $method === 'GET') {
    $controller = new PersonController();
    $controller->apiSearch();
    exit;
}

// Template routes
if (preg_match('#^/templates$#', $uri) && $method === 'GET') {
    $controller = new TemplateController();
    $controller->index();
    exit;
}

if (preg_match('#^/templates/create$#', $uri)) {
    $controller = new TemplateController();
    $controller->create();
    exit;
}

if (preg_match('#^/templates/(\d+)$#', $uri, $matches) && $method === 'GET') {
    $controller = new TemplateController();
    $controller->view($matches[1]);
    exit;
}

if (preg_match('#^/templates/(\d+)/edit$#', $uri, $matches)) {
    $controller = new TemplateController();
    $controller->edit($matches[1]);
    exit;
}

if (preg_match('#^/templates/(\d+)/delete$#', $uri, $matches) && $method === 'POST') {
    $controller = new TemplateController();
    $controller->delete($matches[1]);
    exit;
}

if (preg_match('#^/templates/(\d+)/toggle-status$#', $uri, $matches) && $method === 'POST') {
    $controller = new TemplateController();
    $controller->toggleStatus($matches[1]);
    exit;
}

// User routes (admin only)
if (preg_match('#^/users$#', $uri) && $method === 'GET') {
    $controller = new UserController();
    $controller->index();
    exit;
}

if (preg_match('#^/users/create$#', $uri) && $method === 'GET') {
    $authController->showSignup();
    exit;
}

if (preg_match('#^/users/create$#', $uri) && $method === 'POST') {
    $authController->signup();
    exit;
}

if (preg_match('#^/users/(\d+)$#', $uri, $matches) && $method === 'GET') {
    $controller = new UserController();
    $controller->view($matches[1]);
    exit;
}

if (preg_match('#^/users/(\d+)/edit$#', $uri, $matches) && $method === 'GET') {
    $controller = new UserController();
    $controller->edit($matches[1]);
    exit;
}

if (preg_match('#^/users/(\d+)/edit$#', $uri, $matches) && $method === 'POST') {
    $controller = new UserController();
    $controller->edit($matches[1]);
    exit;
}

if (preg_match('#^/users/(\d+)/toggle-status$#', $uri, $matches) && $method === 'POST') {
    $controller = new UserController();
    $controller->toggleStatus($matches[1]);
    exit;
}

if (preg_match('#^/users/(\d+)/change-password$#', $uri, $matches) && $method === 'GET') {
    $controller = new UserController();
    $controller->changePassword($matches[1]);
    exit;
}

if (preg_match('#^/users/(\d+)/change-password$#', $uri, $matches) && $method === 'POST') {
    $controller = new UserController();
    $controller->changePassword($matches[1]);
    exit;
}

// Pending applications routes (admin only)
if (preg_match('#^/users/pending$#', $uri) && $method === 'GET') {
    $controller = new UserController();
    $controller->pendingApplications();
    exit;
}

if (preg_match('#^/users/(\d+)/approve$#', $uri, $matches) && $method === 'POST') {
    $controller = new UserController();
    $controller->approveApplication($matches[1]);
    exit;
}

if (preg_match('#^/users/(\d+)/deny$#', $uri, $matches) && $method === 'POST') {
    $controller = new UserController();
    $controller->denyApplication($matches[1]);
    exit;
}

// Document routes
if (preg_match('#^/documents$#', $uri) && $method === 'GET') {
    $controller = new DocumentController();
    $controller->index();
    exit;
}

if (preg_match('#^/documents/new$#', $uri) && $method === 'GET') {
    $controller = new DocumentController();
    $controller->newDocument();
    exit;
}

if (preg_match('#^/documents/preview$#', $uri) && $method === 'POST') {
    $controller = new DocumentController();
    $controller->preview();
    exit;
}

if (preg_match('#^/documents/generate$#', $uri) && $method === 'POST') {
    $controller = new DocumentController();
    $controller->generate();
    exit;
}

if (preg_match('#^/documents/(\d+)$#', $uri, $matches) && $method === 'GET') {
    $controller = new DocumentController();
    $controller->view($matches[1]);
    exit;
}

if (preg_match('#^/documents/(\d+)/pdf$#', $uri, $matches) && $method === 'GET') {
    $controller = new DocumentController();
    $controller->viewPdf($matches[1]);
    exit;
}

if (preg_match('#^/documents/(\d+)/download$#', $uri, $matches) && $method === 'GET') {
    $controller = new DocumentController();
    $controller->download($matches[1]);
    exit;
}

if (preg_match('#^/documents/(\d+)/void$#', $uri, $matches) && $method === 'POST') {
    $controller = new DocumentController();
    $controller->voidDocument($matches[1]);
    exit;
}

// Appointment routes
if (preg_match('#^/appointments$#', $uri) && $method === 'GET') {
    $controller = new AppointmentController();
    $controller->index();
    exit;
}

if (preg_match('#^/appointments/calendar$#', $uri) && $method === 'GET') {
    $controller = new AppointmentController();
    $controller->calendar();
    exit;
}

if (preg_match('#^/appointments/api/list$#', $uri) && $method === 'GET') {
    $controller = new AppointmentController();
    $controller->apiList();
    exit;
}

if (preg_match('#^/appointments/create$#', $uri)) {
    $controller = new AppointmentController();
    $controller->create();
    exit;
}

if (preg_match('#^/appointments/(\d+)$#', $uri, $matches) && $method === 'GET') {
    $controller = new AppointmentController();
    $controller->view($matches[1]);
    exit;
}

if (preg_match('#^/appointments/(\d+)/edit$#', $uri, $matches)) {
    $controller = new AppointmentController();
    $controller->edit($matches[1]);
    exit;
}

if (preg_match('#^/appointments/(\d+)/delete$#', $uri, $matches) && $method === 'POST') {
    $controller = new AppointmentController();
    $controller->delete($matches[1]);
    exit;
}

if (preg_match('#^/appointments/(\d+)/sync-calendar$#', $uri, $matches) && $method === 'POST') {
    $controller = new AppointmentController();
    $controller->syncCalendar($matches[1]);
    exit;
}

// ========== ENHANCED SETTINGS ROUTES ==========
if (preg_match('#^/settings$#', $uri) && $method === 'GET') {
    $controller = new \App\Controllers\EnhancedSettingsController();
    $controller->index();
    exit;
}

if (preg_match('#^/settings/update$#', $uri) && $method === 'POST') {
    $controller = new \App\Controllers\EnhancedSettingsController();
    $controller->update();
    exit;
}

if (preg_match('#^/settings/test-smtp$#', $uri) && $method === 'POST') {
    $controller = new \App\Controllers\EnhancedSettingsController();
    $controller->testSMTP();
    exit;
}

if (preg_match('#^/settings/test-google-calendar$#', $uri) && $method === 'POST') {
    $controller = new \App\Controllers\EnhancedSettingsController();
    $controller->testGoogleCalendar();
    exit;
}

if (preg_match('#^/settings/google-oauth-start$#', $uri) && $method === 'POST') {
    $controller = new \App\Controllers\EnhancedSettingsController();
    $controller->startGoogleOAuth();
    exit;
}

if (preg_match('#^/settings/google-oauth-callback$#', $uri) && $method === 'GET') {
    $controller = new \App\Controllers\EnhancedSettingsController();
    $controller->googleOAuthCallback();
    exit;
}

if (preg_match('#^/settings/database-maintenance$#', $uri) && $method === 'POST') {
    $controller = new \App\Controllers\EnhancedSettingsController();
    $controller->databaseMaintenance();
    exit;
}

if (preg_match('#^/settings/audit-logs$#', $uri) && $method === 'GET') {
    $controller = new \App\Controllers\EnhancedSettingsController();
    $controller->viewAuditLogs();
    exit;
}

// Backup routes (keep using old controller for compatibility)
if (preg_match('#^/settings/backup$#', $uri) && $method === 'GET') {
    $controller = new SettingsController();
    $controller->backup();
    exit;
}

if (preg_match('#^/settings/backup/download$#', $uri) && $method === 'GET') {
    $controller = new SettingsController();
    $controller->downloadBackup();
    exit;
}

if (preg_match('#^/settings/backup/restore$#', $uri) && $method === 'POST') {
    $controller = new SettingsController();
    $controller->restore();
    exit;
}

if (preg_match('#^/settings/test-email$#', $uri) && $method === 'POST') {
    $controller = new SettingsController();
    $controller->testEmail();
    exit;
}

// 404 - Not Found
http_response_code(404);
echo '<!DOCTYPE html>
<html>
<head>
    <title>404 - Not Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-danger">
            <h1>404 - Page Not Found</h1>
            <p>The page you are looking for does not exist.</p>
            <a href="/" class="btn btn-primary">Go to Dashboard</a>
        </div>
    </div>
</body>
</html>';

