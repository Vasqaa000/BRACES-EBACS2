<?php $pageTitle = 'Settings'; ?>
<?php include __DIR__ . '/layouts/header.php'; ?>

<style>
    .settings-simple-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .settings-simple-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .settings-simple-page .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .settings-simple-page .card-header {
        background-color: transparent;
        border-bottom: 1px solid rgba(148, 163, 184, 0.4);
    }

    .settings-simple-page .card-header h5 {
        margin-bottom: 0;
        font-size: 1rem;
        font-weight: 600;
    }

    .settings-simple-page .btn-primary,
    .settings-simple-page .btn-success,
    .settings-simple-page .btn-danger {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 20px;
    }

    @media (max-width: 768px) {
        .settings-simple-page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .settings-simple-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white settings-simple-page">

<div class="settings-simple-page-header">
    <h1 class="settings-simple-title mb-0">Settings</h1>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Barangay Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/settings/update">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="barangay_name" class="form-label">Barangay Name</label>
                            <input type="text" class="form-control" id="barangay_name" name="barangay_name" value="<?= htmlspecialchars($settings['barangay_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="municipality_name" class="form-label">Municipality</label>
                            <input type="text" class="form-control" id="municipality_name" name="municipality_name" value="<?= htmlspecialchars($settings['municipality_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="province_name" class="form-label">Province</label>
                            <input type="text" class="form-control" id="province_name" name="province_name" value="<?= htmlspecialchars($settings['province_name'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="barangay_captain" class="form-label">Barangay Captain Name</label>
                        <input type="text" class="form-control" id="barangay_captain" name="barangay_captain" value="<?= htmlspecialchars($settings['barangay_captain'] ?? '') ?>">
                    </div>

                    <h5 class="mt-4 mb-3">SMTP Email Settings (Optional)</h5>
                    <p class="text-muted">Configure SMTP to enable email notifications. Leave blank to disable.</p>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="smtp_host" class="form-label">SMTP Host</label>
                            <input type="text" class="form-control" id="smtp_host" name="smtp_host" value="<?= htmlspecialchars($settings['smtp_host'] ?? '') ?>" placeholder="smtp.gmail.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="smtp_port" class="form-label">SMTP Port</label>
                            <input type="text" class="form-control" id="smtp_port" name="smtp_port" value="<?= htmlspecialchars($settings['smtp_port'] ?? '587') ?>" placeholder="587">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="smtp_username" class="form-label">SMTP Username (Email)</label>
                            <input type="email" class="form-control" id="smtp_username" name="smtp_username" value="<?= htmlspecialchars($settings['smtp_username'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="smtp_password" class="form-label">SMTP Password</label>
                            <input type="password" class="form-control" id="smtp_password" name="smtp_password" placeholder="Leave blank to keep existing">
                            <small class="text-muted">Stored encrypted. Only change if updating.</small>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Gmail Users:</strong> You must use an App Password, not your regular password. 
                        <a href="https://support.google.com/accounts/answer/185833" target="_blank">Learn how to create an App Password</a>
                    </div>

                    <!-- Test Email Section -->
                    <div class="card bg-light border-0 mb-3">
                        <div class="card-body">
                            <h6 class="mb-3"><i class="bi bi-envelope-check me-2"></i>Test Email Configuration</h6>
                            <p class="text-muted small mb-3">Send a test email to verify your SMTP settings are working correctly.</p>
                            <form method="POST" action="/settings/test-email" class="d-flex gap-2">
                                <input type="email" class="form-control" name="test_email" placeholder="Enter email address" value="<?= htmlspecialchars($settings['smtp_username'] ?? '') ?>" required>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send me-1"></i>Send Test Email
                                </button>
                            </form>
                        </div>
                    </div>

                    <h5 class="mt-4 mb-3">Google Calendar Integration (Optional)</h5>
                    <p class="text-muted">Configure Google Calendar API to sync appointments. Leave blank to disable.</p>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="google_client_id" class="form-label">Google Client ID</label>
                            <input type="text" class="form-control" id="google_client_id" name="google_client_id" value="<?= htmlspecialchars($settings['google_client_id'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="google_client_secret" class="form-label">Google Client Secret</label>
                            <input type="password" class="form-control" id="google_client_secret" name="google_client_secret" placeholder="Leave blank to keep existing">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="google_refresh_token" class="form-label">Google Refresh Token</label>
                        <input type="password" class="form-control" id="google_refresh_token" name="google_refresh_token" placeholder="Leave blank to keep existing">
                        <small class="text-muted">Stored encrypted. Obtain from OAuth2 flow.</small>
                    </div>

                    <h5 class="mt-4 mb-3">Data Retention</h5>
                    <div class="mb-3">
                        <label for="retention_years" class="form-label">Retention Period (Years)</label>
                        <input type="number" class="form-control" id="retention_years" name="retention_years" value="<?= htmlspecialchars($settings['retention_years'] ?? '7') ?>" min="1" max="50">
                        <small class="text-muted">Consult legal counsel before deleting records.</small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save Settings
                    </button>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Backup & Restore</h5>
            </div>
            <div class="card-body">
                <p>Create a backup of the database and all stored documents.</p>
                <a href="/settings/backup/download" class="btn btn-success">
                    <i class="bi bi-download"></i> Download Backup
                </a>
                <hr>
                <p>Restore from a previous backup. <strong>This will overwrite current data!</strong></p>
                <form method="POST" action="/settings/backup/restore" enctype="multipart/form-data" onsubmit="return confirm('Are you sure? This will overwrite all current data!');">
                    <div class="mb-3">
                        <input type="file" class="form-control" name="backup_file" accept=".zip" required>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-upload"></i> Restore Backup
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>

