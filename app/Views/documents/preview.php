<?php $pageTitle = 'Preview Document'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .document-preview-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .document-preview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .document-preview-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .document-preview-page .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .document-preview-page .card-header {
        border-bottom: 1px solid rgba(148, 163, 184, 0.35);
        background-color: rgba(248, 250, 252, 0.9);
    }

    .document-preview-page .btn-success,
    .document-preview-page .btn-secondary {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 18px;
    }

    @media (max-width: 768px) {
        .document-preview-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .document-preview-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white document-preview-page">

<div class="d-flex justify-content-between align-items-center mb-4 document-preview-header">
    <h1 class="document-preview-title">Preview Document</h1>
</div>

<div class="alert alert-info">
    <i class="bi bi-info-circle"></i> Please review the document below. If everything looks correct, click "Generate PDF" to create and save the document.
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5>Document Preview</h5>
    </div>
    <div class="card-body">
        <div style="border: 1px solid #ccc; background: white; overflow: hidden;">
            <iframe
                srcdoc="<?= htmlspecialchars($html) ?>"
                style="width: 100%; min-height: 700px; border: none;"
                loading="lazy"
            ></iframe>
        </div>
    </div>
</div>

<form method="POST" action="/documents/generate">
    <!-- Preserve all form data -->
    <?php foreach ($_POST as $key => $value): ?>
        <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
    <?php endforeach; ?>
    
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="bi bi-file-pdf"></i> Generate PDF
        </button>
        <button type="button" class="btn btn-secondary" onclick="history.back()">
            <i class="bi bi-arrow-left"></i> Go Back & Edit
        </button>
    </div>
</form>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
