<?php $pageTitle = 'Edit Appointment'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .appointment-edit-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .appointment-edit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .appointment-edit-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .appointment-edit-back-btn {
        border-radius: 999px;
        font-weight: 500;
        padding-inline: 16px;
    }

    .appointment-edit-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .appointment-edit-card .card-body {
        padding: 20px 22px;
    }

    .appointment-edit-page .form-control,
    .appointment-edit-page .form-select {
        border-radius: 12px;
    }

    .appointment-edit-page .btn-primary,
    .appointment-edit-page .btn-secondary,
    .appointment-edit-page .btn-outline-secondary {
        border-radius: 999px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .appointment-edit-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .appointment-edit-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white appointment-edit-page">

<div class="d-flex justify-content-between align-items-center mb-4 appointment-edit-header">
    <h1 class="appointment-edit-title">Edit Appointment</h1>
    <a href="/appointments/<?= $appointment['appt_id'] ?>" class="btn btn-outline-secondary appointment-edit-back-btn">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card appointment-edit-card">
    <div class="card-body">
        <?php 
        // Get selected person IDs and staff IDs
        $selectedPersonIds = !empty($appointment['persons']) ? array_column($appointment['persons'], 'person_id') : [];
        $selectedStaffIds = !empty($appointment['staff']) ? array_column($appointment['staff'], 'id') : [];
        ?>
        
        <form method="POST" action="/appointments/<?= $appointment['appt_id'] ?>/edit">
            <div class="mb-3">
                <label for="title" class="form-label">Title *</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($appointment['title']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">
                    Persons (Optional)
                    <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="togglePersonSearch()">
                        <i class="bi bi-search"></i> Search
                    </button>
                </label>
                
                <input type="text" class="form-control mb-2" id="personSearch" placeholder="Search persons by name..." style="display: none;">
                
                <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto;">
                    <?php if (empty($persons)): ?>
                        <p class="text-muted text-center mb-0">No persons available</p>
                    <?php else: ?>
                        <?php foreach ($persons as $person): ?>
                            <div class="form-check person-item">
                                <input class="form-check-input" type="checkbox" name="person_ids[]" value="<?= $person['person_id'] ?>" id="person_<?= $person['person_id'] ?>" <?= in_array($person['person_id'], $selectedPersonIds) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="person_<?= $person['person_id'] ?>">
                                    <strong><?= htmlspecialchars($person['first_name'] . ' ' . $person['last_name']) ?></strong>
                                    <?php if (!empty($person['email'])): ?>
                                        <br><small class="text-muted"><i class="bi bi-envelope"></i> <?= htmlspecialchars($person['email']) ?></small>
                                    <?php endif; ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <small class="form-text text-muted">
                    <i class="bi bi-info-circle"></i> Person emails will be included in Google Calendar event for contact purposes
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">
                    Assigned Staff (Optional)
                    <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="toggleStaffSearch()">
                        <i class="bi bi-search"></i> Search
                    </button>
                </label>
                
                <input type="text" class="form-control mb-2" id="staffSearch" placeholder="Search staff by name..." style="display: none;">
                
                <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto;">
                    <?php if (empty($users)): ?>
                        <p class="text-muted text-center mb-0">No staff available</p>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <div class="form-check staff-item">
                                <input class="form-check-input" type="checkbox" name="staff_ids[]" value="<?= $user['id'] ?>" id="staff_<?= $user['id'] ?>" <?= in_array($user['id'], $selectedStaffIds) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="staff_<?= $user['id'] ?>">
                                    <strong><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></strong>
                                    <?php if (!empty($user['email'])): ?>
                                        <br><small class="text-muted"><i class="bi bi-envelope"></i> <?= htmlspecialchars($user['email']) ?></small>
                                    <?php endif; ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <small class="form-text text-muted">
                    <i class="bi bi-envelope"></i> Newly added staff will receive email notifications if synced with Google Calendar
                </small>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_datetime" class="form-label">Start Date & Time *</label>
                    <input type="datetime-local" class="form-control" id="start_datetime" name="start_datetime" value="<?= date('Y-m-d\TH:i', strtotime($appointment['start_datetime'])) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="end_datetime" class="form-label">End Date & Time *</label>
                    <input type="datetime-local" class="form-control" id="end_datetime" name="end_datetime" value="<?= date('Y-m-d\TH:i', strtotime($appointment['end_datetime'])) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="location" class="form-label">Location</label>
                <input type="text" class="form-control" id="location" name="location" value="<?= htmlspecialchars($appointment['location'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter appointment details..."><?= htmlspecialchars($appointment['description'] ?? '') ?></textarea>
            </div>

            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> 
                <strong>Note:</strong> Changes will update the Google Calendar event and notify any newly added staff members.
            </div>

            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save"></i> Update Appointment
            </button>
            <a href="/appointments/<?= $appointment['appt_id'] ?>" class="btn btn-secondary btn-lg">Cancel</a>
        </form>
    </div>
</div>

</div>

<script>
// Search functionality for persons
function togglePersonSearch() {
    const searchBox = document.getElementById('personSearch');
    searchBox.style.display = searchBox.style.display === 'none' ? 'block' : 'none';
    if (searchBox.style.display === 'block') {
        searchBox.focus();
    }
}

document.getElementById('personSearch')?.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const items = document.querySelectorAll('.person-item');
    
    items.forEach(item => {
        const label = item.querySelector('label').textContent.toLowerCase();
        if (label.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
});

// Search functionality for staff
function toggleStaffSearch() {
    const searchBox = document.getElementById('staffSearch');
    searchBox.style.display = searchBox.style.display === 'none' ? 'block' : 'none';
    if (searchBox.style.display === 'block') {
        searchBox.focus();
    }
}

document.getElementById('staffSearch')?.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const items = document.querySelectorAll('.staff-item');
    
    items.forEach(item => {
        const label = item.querySelector('label').textContent.toLowerCase();
        if (label.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
