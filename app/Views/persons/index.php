<?php $pageTitle = 'Persons'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .persons-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .persons-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .persons-page-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .add-person-btn {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 20px;
    }

    .persons-page .nav-tabs {
        border-bottom: none;
        margin-bottom: 12px;
        gap: 6px;
    }

    .persons-page .nav-tabs .nav-link {
        border: none;
        border-radius: 999px;
        padding: 8px 16px;
        color: #64748b;
        background-color: transparent;
    }

    .persons-page .nav-tabs .nav-link.active {
        background-color: #2563eb;
        color: #ffffff;
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.35);
    }

    .persons-page .nav-tabs .badge {
        margin-left: 6px;
    }

    .persons-page .filter-card,
    .persons-page .data-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .persons-page .filter-card .card-body {
        padding: 14px 18px;
        border-radius: 18px;
    }

    .persons-page .data-card .card-body {
        padding: 16px 20px;
    }

    .persons-page table thead {
        background-color: rgba(248, 250, 252, 0.95);
        border-bottom: 1px solid rgba(148, 163, 184, 0.4);
    }

    .persons-page table th {
        font-size: 0.9rem;
        font-weight: 600;
        color: #475569;
    }

    .persons-page table tbody tr:hover {
        background-color: rgba(59, 130, 246, 0.05);
    }

    .persons-page .filter-card .form-label {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #6b7280;
        margin-bottom: 4px;
    }

    .persons-page .filter-card .form-control,
    .persons-page .filter-card .form-select {
        border-radius: 999px;
        font-size: 0.9rem;
    }

    .persons-page .filter-card .btn {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 16px;
    }

    .persons-page .data-card .btn-sm {
        border-radius: 999px;
        padding: 4px 12px;
        font-weight: 500;
    }

    .persons-page-total {
        font-size: 0.85rem;
        color: #6b7280;
    }

    @media (max-width: 768px) {
        .persons-page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .persons-page-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white persons-page">

<div class="persons-page-header">
    <h1 class="persons-page-title">Persons</h1>
    <a href="/persons/create" class="btn btn-primary add-person-btn">
        <i class="bi bi-person-plus"></i> Add Person
    </a>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item">
        <a class="nav-link <?= ($tab ?? 'active') === 'active' ? 'active' : '' ?>" href="/persons?tab=active">
            <i class="bi bi-people"></i> Active Persons
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= ($tab ?? 'active') === 'deleted' ? 'active' : '' ?>" href="/persons?tab=deleted">
            <i class="bi bi-trash"></i> Deleted Persons
            <?php 
            $deletedCount = $tab === 'deleted' ? $totalCount : 0;
            if ($tab !== 'deleted') {
                $db = \App\Core\Database::getInstance();
                $deletedCount = $db->fetchOne("SELECT COUNT(*) as count FROM persons WHERE is_deleted = 1")['count'] ?? 0;
            }
            ?>
            <?php if ($deletedCount > 0): ?>
                <span class="badge bg-danger"><?= $deletedCount ?></span>
            <?php endif; ?>
        </a>
    </li>
</ul>

<!-- Filters -->
<div class="card mb-4 filter-card">
    <div class="card-body">
        <form method="GET" action="/persons" class="row g-3">
            <input type="hidden" name="tab" value="<?= htmlspecialchars($tab ?? 'active') ?>">
            
            <div class="col-md-3">
                <label class="form-label">Search Name</label>
                <input type="text" class="form-control" name="search" placeholder="First or last name..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Address</label>
                <input type="text" class="form-control" name="address" placeholder="Barangay, Municipality, Province..." value="<?= htmlspecialchars($_GET['address'] ?? '') ?>">
            </div>
            
            <?php if (($tab ?? 'active') === 'active'): ?>
            <div class="col-md-3">
                <label class="form-label">Created By</label>
                <select class="form-select" name="created_by">
                    <option value="">All Users</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>" 
                                <?= ($_GET['created_by'] ?? '') == ($user['first_name'] . ' ' . $user['last_name']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php else: ?>
            <div class="col-md-3">
                <label class="form-label">Deleted By</label>
                <select class="form-select" name="deleted_by">
                    <option value="">All Users</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>" 
                                <?= ($_GET['deleted_by'] ?? '') == ($user['first_name'] . ' ' . $user['last_name']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel"></i> Apply Filters
                </button>
                <a href="/persons?tab=<?= htmlspecialchars($tab ?? 'active') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Clear
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card data-card">
    <div class="card-body">
        <?php if (!empty($persons)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 60px;">Photo</th>
                            <th>Name</th>
                            <th>Birthdate</th>
                            <th>Address</th>
                            <th>Contact</th>
                            <?php if (($tab ?? 'active') === 'deleted'): ?>
                            <th>Deleted By</th>
                            <th>Deleted At</th>
                            <?php endif; ?>
                            <th style="width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($persons as $person): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($person['photo_path'])): ?>
                                        <img src="/<?= htmlspecialchars($person['photo_path']) ?>" alt="Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person text-white"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/persons/<?= $person['person_id'] ?>">
                                        <?= htmlspecialchars($person['first_name'] . ' ' . ($person['middle_name'] ? substr($person['middle_name'], 0, 1) . '. ' : '') . $person['last_name'] . ($person['suffix'] ? ' ' . $person['suffix'] : '')) ?>
                                    </a>
                                </td>
                                <td><?= $person['birthdate'] ? date('M d, Y', strtotime($person['birthdate'])) : 'N/A' ?></td>
                                <td><?= htmlspecialchars($person['barangay'] . ', ' . $person['municipality']) ?></td>
                                <td><?= htmlspecialchars($person['contact_number'] ?? 'N/A') ?></td>
                                <?php if (($tab ?? 'active') === 'deleted'): ?>
                                <td><?= htmlspecialchars($person['deleted_by'] ?? 'N/A') ?></td>
                                <td><?= $person['deleted_at'] ? date('M d, Y g:i A', strtotime($person['deleted_at'])) : 'N/A' ?></td>
                                <?php endif; ?>
                                <td>
                                    <a href="/persons/<?= $person['person_id'] ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <?php if (($tab ?? 'active') === 'active'): ?>
                                    <a href="/persons/<?= $person['person_id'] ?>/edit" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="showDeleteModal(<?= $person['person_id'] ?>, '<?= htmlspecialchars($person['first_name'] . ' ' . $person['last_name']) ?>')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                    <?php else: ?>
                                    <form method="POST" action="/persons/<?= $person['person_id'] ?>/restore" class="d-inline">
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Restore this person?');">
                                            <i class="bi bi-arrow-counterclockwise"></i> Restore
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php 
                        // Build query string for pagination
                        $queryParams = [];
                        if (!empty($_GET['tab'])) $queryParams[] = 'tab=' . urlencode($_GET['tab']);
                        if (!empty($_GET['search'])) $queryParams[] = 'search=' . urlencode($_GET['search']);
                        if (!empty($_GET['address'])) $queryParams[] = 'address=' . urlencode($_GET['address']);
                        if (!empty($_GET['created_by'])) $queryParams[] = 'created_by=' . urlencode($_GET['created_by']);
                        if (!empty($_GET['deleted_by'])) $queryParams[] = 'deleted_by=' . urlencode($_GET['deleted_by']);
                        $queryString = !empty($queryParams) ? '&' . implode('&', $queryParams) : '';
                        ?>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="/persons?page=<?= $i ?><?= $queryString ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <p class="text-muted text-center">
                <?php if (($tab ?? 'active') === 'active'): ?>
                    No persons found. <a href="/persons/create">Add your first person.</a>
                <?php else: ?>
                    No deleted persons found.
                <?php endif; ?>
            </p>
        <?php endif; ?>
    </div>
        </div>
    </div>

<p class="persons-page-total mt-3">
    Total: <?= $totalCount ?> <?= ($tab ?? 'active') === 'deleted' ? 'deleted' : 'active' ?> person(s)
</p>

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

