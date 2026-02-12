<?php $pageTitle = 'Person Details'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .person-view-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .person-view-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .person-view-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .person-view-actions .btn {
        border-radius: 999px;
        font-weight: 500;
        padding-inline: 14px;
    }

    .person-view-page .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .person-view-page .card-header {
        border-bottom: 1px solid rgba(148, 163, 184, 0.35);
        background-color: rgba(248, 250, 252, 0.9);
    }

    .person-view-page .table-borderless th {
        width: 30%;
        color: #64748b;
        font-weight: 600;
    }

    .person-view-page .badge {
        border-radius: 999px;
        padding-inline: 10px;
    }

    .person-view-page .card.border-danger {
        border: 1px solid rgba(248, 113, 113, 0.7);
    }

    .person-view-page .card.border-danger .card-header {
        background-color: #dc2626;
        color: #ffffff;
    }

    .person-view-page .card.border-danger .card-header h5 {
        margin-bottom: 0;
    }

    .person-view-page .btn-sm {
        border-radius: 999px;
        padding-inline: 12px;
    }

    @media (max-width: 768px) {
        .person-view-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .person-view-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white person-view-page">

<div class="d-flex justify-content-between align-items-center mb-4 person-view-header">
    <h1 class="person-view-title">Person Details</h1>
    <div class="person-view-actions">
        <?php if (!$person['is_deleted']): ?>
        <a href="/persons/<?= $person['person_id'] ?>/edit" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <button type="button" class="btn btn-danger" onclick="showDeleteModal(<?= $person['person_id'] ?>, '<?= htmlspecialchars($person['first_name'] . ' ' . $person['last_name']) ?>')">
            <i class="bi bi-trash"></i> Delete
        </button>
        <?php else: ?>
        <form method="POST" action="/persons/<?= $person['person_id'] ?>/restore" class="d-inline">
            <button type="submit" class="btn btn-success" onclick="return confirm('Restore this person?');">
                <i class="bi bi-arrow-counterclockwise"></i> Restore Person
            </button>
        </form>
        <?php endif; ?>
        <a href="/persons?tab=<?= $person['is_deleted'] ? 'deleted' : 'active' ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<?php if ($person['is_deleted']): ?>
<div class="alert alert-danger">
    <h5><i class="bi bi-trash"></i> This person has been deleted</h5>
    <p class="mb-1"><strong>Deleted by:</strong> <?= htmlspecialchars($person['deleted_by']) ?></p>
    <p class="mb-0"><strong>Deleted on:</strong> <?= date('F d, Y g:i A', strtotime($person['deleted_at'])) ?></p>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Profile Photo</h5>
            </div>
            <div class="card-body text-center">
                <?php if (!empty($person['photo_path'])): ?>
                    <img src="/<?= htmlspecialchars($person['photo_path']) ?>" alt="Profile Photo" class="img-fluid rounded" style="max-width: 250px; max-height: 250px;">
                <?php else: ?>
                    <div class="bg-light rounded p-5">
                        <i class="bi bi-person-circle text-secondary" style="font-size: 5rem;"></i>
                        <p class="text-muted mt-2">No photo uploaded</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5>Record Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="50%">Created By:</th>
                        <td><?= htmlspecialchars($person['created_by'] ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <th>Created On:</th>
                        <td><?= $person['created_at'] ? date('M d, Y', strtotime($person['created_at'])) : 'N/A' ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Personal Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Full Name:</th>
                        <td><?= htmlspecialchars($person['first_name'] . ' ' . ($person['middle_name'] ?? '') . ' ' . $person['last_name'] . ($person['suffix'] ? ' ' . $person['suffix'] : '')) ?></td>
                    </tr>
                    <tr>
                        <th>Birthdate:</th>
                        <td><?= $person['birthdate'] ? date('F d, Y', strtotime($person['birthdate'])) : 'N/A' ?></td>
                    </tr>
                    <tr>
                        <th>Gender:</th>
                        <td><?= htmlspecialchars($person['gender']) ?></td>
                    </tr>
                    <tr>
                        <th>Contact Number:</th>
                        <td><?= htmlspecialchars($person['contact_number'] ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?= !empty($person['email']) ? htmlspecialchars($person['email']) : '<span class="text-muted">Not provided</span>' ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5>Address Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Barangay:</th>
                        <td><?= htmlspecialchars($person['barangay'] ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <th>Municipality:</th>
                        <td><?= htmlspecialchars($person['municipality'] ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <th>Province:</th>
                        <td><?= htmlspecialchars($person['province'] ?? 'N/A') ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Document History</h5>
        <a href="/documents/new?person_id=<?= $person['person_id'] ?>" class="btn btn-sm btn-success">
            <i class="bi bi-file-earmark-plus"></i> Generate Document
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($documents)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Document Type</th>
                            <th>Issued Date</th>
                            <th>Issued By</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documents as $doc): ?>
                            <tr>
                                <td><?= htmlspecialchars($doc['template_name']) ?></td>
                                <td><?= date('M d, Y', strtotime($doc['issued_on'])) ?></td>
                                <td><?= htmlspecialchars($doc['issued_by']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $doc['status'] == 'issued' ? 'success' : 'danger' ?>">
                                        <?= ucfirst($doc['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/documents/<?= $doc['doc_id'] ?>" class="btn btn-sm btn-info">View</a>
                                    <a href="/documents/<?= $doc['doc_id'] ?>/pdf" class="btn btn-sm btn-primary" target="_blank">
                                        <i class="bi bi-file-pdf"></i> PDF
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted">No documents issued for this person yet.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-trash"></i> Delete Person - Confirm with Passcode
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="deleteForm" method="POST" action="">
                <div class="modal-body">
                    <p class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Warning:</strong> This will mark the person as deleted. They will be moved to the Deleted Persons tab.
                    </p>
                    
                    <p>Are you sure you want to delete:</p>
                    <p class="fs-5"><strong id="deletePersonName"></strong></p>
                    
                    <div class="mb-3">
                        <label for="passcode" class="form-label">
                            Enter your passcode to confirm <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="deletePasscode" name="passcode" required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleDeletePasscode">
                                <i class="bi bi-eye" id="deletePasscodeIcon"></i>
                            </button>
                        </div>
                        <small class="text-muted">Your current user passcode is required for security.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Delete Person
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Show delete modal
function showDeleteModal(personId, personName) {
    document.getElementById('deletePersonName').textContent = personName;
    document.getElementById('deleteForm').action = '/persons/' + personId + '/delete';
    document.getElementById('deletePasscode').value = '';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Toggle passcode visibility
document.getElementById('toggleDeletePasscode')?.addEventListener('click', function() {
    const input = document.getElementById('deletePasscode');
    const icon = document.getElementById('deletePasscodeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
