<?php $pageTitle = 'Edit Template'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .template-form-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .template-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .template-form-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .template-back-btn {
        border-radius: 999px;
        font-weight: 500;
        padding-inline: 16px;
    }

    .template-form-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .template-form-card .card-body {
        padding: 20px 22px;
    }

    .template-form-page .form-control {
        border-radius: 12px;
    }

    .template-form-page .btn-primary,
    .template-form-page .btn-secondary {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 18px;
    }

    @media (max-width: 768px) {
        .template-form-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .template-form-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white template-form-page">

<div class="d-flex justify-content-between align-items-center mb-4 template-form-header">
    <h1 class="template-form-title">Edit Template</h1>
    <a href="/templates/<?= $template['template_id'] ?>" class="btn btn-outline-secondary template-back-btn">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="alert alert-info">
    <strong>Template Tokens:</strong> Use double curly braces for dynamic fields, e.g., <code>{{"{{"}}first_name{{"}}"}}</code>, <code>{{"{{"}}last_name{{"}}"}}</code>, <code>{{"{{"}}purpose{{"}}"}}</code>, etc.
</div>

<div class="card template-form-card">
    <div class="card-body">
        <form method="POST" action="/templates/<?= $template['template_id'] ?>/edit">
            <div class="mb-3">
                <label for="name" class="form-label">Template Name *</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($template['name']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="2"><?= htmlspecialchars($template['description'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label for="html_content" class="form-label">HTML Content *</label>
                <textarea class="form-control" id="html_content" name="html_content" rows="20" required style="font-family: monospace;"><?= htmlspecialchars($template['html_content']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Template
            </button>
            <a href="/templates/<?= $template['template_id'] ?>" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

