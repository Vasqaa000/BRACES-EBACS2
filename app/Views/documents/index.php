<?php $pageTitle = 'Documents'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .documents-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .documents-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .documents-page-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .generate-doc-btn {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 20px;
    }

    .documents-page .nav-tabs {
        border-bottom: none;
        margin-bottom: 12px;
        gap: 6px;
    }

    .documents-page .nav-tabs .nav-link {
        border: none;
        border-radius: 999px;
        padding: 8px 16px;
        color: #64748b;
        background-color: transparent;
    }

    .documents-page .nav-tabs .nav-link.active {
        background-color: #2563eb;
        color: #ffffff;
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.35);
    }

    .documents-page .nav-tabs .badge {
        margin-left: 6px;
    }

    .documents-page .filter-card,
    .documents-page .data-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .documents-page .filter-card .card-body {
        padding: 14px 18px;
        border-radius: 18px;
    }

    .documents-page .data-card .card-body {
        padding: 16px 20px;
    }

    .documents-page table thead {
        background-color: rgba(248, 250, 252, 0.95);
        border-bottom: 1px solid rgba(148, 163, 184, 0.4);
    }

    .documents-page table th {
        font-size: 0.9rem;
        font-weight: 600;
        color: #475569;
    }

    .documents-page table tbody tr:hover {
        background-color: rgba(59, 130, 246, 0.05);
    }

    .documents-page .filter-card .form-label {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #6b7280;
        margin-bottom: 4px;
    }

    .documents-page .filter-card .form-control,
    .documents-page .filter-card .form-select {
        border-radius: 999px;
        font-size: 0.9rem;
    }

    .documents-page .filter-card .btn {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 16px;
    }

    .documents-page .data-card .btn-sm {
        border-radius: 999px;
        padding: 4px 12px;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .documents-page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .documents-page-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white documents-page">

<div class="documents-page-header">
    <h1 class="documents-page-title">Documents</h1>
    <a href="/documents/new" class="btn btn-primary generate-doc-btn">
        <i class="bi bi-file-earmark-plus"></i> Generate Document
    </a>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item">
        <a class="nav-link <?= ($tab ?? 'active') === 'active' ? 'active' : '' ?>" href="/documents?tab=active">
            <i class="bi bi-file-earmark-text"></i> Active Documents
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= ($tab ?? 'active') === 'voided' ? 'active' : '' ?>" href="/documents?tab=voided">
            <i class="bi bi-file-earmark-x"></i> Voided Documents
            <?php if ($voidedCount > 0): ?>
                <span class="badge bg-danger"><?= $voidedCount ?></span>
            <?php endif; ?>
        </a>
    </li>
</ul>

<!-- Filters -->
<div class="card mb-4 filter-card">
    <div class="card-body">
        <form method="GET" action="/documents" class="row g-3">
            <input type="hidden" name="tab" value="<?= htmlspecialchars($tab ?? 'active') ?>">
            
            <div class="col-md-3">
                <label class="form-label">From Date</label>
                <input type="date" class="form-control" name="from_date" value="<?= $_GET['from_date'] ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">To Date</label>
                <input type="date" class="form-control" name="to_date" value="<?= $_GET['to_date'] ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Document Type</label>
                <select class="form-select" name="template_id">
                    <option value="">All Templates</option>
                    <?php foreach ($templates as $template): ?>
                        <option value="<?= $template['template_id'] ?>" <?= ($_GET['template_id'] ?? '') == $template['template_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($template['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Issued By</label>
                <select class="form-select" name="issued_by">
                    <option value="">All Users</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>" <?= ($_GET['issued_by'] ?? '') == ($user['first_name'] . ' ' . $user['last_name']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-12 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel"></i> Apply Filters
                </button>
                <a href="/documents?tab=<?= htmlspecialchars($tab ?? 'active') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Clear Filters
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card data-card">
    <div class="card-body">
        <?php if (!empty($documents)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Template</th>
                            <th>Person</th>
                            <th>Issued Date</th>
                            <th>Issued By</th>
                            <?php if (($tab ?? 'active') === 'voided'): ?>
                            <th>Voided By</th>
                            <th>Voided Date</th>
                            <?php endif; ?>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documents as $doc): ?>
                            <tr>
                                <td><?= $doc['doc_id'] ?></td>
                                <td><?= htmlspecialchars($doc['template_name']) ?></td>
                                <td>
                                    <?php if ($doc['person_id']): ?>
                                        <a href="/persons/<?= $doc['person_id'] ?>">
                                            <?= htmlspecialchars($doc['first_name'] . ' ' . $doc['last_name']) ?>
                                        </a>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M d, Y', strtotime($doc['issued_on'])) ?></td>
                                <td><?= htmlspecialchars($doc['issued_by']) ?></td>
                                <?php if (($tab ?? 'active') === 'voided'): ?>
                                <td><?= htmlspecialchars($doc['voided_by'] ?? 'N/A') ?></td>
                                <td><?= $doc['voided_at'] ? date('M d, Y g:i A', strtotime($doc['voided_at'])) : 'N/A' ?></td>
                                <?php endif; ?>
                                <td>
                                    <a href="/documents/<?= $doc['doc_id'] ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <a href="/documents/<?= $doc['doc_id'] ?>/pdf" class="btn btn-sm btn-primary" target="_blank">
                                        <i class="bi bi-file-pdf"></i> PDF
                                    </a>
                                    <a href="/documents/<?= $doc['doc_id'] ?>/download" class="btn btn-sm btn-success">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-center">No documents found. <a href="/documents/new">Generate your first document.</a></p>
        <?php endif; ?>
    </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

