<?php $pageTitle = 'Edit Person'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .person-edit-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .person-edit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .person-edit-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .person-edit-back-btn {
        border-radius: 999px;
        font-weight: 500;
        padding-inline: 16px;
    }

    .person-edit-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .person-edit-card .card-body {
        padding: 20px 22px;
    }

    .person-edit-page .form-control,
    .person-edit-page .form-select {
        border-radius: 12px;
    }

    .person-edit-page h5 {
        font-size: 1.05rem;
        font-weight: 600;
    }

    .person-edit-page .btn-primary,
    .person-edit-page .btn-secondary {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 18px;
    }

    @media (max-width: 768px) {
        .person-edit-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .person-edit-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white person-edit-page">

<div class="d-flex justify-content-between align-items-center mb-4 person-edit-header">
    <h1 class="person-edit-title">Edit Person</h1>
    <a href="/persons/<?= $person['person_id'] ?>" class="btn btn-outline-secondary person-edit-back-btn">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card person-edit-card">
    <div class="card-body">
        <form method="POST" action="/persons/<?= $person['person_id'] ?>/edit" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="first_name" class="form-label">First Name *</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" value="<?= htmlspecialchars($person['first_name']) ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" class="form-control" id="middle_name" name="middle_name" value="<?= htmlspecialchars($person['middle_name'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="last_name" class="form-label">Last Name *</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" value="<?= htmlspecialchars($person['last_name']) ?>" required>
                </div>
                <div class="col-md-1 mb-3">
                    <label for="suffix" class="form-label">Suffix</label>
                    <input type="text" class="form-control" id="suffix" name="suffix" value="<?= htmlspecialchars($person['suffix'] ?? '') ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="birthdate" class="form-label">Birthdate</label>
                    <input type="date" class="form-control" id="birthdate" name="birthdate" value="<?= $person['birthdate'] ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-select" id="gender" name="gender">
                        <option value="Male" <?= $person['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $person['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                        <option value="Other" <?= $person['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="text" class="form-control" id="contact_number" name="contact_number" value="<?= htmlspecialchars($person['contact_number'] ?? '') ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="email" class="form-label">Email (Optional)</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($person['email'] ?? '') ?>">
                    <small class="text-muted">For document notifications</small>
                </div>
            </div>

            <h5 class="mt-4 mb-3">Profile Photo</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?php if (!empty($person['photo_path'])): ?>
                        <div class="mb-2">
                            <p class="form-label">Current Photo:</p>
                            <img src="/<?= htmlspecialchars($person['photo_path']) ?>" alt="Current Photo" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                        </div>
                    <?php endif; ?>
                    <label for="photo" class="form-label">Upload New Photo (Optional)</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                    <small class="text-muted">Upload a new photo to replace the current one</small>
                </div>
            </div>

            <h5 class="mt-4 mb-3">Address Information</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="barangay" class="form-label">Barangay</label>
                    <input type="text" class="form-control" id="barangay" name="barangay" value="<?= htmlspecialchars($person['barangay'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="municipality" class="form-label">Municipality</label>
                    <input type="text" class="form-control" id="municipality" name="municipality" value="<?= htmlspecialchars($person['municipality'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="province" class="form-label">Province</label>
                    <input type="text" class="form-control" id="province" name="province" value="<?= htmlspecialchars($person['province'] ?? '') ?>">
                </div>
            </div>

            <h5 class="mt-4 mb-3">ID Information (Optional)</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="valid_id_type" class="form-label">Valid ID Type</label>
                    <input type="text" class="form-control" id="valid_id_type" name="valid_id_type" value="<?= htmlspecialchars($person['valid_id_type'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="valid_id_number" class="form-label">ID Number</label>
                    <input type="text" class="form-control" id="valid_id_number" name="valid_id_number" value="<?= htmlspecialchars($person['valid_id_number'] ?? '') ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Person
            </button>
            <a href="/persons/<?= $person['person_id'] ?>" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

