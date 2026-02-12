<!-- Tabs Navigation -->
<ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
    <li class="nav-item">
        <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button">
            <i class="bi bi-building"></i> General
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="email-tab" data-bs-toggle="tab" data-bs-target="#email" type="button">
            <i class="bi bi-envelope"></i> Email
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="google-tab" data-bs-toggle="tab" data-bs-target="#google" type="button">
            <i class="bi bi-google"></i> Google
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button">
            <i class="bi bi-shield-lock"></i> Security
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="database-tab" data-bs-toggle="tab" data-bs-target="#database" type="button">
            <i class="bi bi-database"></i> Database
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="audit-tab" data-bs-toggle="tab" data-bs-target="#audit" type="button">
            <i class="bi bi-clock-history"></i> Audit
        </button>
    </li>
</ul>

<form method="POST" action="/settings/update" id="settingsForm">
    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
    
    <div class="tab-content" id="settingsTabContent">
        <?php include __DIR__ . '/tabs/general.php'; ?>
        <?php include __DIR__ . '/tabs/email.php'; ?>
        <?php include __DIR__ . '/tabs/google.php'; ?>
        <?php include __DIR__ . '/tabs/security.php'; ?>
        <?php include __DIR__ . '/tabs/database.php'; ?>
        <?php include __DIR__ . '/tabs/audit.php'; ?>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="/dashboard" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="bi bi-save"></i> Save All Settings
        </button>
    </div>
</form>
