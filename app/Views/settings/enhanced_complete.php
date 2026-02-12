<?php $pageTitle = 'Settings'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .settings-page {
        display: block;
        max-width: 1200px;
        margin: 0 auto;
    }

    .settings-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .settings-page-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .settings-page-status .badge {
        border-radius: 999px;
    }

    .settings-page-status .btn {
        border-radius: 999px;
        font-weight: 600;
    }

    .settings-page .nav-tabs {
        border-bottom: none;
        margin-bottom: 16px;
        gap: 6px;
    }

    .settings-page .nav-tabs .nav-link {
        border: none;
        border-radius: 999px;
        padding: 8px 16px;
        color: #64748b;
        background-color: rgba(255, 255, 255, 0.9);
        display: inline-flex;
        align-items: center;
        font-weight: 500;
    }

    .settings-page .nav-tabs .nav-link.active {
        background-color: #2563eb;
        color: #ffffff;
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.35);
    }

    .settings-page .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .settings-page .card-header {
        background-color: transparent;
        border-bottom: 1px solid rgba(148, 163, 184, 0.4);
    }

    .settings-page .card-header h5,
    .settings-page .card-header h6 {
        margin-bottom: 0;
        font-size: 1rem;
        font-weight: 600;
    }

    .settings-page .btn-primary,
    .settings-page .btn-success,
    .settings-page .btn-danger,
    .settings-page .btn-secondary {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 20px;
    }

    .settings-page table thead {
        background-color: rgba(248, 250, 252, 0.95);
        border-bottom: 1px solid rgba(148, 163, 184, 0.4);
    }

    .settings-page table th {
        font-size: 0.9rem;
        font-weight: 600;
        color: #475569;
    }

    .settings-page table tbody tr:hover {
        background-color: rgba(59, 130, 246, 0.05);
    }

    @media (max-width: 768px) {
        .settings-page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .settings-page-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white settings-page">

<!-- Success/Error Messages -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> <strong>Success!</strong> <?= htmlspecialchars($_SESSION['success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> <strong>Error!</strong> <?= htmlspecialchars($_SESSION['error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['warning'])): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle"></i> <strong>Warning!</strong> <?= htmlspecialchars($_SESSION['warning']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['warning']); ?>
<?php endif; ?>

<div class="settings-page-header">
    <h1 class="settings-page-title"><i class="bi bi-gear"></i> System Settings</h1>
    <div class="settings-page-status">
        <?php if (isset($systemHealth['database'])): ?>
            <span class="badge bg-<?= $systemHealth['database'] === 'healthy' ? 'success' : 'danger' ?>">
                System: <?= ucfirst($systemHealth['database']) ?>
            </span>
        <?php else: ?>
            <span class="badge bg-secondary">System: OK</span>
        <?php endif; ?>
        <button class="btn btn-outline-secondary btn-sm ms-2" onclick="window.location.reload()">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
    </div>
</div>

<!-- System Health Banner -->
<?php if (isset($systemHealth) && isset($systemHealth['database'])): ?>
<div class="alert alert-info alert-dismissible fade show">
    <strong><i class="bi bi-info-circle"></i> System Status:</strong>
    Database: <span class="badge bg-<?= $systemHealth['database'] === 'healthy' ? 'success' : 'danger' ?>"><?= ucfirst($systemHealth['database']) ?></span>
    <?php if (isset($systemHealth['storage_percent'])): ?>
        | Storage: <?= $systemHealth['storage_percent'] ?>% used
    <?php endif; ?>
    <?php if (isset($systemHealth['error_count_24h']) && $systemHealth['error_count_24h'] > 0): ?>
        | <span class="text-warning"><?= $systemHealth['error_count_24h'] ?> errors in last 24h</span>
    <?php endif; ?>
    <?php if (isset($systemHealth['backup_status'])): ?>
        | Backup: <span class="badge bg-<?= $systemHealth['backup_status'] === 'current' ? 'success' : 'warning' ?>"><?= ucfirst($systemHealth['backup_status']) ?></span>
    <?php endif; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Tabs Navigation -->
<ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general" type="button">
            <i class="bi bi-building"></i> General
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#email" type="button">
            <i class="bi bi-envelope"></i> Email
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#google" type="button">
            <i class="bi bi-google"></i> Google Calendar
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#security" type="button">
            <i class="bi bi-shield-lock"></i> Security
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#database" type="button">
            <i class="bi bi-database"></i> Database
        </button>
    </li>
    <?php if (isset($recentLogs)): ?>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#audit" type="button">
            <i class="bi bi-clock-history"></i> Audit Logs
        </button>
    </li>
    <?php endif; ?>
</ul>

<div class="tab-content">
        
        <!-- GENERAL TAB -->
        <div class="tab-pane fade show active" id="general">
            <form method="POST" action="/settings/update" class="settings-tab-form">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                <input type="hidden" name="tab" value="general">
                
                <div class="card">
                    <div class="card-header">
                        <h5><i class="bi bi-building"></i> Barangay Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Barangay Name *</label>
                                <input type="text" class="form-control" name="barangay_name" value="<?= htmlspecialchars($settings['barangay_name'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Municipality *</label>
                                <input type="text" class="form-control" name="municipality_name" value="<?= htmlspecialchars($settings['municipality_name'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Province *</label>
                                <input type="text" class="form-control" name="province_name" value="<?= htmlspecialchars($settings['province_name'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Barangay Captain *</label>
                            <input type="text" class="form-control" name="barangay_captain" value="<?= htmlspecialchars($settings['barangay_captain'] ?? '') ?>" required>
                        </div>
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle"></i> This information appears on generated documents and official reports.
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5><i class="bi bi-archive"></i> Data Retention</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Document Retention Period (Years)</label>
                                <input type="number" class="form-control" name="retention_years" value="<?= htmlspecialchars($settings['retention_years'] ?? '7') ?>" min="1" max="50">
                                <small class="text-muted">Philippine government standard: 5-10 years</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Audit Log Retention (Days)</label>
                                <input type="number" class="form-control" name="audit_log_retention_days" value="<?= htmlspecialchars($settings['audit_log_retention_days'] ?? '365') ?>" min="30" max="3650">
                                <small class="text-muted">Recommended: 365 days (1 year)</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save"></i> Save General Settings
                    </button>
                </div>
            </form>
        </div>

        <!-- EMAIL TAB -->
        <div class="tab-pane fade" id="email">
            <form method="POST" action="/settings/update" class="settings-tab-form">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                <input type="hidden" name="tab" value="email">
                
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5><i class="bi bi-envelope"></i> SMTP Configuration</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="testSMTP(event)">
                            <i class="bi bi-send-check"></i> Test Connection
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">SMTP Host</label>
                                <input type="text" class="form-control" name="smtp_host" value="<?= htmlspecialchars($settings['smtp_host'] ?? '') ?>" placeholder="smtp.gmail.com">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Port</label>
                                <input type="number" class="form-control" name="smtp_port" value="<?= htmlspecialchars($settings['smtp_port'] ?? '587') ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username (Email)</label>
                                <input type="email" class="form-control" name="smtp_username" value="<?= htmlspecialchars($settings['smtp_username'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="smtp_password" placeholder="Leave blank to keep existing">
                                <small class="text-muted">Use App Password for Gmail</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Encryption</label>
                                <select class="form-select" name="smtp_encryption">
                                    <option value="tls" <?= ($settings['smtp_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' ?>>TLS (Recommended)</option>
                                    <option value="ssl" <?= ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                                    <option value="none" <?= ($settings['smtp_encryption'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">From Name</label>
                                <input type="text" class="form-control" name="email_from_name" value="<?= htmlspecialchars($settings['email_from_name'] ?? 'Barangay System') ?>">
                            </div>
                        </div>
                        
                        <!-- Test Email Section -->
                        <div class="card bg-light mt-3">
                            <div class="card-body">
                                <h6><i class="bi bi-send-check"></i> Test Email Configuration</h6>
                                <div class="input-group">
                                    <input type="email" class="form-control" id="test_email_address" placeholder="Enter test email address" value="<?= htmlspecialchars($settings['smtp_username'] ?? '') ?>">
                                    <button type="button" class="btn btn-primary" onclick="testSMTP(event)">
                                        <i class="bi bi-send"></i> Send Test
                                    </button>
                                </div>
                                <div id="smtp_test_result" class="mt-2"></div>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-3 mb-0">
                            <strong><i class="bi bi-exclamation-triangle"></i> Gmail Users:</strong> 
                            You must create an App Password. <a href="https://support.google.com/accounts/answer/185833" target="_blank">Learn how</a>
                        </div>
                    </div>
                </div>
                
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save"></i> Save Email Settings
                    </button>
                </div>
            </form>
        </div>

        <!-- GOOGLE CALENDAR TAB -->
        <div class="tab-pane fade" id="google">
            <form method="POST" action="/settings/update" class="settings-tab-form">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                <input type="hidden" name="tab" value="google">
                
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5><i class="bi bi-google"></i> Google Calendar API</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="testGoogleCalendar(event)">
                            <i class="bi bi-wifi"></i> Test Connection
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Client ID</label>
                            <input type="text" class="form-control" name="google_client_id" value="<?= htmlspecialchars($settings['google_client_id'] ?? '') ?>" placeholder="xxxxx.apps.googleusercontent.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Client Secret</label>
                            <input type="password" class="form-control" name="google_client_secret" placeholder="Leave blank to keep existing">
                            <small class="text-muted">Stored encrypted</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Refresh Token</label>
                            <input type="password" class="form-control" name="google_refresh_token" placeholder="Leave blank to keep existing or use OAuth below">
                            <small class="text-muted">Stored encrypted | Starts with 1//</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Timezone</label>
                            <select class="form-select" name="google_calendar_timezone">
                                <option value="Asia/Manila" <?= ($settings['google_calendar_timezone'] ?? 'Asia/Manila') === 'Asia/Manila' ? 'selected' : '' ?>>Asia/Manila</option>
                                <option value="Asia/Singapore">Asia/Singapore</option>
                                <option value="UTC">UTC</option>
                            </select>
                        </div>

                        <div id="google_test_result" class="mt-2"></div>

                    </div>
                </div>
                
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save"></i> Save Google Calendar Settings
                    </button>
                </div>
            </form>
            
            <!-- Easy OAuth Setup (Separate Form) -->
            <div class="card bg-primary bg-gradient text-white mt-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-magic"></i> Easy OAuth Setup (Alternative)</h5>
                    <p class="card-text">Use this wizard to automatically obtain a refresh token from Google.</p>
                    <form method="POST" action="/settings/google-oauth-start" id="oauthForm">
                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="client_id" placeholder="Client ID" required>
                            </div>
                            <div class="col-md-6">
                                <input type="password" class="form-control" name="client_secret" placeholder="Client Secret" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-light">
                            <i class="bi bi-box-arrow-up-right"></i> Start OAuth Flow
                        </button>
                        <small class="d-block mt-2 text-white-50">
                            This will redirect you to Google to authorize calendar access, then automatically save your refresh token.
                        </small>
                    </form>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-body">

                        <div class="alert alert-info mt-3 mb-0">
                            <strong><i class="bi bi-info-circle"></i> Setup Help:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Create OAuth credentials in <a href="https://console.cloud.google.com" target="_blank">Google Cloud Console</a></li>
                                <li>Enable Google Calendar API</li>
                                <li>Use OAuth flow above or manually obtain refresh token</li>
                                <li>See <code>DEVELOPER_GOOGLE_CALENDAR_SETUP.md</code> for detailed steps</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save"></i> Save Google Calendar Settings
                    </button>
                </div>
            </form>
        </div>

        <!-- SECURITY TAB -->
        <div class="tab-pane fade" id="security">
            <form method="POST" action="/settings/update" class="settings-tab-form">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                <input type="hidden" name="tab" value="security">
                
                <div class="card">
                    <div class="card-header">
                        <h5><i class="bi bi-shield-lock"></i> Security Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Session Timeout (seconds)</label>
                                <input type="number" class="form-control" name="session_timeout" value="<?= htmlspecialchars($settings['session_timeout'] ?? '3600') ?>" min="300" max="86400">
                                <small class="text-muted">Default: 3600 (1 hour)</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Max Login Attempts</label>
                                <input type="number" class="form-control" name="login_attempts" value="<?= htmlspecialchars($settings['login_attempts'] ?? '5') ?>" min="3" max="10">
                                <small class="text-muted">Before account lockout</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Minimum Password Length</label>
                                <input type="number" class="form-control" name="password_min_length" value="<?= htmlspecialchars($settings['password_min_length'] ?? '8') ?>" min="6" max="32">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Require Special Characters</label>
                                <select class="form-select" name="require_password_special">
                                    <option value="1" <?= ($settings['require_password_special'] ?? '1') == '1' ? 'selected' : '' ?>>Yes (Recommended)</option>
                                    <option value="0" <?= ($settings['require_password_special'] ?? '1') == '0' ? 'selected' : '' ?>>No</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning mb-0">
                            <strong><i class="bi bi-exclamation-triangle"></i> Important:</strong> 
                            Changing security settings will affect all users. Ensure you communicate changes to your team.
                        </div>
                    </div>
                </div>
                
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save"></i> Save Security Settings
                    </button>
                </div>
            </form>
        </div>

        <!-- DATABASE TAB -->
        <div class="tab-pane fade" id="database">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-database"></i> Database Management</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="bi bi-download"></i> Backup</h6>
                            <p class="text-muted">Create a complete backup of database and documents.</p>
                            <a href="/settings/backup/download" class="btn btn-success">
                                <i class="bi bi-download"></i> Download Backup
                            </a>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-upload"></i> Restore</h6>
                            <p class="text-muted"><strong class="text-danger">Warning:</strong> This will overwrite all current data!</p>
                            <form method="POST" action="/settings/backup/restore" enctype="multipart/form-data" onsubmit="return confirm('Are you ABSOLUTELY SURE? This will replace ALL data!');">
                                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                <input type="file" class="form-control mb-2" name="backup_file" accept=".zip" required>
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-exclamation-triangle"></i> Restore Backup
                                </button>
                            </form>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6><i class="bi bi-tools"></i> Maintenance</h6>
                    <p class="text-muted">Perform database optimization and cleanup operations.</p>
                    
                    <form method="POST" action="/settings/database-maintenance" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                        
                        <div class="col-md-4">
                            <button type="submit" name="action" value="optimize" class="btn btn-outline-primary w-100" onclick="return confirm('Optimize database tables?')">
                                <i class="bi bi-gear"></i> Optimize Tables
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" name="action" value="vacuum" class="btn btn-outline-info w-100" onclick="return confirm('Update database statistics?')">
                                <i class="bi bi-bar-chart"></i> Update Statistics
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-outline-warning w-100" onclick="alert('Clean logs feature - configure retention period in General tab')">
                                <i class="bi bi-trash"></i> Clean Old Logs
                            </button>
                        </div>
                    </form>

                    <div class="alert alert-danger mt-4 mb-0">
                        <strong><i class="bi bi-shield-exclamation"></i> Security Notice:</strong>
                        <ul class="mb-0 mt-2">
                            <li>All database operations are logged</li>
                            <li>Create backup before restoration</li>
                            <li>Maintenance operations may briefly lock tables</li>
                            <li>Only admin users can perform these operations</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- AUDIT LOGS TAB -->
        <?php if (isset($recentLogs)): ?>
        <div class="tab-pane fade" id="audit">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-clock-history"></i> Recent Activity</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Category</th>
                                    <th>Severity</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recentLogs)): ?>
                                    <?php foreach ($recentLogs as $log): ?>
                                        <tr>
                                            <td><?= date('M d, H:i', strtotime($log['created_at'])) ?></td>
                                            <td><?= htmlspecialchars($log['first_name'] ?? 'System') ?> <?= htmlspecialchars($log['last_name'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($log['action']) ?></td>
                                            <td><span class="badge bg-secondary"><?= htmlspecialchars($log['category']) ?></span></td>
                                            <td>
                                                <?php
                                                    $severityColors = [
                                                        'info' => 'info',
                                                        'warning' => 'warning',
                                                        'error' => 'danger',
                                                        'critical' => 'danger'
                                                    ];
                                                    $color = $severityColors[$log['severity']] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?= $color ?>"><?= htmlspecialchars($log['severity']) ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No audit logs found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
</div>

<!-- Back to Dashboard Button -->
<div class="mt-4">
    <a href="/dashboard" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>

</div>

<script>
const CSRF_TOKEN = '<?= $csrfToken ?>';

// Test SMTP Connection
function testSMTP(event) {
    event.preventDefault();
    const btn = event.target.closest('button');
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Testing...';
    
    const testEmail = document.getElementById('test_email_address')?.value || '';
    const resultDiv = document.getElementById('smtp_test_result');
    
    fetch('/settings/test-smtp', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `csrf_token=${encodeURIComponent(CSRF_TOKEN)}&test_email=${encodeURIComponent(testEmail)}`
    })
    .then(r => r.json())
    .then(data => {
        const alertClass = data.success ? 'alert-success' : 'alert-danger';
        const icon = data.success ? 'check-circle' : 'x-circle';
        resultDiv.innerHTML = `
            <div class="alert ${alertClass} alert-dismissible fade show">
                <i class="bi bi-${icon}"></i> <strong>${data.message}</strong>
                ${data.response_time ? `<br><small>Response time: ${data.response_time}ms</small>` : ''}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    })
    .catch(err => {
        resultDiv.innerHTML = `
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-x-circle"></i> Error: ${err.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    });
}

// Test Google Calendar Connection
function testGoogleCalendar(event) {
    event.preventDefault();
    const btn = event.target.closest('button');
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Testing...';
    
    const resultDiv = document.getElementById('google_test_result');
    
    fetch('/settings/test-google-calendar', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `csrf_token=${encodeURIComponent(CSRF_TOKEN)}`
    })
    .then(r => r.json())
    .then(data => {
        const alertClass = data.success ? 'alert-success' : 'alert-danger';
        const icon = data.success ? 'check-circle' : 'x-circle';
        resultDiv.innerHTML = `
            <div class="alert ${alertClass} alert-dismissible fade show">
                <i class="bi bi-${icon}"></i> <strong>${data.message}</strong>
                ${data.response_time ? `<br><small>Response time: ${data.response_time}ms</small>` : ''}
                ${data.calendars_found !== undefined ? `<br><small>Calendars accessible: ${data.calendars_found}</small>` : ''}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    })
    .catch(err => {
        resultDiv.innerHTML = `
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-x-circle"></i> Error: ${err.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    });
}

// AJAX form submission for all settings forms
document.querySelectorAll('.settings-tab-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent default form submission
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalBtnHtml = submitBtn.innerHTML;
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Saving...';
        
        // Get form data
        const formData = new FormData(this);
        
        // Send AJAX request
        fetch('/settings/update', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Show success or error message
            showAlert(data.success ? 'success' : 'danger', data.message);
            
            // If successful, update form values to reflect saved state
            if (data.success) {
                // Optionally update any displayed values
                console.log('Settings saved successfully');
            }
        })
        .catch(error => {
            showAlert('danger', 'An error occurred while saving settings: ' + error.message);
        })
        .finally(() => {
            // Restore button state
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
        });
    });
});

// Function to show alert messages
function showAlert(type, message) {
    // Remove existing alerts
    const existingAlerts = document.querySelectorAll('.dynamic-alert');
    existingAlerts.forEach(alert => alert.remove());
    
    // Create new alert
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show dynamic-alert`;
    alertDiv.setAttribute('role', 'alert');
    
    const icon = type === 'success' ? 'check-circle' : 'exclamation-triangle';
    const title = type === 'success' ? 'Success!' : 'Error!';
    
    alertDiv.innerHTML = `
        <i class="bi bi-${icon}"></i> <strong>${title}</strong> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert at top of page
    const container = document.querySelector('.container') || document.body;
    container.insertBefore(alertDiv, container.firstChild);
    
    // Auto-dismiss success messages after 5 seconds
    if (type === 'success') {
        setTimeout(() => {
            alertDiv.classList.remove('show');
            setTimeout(() => alertDiv.remove(), 150);
        }, 5000);
    }
    
    // Scroll to top to show alert
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
