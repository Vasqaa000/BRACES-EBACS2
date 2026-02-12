<?php $pageTitle = 'Document Details'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .document-view-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .document-view-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .document-view-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .document-view-actions .btn {
        border-radius: 999px;
        font-weight: 500;
        padding-inline: 14px;
    }

    .document-view-page .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .document-view-page .card-header {
        border-bottom: 1px solid rgba(148, 163, 184, 0.35);
        background-color: rgba(248, 250, 252, 0.9);
    }

    .document-view-page .table-borderless th {
        width: 40%;
        color: #64748b;
        font-weight: 600;
    }

    .document-view-page .badge {
        border-radius: 999px;
        padding-inline: 10px;
    }

    .document-view-page .card.border-danger {
        border: 1px solid rgba(248, 113, 113, 0.7);
    }

    .document-view-page .card.border-danger .card-header {
        background-color: #dc2626;
        color: #ffffff;
    }

    .document-view-page .card.border-danger .card-header h5 {
        margin-bottom: 0;
    }

    .document-view-page .btn-sm {
        border-radius: 999px;
        padding-inline: 12px;
    }

    @media (max-width: 768px) {
        .document-view-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .document-view-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white document-view-page">

<div class="d-flex justify-content-between align-items-center mb-4 document-view-header">
    <h1 class="document-view-title">Document Details</h1>
    <div class="document-view-actions">
        <a href="/documents/<?= $document['doc_id'] ?>/pdf" class="btn btn-primary" target="_blank">
            <i class="bi bi-file-pdf"></i> View PDF
        </a>
        <a href="/documents/<?= $document['doc_id'] ?>/download" class="btn btn-success">
            <i class="bi bi-download"></i> Download
        </a>
        <a href="/documents" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Document Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Document ID:</th>
                        <td><?= $document['doc_id'] ?></td>
                    </tr>
                    <tr>
                        <th>Template:</th>
                        <td><?= htmlspecialchars($document['template_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Issued Date & Time:</th>
                        <td>
                            <?php if (!empty($document['issued_at'])): ?>
                                <?= date('F d, Y g:i A', strtotime($document['issued_at'])) ?>
                            <?php else: ?>
                                <?= date('F d, Y', strtotime($document['issued_on'])) ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Issued By:</th>
                        <td><?= htmlspecialchars($document['issued_by']) ?></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge bg-<?= $document['status'] == 'issued' ? 'success' : 'danger' ?>">
                                <?= ucfirst($document['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php if ($document['status'] == 'voided' && !empty($document['voided_by'])): ?>
                    <tr>
                        <th>Voided By:</th>
                        <td><?= htmlspecialchars($document['voided_by']) ?></td>
                    </tr>
                    <tr>
                        <th>Voided Date & Time:</th>
                        <td><?= date('F d, Y g:i A', strtotime($document['voided_at'])) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Person Information</h5>
            </div>
            <div class="card-body">
                <?php if ($document['person_id']): ?>
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Name:</th>
                            <td>
                                <a href="/persons/<?= $document['person_id'] ?>">
                                    <?= htmlspecialchars($document['first_name'] . ' ' . $document['last_name']) ?>
                                </a>
                            </td>
                        </tr>
                    </table>
                <?php else: ?>
                    <p class="text-muted">No person associated with this document.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5>Document Data</h5>
    </div>
    <div class="card-body">
        <pre class="bg-light p-3"><?= htmlspecialchars(json_encode(json_decode($document['data_json']), JSON_PRETTY_PRINT)) ?></pre>
    </div>
</div>

<?php if ($document['status'] == 'issued'): ?>
    <div class="card border-danger mt-3">
        <div class="card-header bg-danger text-white">
            <h5>Danger Zone</h5>
        </div>
        <div class="card-body">
            <p>Voiding a document marks it as invalid. This action is logged in the audit trail.</p>
            <form method="POST" action="/documents/<?= $document['doc_id'] ?>/void" onsubmit="return confirm('Are you sure you want to void this document? This action will be logged.');">
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-x-circle"></i> Void This Document
                </button>
            </form>
        </div>
    </div>
<?php endif; ?>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
