<?php $pageTitle = 'Settings'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .settings-page {
        display: block;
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

    <div class="settings-page-header">
        <h1 class="settings-page-title mb-0"><i class="bi bi-gear"></i> System Settings</h1>
        <div class="settings-page-status">
            <span class="badge bg-success">System Health: OK</span>
            <button class="btn btn-outline-secondary btn-sm" onclick="window.location.reload()">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </button>
        </div>
    </div>

    <!-- System Health Banner -->
    <?php if (isset($systemHealth)): ?>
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

    <!-- Include tab navigation and content -->
    <?php include __DIR__ . '/tabs_navigation.php'; ?>

</div>

<!-- Include modals -->
<?php include __DIR__ . '/modals.php'; ?>

<!-- Include JavaScript -->
<script src="/assets/js/settings.js"></script>
<script>
const CSRF_TOKEN = '<?= $csrfToken ?>';
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
