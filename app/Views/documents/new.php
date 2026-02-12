<?php $pageTitle = 'Generate Document'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .document-form-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .document-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .document-form-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .document-back-btn {
        border-radius: 999px;
        font-weight: 500;
        padding-inline: 16px;
    }

    .document-form-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .document-form-card .card-body {
        padding: 20px 22px;
    }

    .document-form-page .form-control,
    .document-form-page .form-select {
        border-radius: 12px;
    }

    .document-form-page h5 {
        font-size: 1.05rem;
        font-weight: 600;
    }

    .document-form-page .btn-primary,
    .document-form-page .btn-secondary {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 18px;
    }

    @media (max-width: 768px) {
        .document-form-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .document-form-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white document-form-page">

<div class="d-flex justify-content-between align-items-center mb-4 document-form-header">
    <h1 class="document-form-title">Generate New Document</h1>
    <a href="/documents" class="btn btn-outline-secondary document-back-btn">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card document-form-card">
    <div class="card-body">
        <form method="POST" action="/documents/preview">
            <div class="mb-4">
                <label for="template_id" class="form-label">Document Template *</label>
                <select class="form-select" id="template_id" name="template_id" required>
                    <option value="">-- Select a template --</option>
                    <?php foreach ($templates as $template): ?>
                        <option value="<?= $template['template_id'] ?>" <?= (!empty($_GET['template_id']) && $_GET['template_id'] == $template['template_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($template['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Choose the type of document you want to generate.</small>
            </div>

            <div class="mb-4">
                <label for="person_id" class="form-label">Person (Optional)</label>
                <select class="form-select" id="person_id" name="person_id">
                    <option value="">-- Select a person or enter manually --</option>
                    <?php foreach ($persons as $person): ?>
                        <option value="<?= $person['person_id'] ?>" <?= (!empty($_GET['person_id']) && $_GET['person_id'] == $person['person_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($person['first_name'] . ' ' . $person['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Select an existing person to auto-fill their information, or leave blank to enter manually.</small>
            </div>

            <h5 class="mt-4 mb-3">Document Details</h5>
            <p class="text-muted">Fill in the details for this document. Fields marked with * are typically required.</p>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" value="<?= isset($selectedPerson) ? htmlspecialchars($selectedPerson['first_name']) : '' ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" class="form-control" id="middle_name" name="middle_name" value="<?= isset($selectedPerson) ? htmlspecialchars($selectedPerson['middle_name'] ?? '') : '' ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" value="<?= isset($selectedPerson) ? htmlspecialchars($selectedPerson['last_name']) : '' ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-2 mb-3">
                    <label for="suffix" class="form-label">Suffix</label>
                    <input type="text" class="form-control" id="suffix" name="suffix" value="<?= isset($selectedPerson) ? htmlspecialchars($selectedPerson['suffix'] ?? '') : '' ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <input type="text" class="form-control" id="gender" name="gender" value="<?= isset($selectedPerson) ? htmlspecialchars($selectedPerson['gender'] ?? 'Male') : 'Male' ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="birthdate" class="form-label">Birthdate</label>
                    <input type="text" class="form-control" id="birthdate" name="birthdate" placeholder="January 1, 1990" value="<?= isset($selectedPerson) && !empty($selectedPerson['birthdate']) ? htmlspecialchars(date('F d, Y', strtotime($selectedPerson['birthdate']))) : '' ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="barangay" class="form-label">Barangay</label>
                    <input type="text" class="form-control" id="barangay" name="barangay" value="<?= isset($selectedPerson) ? htmlspecialchars($selectedPerson['barangay'] ?? '') : '' ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="municipality" class="form-label">Municipality</label>
                    <input type="text" class="form-control" id="municipality" name="municipality" value="<?= isset($selectedPerson) ? htmlspecialchars($selectedPerson['municipality'] ?? '') : '' ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="province" class="form-label">Province</label>
                    <input type="text" class="form-control" id="province" name="province" value="<?= isset($selectedPerson) ? htmlspecialchars($selectedPerson['province'] ?? '') : '' ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="purpose" class="form-label">Purpose</label>
                    <input type="text" class="form-control" id="purpose" name="purpose" placeholder="e.g., Employment, School Enrollment">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="residence_since" class="form-label">Residence Since (if applicable)</label>
                    <input type="text" class="form-control" id="residence_since" name="residence_since" placeholder="e.g., 2010">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="issued_by" class="form-label">Issued By</label>
                    <input type="text" class="form-control" id="issued_by" name="issued_by" value="<?= htmlspecialchars($currentUserFullName) ?>" readonly>
                    <small class="text-muted">Automatically set to current user</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="issued_on" class="form-label">Issue Date</label>
                    <input type="text" class="form-control" id="issued_on" name="issued_on" value="<?= date('F d, Y') ?>">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-eye"></i> Preview Document
                </button>
                <a href="/documents" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

</div>

<script>
// Auto-populate fields when a person is selected
document.getElementById('person_id').addEventListener('change', function() {
    if (!this.value) return;
    
    // Preserve the selected template when reloading
    const templateId = document.getElementById('template_id').value;
    let url = '/documents/new?person_id=' + this.value;
    if (templateId) {
        url += '&template_id=' + templateId;
    }
    window.location.href = url;
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
