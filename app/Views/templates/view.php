<?php $pageTitle = 'Template Details'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .template-view-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .template-view-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .template-view-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .template-view-actions .btn {
        border-radius: 999px;
        font-weight: 500;
        padding-inline: 14px;
    }

    .template-view-page .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .template-view-page .card-header {
        border-bottom: 1px solid rgba(148, 163, 184, 0.35);
        background-color: rgba(248, 250, 252, 0.9);
    }

    .template-view-page .badge {
        border-radius: 999px;
        padding-inline: 10px;
    }

    @media (max-width: 768px) {
        .template-view-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .template-view-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white template-view-page">

<div class="d-flex justify-content-between align-items-center mb-4 template-view-header">
    <h1 class="template-view-title"><?= htmlspecialchars($template['name']) ?></h1>
    <div class="template-view-actions">
        <a href="/templates/<?= $template['template_id'] ?>/edit" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="/templates" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5>Template Information</h5>
    </div>
    <div class="card-body">
        <p><strong>Description:</strong> <?= htmlspecialchars($template['description'] ?? 'N/A') ?></p>
        <p><strong>Created:</strong> <?= date('F d, Y', strtotime($template['created_at'])) ?></p>
        <p><strong>Last Updated:</strong> <?= date('F d, Y', strtotime($template['updated_at'])) ?></p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5>HTML Content</h5>
    </div>
    <div class="card-body">
        <pre class="bg-light p-3" style="max-height: 400px; overflow-y: auto;"><code><?= htmlspecialchars($template['html_content']) ?></code></pre>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Preview</h5>
    </div>
    <div class="card-body">
        <div style="border: 1px solid #ccc; background: white; overflow: hidden;">
            <iframe
                srcdoc="<?= htmlspecialchars($template['html_content']) ?>"
                style="width: 100%; min-height: 700px; border: none;"
                loading="lazy"
            ></iframe>
        </div>
        <p class="text-muted mt-2 small">Note: Tokens like {{"{{"}}first_name{{"}}"}} will be replaced with actual values when generating documents.</p>
    </div>
</div>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
