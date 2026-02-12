<?php $pageTitle = 'Add Person'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .person-form-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .person-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .person-form-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .person-back-btn {
        border-radius: 999px;
        font-weight: 500;
        padding-inline: 16px;
    }

    .person-form-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .person-form-card .card-body {
        padding: 20px 22px;
    }

    .person-form-page .form-control,
    .person-form-page .form-select {
        border-radius: 12px;
    }

    .person-form-page h5 {
        font-size: 1.05rem;
        font-weight: 600;
    }

    .person-form-page .btn-primary,
    .person-form-page .btn-secondary {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 18px;
    }

    .person-form-page #duplicateWarning {
        border-radius: 16px;
    }

    @media (max-width: 768px) {
        .person-form-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .person-form-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white person-form-page">

<div class="d-flex justify-content-between align-items-center mb-4 person-form-header">
    <h1 class="person-form-title">Add New Person</h1>
    <a href="/persons" class="btn btn-outline-secondary person-back-btn">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="consent-notice">
    <h5><i class="bi bi-info-circle"></i> Privacy Notice & Consent</h5>
    <p>This system stores personal information (name, address, ID references) for the sole purpose of processing barangay documents and scheduling appointments. Records are stored locally on this device.</p>
    <p class="mb-0"><strong>By checking the consent box below, the person consents to this data being stored locally.</strong></p>
</div>

<?php if (isset($_SESSION['duplicates']) && !empty($_SESSION['duplicates'])): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <h5><i class="bi bi-exclamation-triangle"></i> Possible Duplicate Found</h5>
        <p>The following person(s) with similar information already exist:</p>
        <ul>
            <?php foreach ($_SESSION['duplicates'] as $dup): ?>
                <li>
                    <a href="/persons/<?= $dup['person_id'] ?>" target="_blank">
                        <?= htmlspecialchars($dup['first_name'] . ' ' . ($dup['middle_name'] ?? '') . ' ' . $dup['last_name']) ?>
                        (Birthdate: <?= date('F d, Y', strtotime($dup['birthdate'])) ?>)
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="mb-0"><strong>Please verify this is not a duplicate before proceeding.</strong></p>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['duplicates']); ?>
<?php endif; ?>

<div id="duplicateWarning" class="alert alert-warning" style="display: none;">
    <h5><i class="bi bi-exclamation-triangle"></i> Possible Duplicate Detected</h5>
    <p id="duplicateMessage"></p>
</div>

<div class="card person-form-card">
    <div class="card-body">
        <form method="POST" action="/persons/create" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="first_name" class="form-label">First Name *</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" class="form-control" id="middle_name" name="middle_name">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="last_name" class="form-label">Last Name *</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" required>
                </div>
                <div class="col-md-1 mb-3">
                    <label for="suffix" class="form-label">Suffix</label>
                    <input type="text" class="form-control" id="suffix" name="suffix" placeholder="Jr., Sr.">
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="birthdate" class="form-label">Birthdate</label>
                    <input type="date" class="form-control" id="birthdate" name="birthdate">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-select" id="gender" name="gender">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="text" class="form-control" id="contact_number" name="contact_number">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="email" class="form-label">Email (Optional)</label>
                    <input type="email" class="form-control" id="email" name="email">
                    <small class="text-muted">For document notifications</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="photo" class="form-label">Profile Photo (Optional)</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                    <small class="text-muted">Upload a profile photo if required for documents</small>
                </div>
            </div>

            <h5 class="mt-4 mb-3">Address Information</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="barangay" class="form-label">Barangay</label>
                    <input type="text" class="form-control" id="barangay" name="barangay">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="municipality" class="form-label">Municipality</label>
                    <input type="text" class="form-control" id="municipality" name="municipality">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="province" class="form-label">Province</label>
                    <input type="text" class="form-control" id="province" name="province">
                </div>
            </div>

            <h5 class="mt-4 mb-3">ID Information (Optional)</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="valid_id_type" class="form-label">Valid ID Type</label>
                    <input type="text" class="form-control" id="valid_id_type" name="valid_id_type" placeholder="e.g., National ID, Driver's License">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="valid_id_number" class="form-label">ID Number</label>
                    <input type="text" class="form-control" id="valid_id_number" name="valid_id_number">
                    <small class="text-muted">ID numbers are stored securely and not printed by default.</small>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="consent_given" name="consent_given" value="1" required>
                    <label class="form-check-label" for="consent_given">
                        <strong>I confirm that the person has given consent for their data to be stored locally.</strong>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                <i class="bi bi-save"></i> Save Person
            </button>
            <a href="/persons" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

</div>

<script>
// Enable/disable submit button based on consent checkbox
document.getElementById('consent_given').addEventListener('change', function() {
    document.getElementById('submitBtn').disabled = !this.checked;
});

// Check for duplicates when name and birthdate are filled
function checkDuplicates() {
    const firstName = document.getElementById('first_name').value;
    const lastName = document.getElementById('last_name').value;
    const birthdate = document.getElementById('birthdate').value;
    
    if (firstName && lastName && birthdate) {
        fetch(`/persons/check-duplicate?first_name=${encodeURIComponent(firstName)}&last_name=${encodeURIComponent(lastName)}&birthdate=${encodeURIComponent(birthdate)}`)
            .then(response => response.json())
            .then(data => {
                const warning = document.getElementById('duplicateWarning');
                if (data.duplicates && data.duplicates.length > 0) {
                    let message = 'The following person(s) with similar information already exist:<ul>';
                    data.duplicates.forEach(dup => {
                        message += `<li><a href="/persons/${dup.person_id}" target="_blank">${dup.first_name} ${dup.middle_name || ''} ${dup.last_name} (Birthdate: ${new Date(dup.birthdate).toLocaleDateString()})</a></li>`;
                    });
                    message += '</ul><strong>Please verify this is not a duplicate before proceeding.</strong>';
                    document.getElementById('duplicateMessage').innerHTML = message;
                    warning.style.display = 'block';
                } else {
                    warning.style.display = 'none';
                }
            })
            .catch(error => console.error('Error checking duplicates:', error));
    }
}

// Add event listeners for duplicate checking
document.getElementById('first_name').addEventListener('blur', checkDuplicates);
document.getElementById('last_name').addEventListener('blur', checkDuplicates);
document.getElementById('birthdate').addEventListener('change', checkDuplicates);
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
