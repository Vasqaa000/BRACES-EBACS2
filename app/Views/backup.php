<?php $pageTitle = 'Backup & Restore'; ?>
<?php include __DIR__ . '/layouts/header.php'; ?>

<h1 class="mb-4">Backup & Restore</h1>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Create Backup</h5>
            </div>
            <div class="card-body">
                <p>Create a complete backup of:</p>
                <ul>
                    <li>Database (all tables)</li>
                    <li>Generated documents (PDFs)</li>
                </ul>
                <a href="/settings/backup/download" class="btn btn-success btn-lg">
                    <i class="bi bi-download"></i> Download Backup
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4 border-danger">
            <div class="card-header bg-danger text-white">
                <h5>Restore from Backup</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <strong>Warning:</strong> Restoring will overwrite all current data!
                </div>
                <form method="POST" action="/settings/backup/restore" enctype="multipart/form-data" onsubmit="return confirm('This will OVERWRITE all current data. Are you absolutely sure?');">
                    <div class="mb-3">
                        <label for="backup_file" class="form-label">Backup File (.zip)</label>
                        <input type="file" class="form-control" id="backup_file" name="backup_file" accept=".zip" required>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-upload"></i> Restore Backup
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Backup Best Practices</h5>
    </div>
    <div class="card-body">
        <ul>
            <li>Create backups regularly (daily or weekly recommended)</li>
            <li>Store backups in multiple locations (external drive, cloud storage)</li>
            <li>Test restore procedures periodically</li>
            <li>Keep backups for at least the retention period (default: 7 years)</li>
            <li>Label backups with dates for easy identification</li>
        </ul>
    </div>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>

