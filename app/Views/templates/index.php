<?php $pageTitle = 'Document Templates'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .templates-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .templates-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .templates-page-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .create-template-btn {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 20px;
    }

    .templates-page .data-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .templates-page .data-card .card-body {
        padding: 16px 20px;
    }

    .templates-page table thead {
        background-color: rgba(248, 250, 252, 0.95);
        border-bottom: 1px solid rgba(148, 163, 184, 0.4);
    }

    .templates-page table th {
        font-size: 0.9rem;
        font-weight: 600;
        color: #475569;
    }

    .templates-page table tbody tr:hover {
        background-color: rgba(59, 130, 246, 0.05);
    }

    .templates-page .data-card .btn-sm {
        border-radius: 999px;
        padding: 4px 12px;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .templates-page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .templates-page-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white templates-page">

<div class="templates-page-header">
    <h1 class="templates-page-title">Document Templates</h1>
    <a href="/templates/create" class="btn btn-primary create-template-btn">
        <i class="bi bi-plus-circle"></i> Create Template
    </a>
</div>

<div class="card data-card">
    <div class="card-body">
        <?php if (!empty($templates)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($templates as $template): ?>
                            <tr class="<?= !$template['is_active'] ? 'table-secondary' : '' ?>">
                                <td><?= $template['template_id'] ?></td>
                                <td><?= htmlspecialchars($template['name']) ?></td>
                                <td><?= htmlspecialchars($template['description'] ?? '') ?></td>
                                <td>
                                    <span class="badge bg-<?= $template['is_active'] ? 'success' : 'secondary' ?>">
                                        <?= $template['is_active'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td><?= date('M d, Y', strtotime($template['updated_at'])) ?></td>
                                <td>
                                    <a href="/templates/<?= $template['template_id'] ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <a href="/templates/<?= $template['template_id'] ?>/edit" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form method="POST" action="/templates/<?= $template['template_id'] ?>/toggle-status" class="d-inline">
                                        <button type="submit" class="btn btn-sm btn-<?= $template['is_active'] ? 'secondary' : 'success' ?>" 
                                                onclick="return confirm('Are you sure you want to <?= $template['is_active'] ? 'disable' : 'enable' ?> this template?');">
                                            <i class="bi bi-<?= $template['is_active'] ? 'x-circle' : 'check-circle' ?>"></i>
                                            <?= $template['is_active'] ? 'Disable' : 'Enable' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-center">No templates found. <a href="/templates/create">Create your first template.</a></p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

