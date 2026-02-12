<?php $pageTitle = 'Create Appointment'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .appointment-form-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .appointment-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .appointment-form-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .appointment-back-btn {
        border-radius: 999px;
        font-weight: 500;
        padding-inline: 16px;
    }

    .appointment-form-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .appointment-form-card .card-body {
        padding: 20px 22px;
    }

    .appointment-form-page .form-control,
    .appointment-form-page .form-select {
        border-radius: 12px;
    }

    .appointment-form-page .btn-primary,
    .appointment-form-page .btn-secondary,
    .appointment-form-page .btn-outline-secondary {
        border-radius: 999px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .appointment-form-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .appointment-form-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white appointment-form-page">

<div class="d-flex justify-content-between align-items-center mb-4 appointment-form-header">
    <h1 class="appointment-form-title">Create New Appointment</h1>
    <a href="/appointments" class="btn btn-outline-secondary appointment-back-btn">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card appointment-form-card">
    <div class="card-body">
        <form method="POST" action="/appointments/create">
            <div class="mb-3">
                <label for="title" class="form-label">Title *</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">
                    Persons (Optional)
                    <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="togglePersonSearch()">
                        <i class="bi bi-search"></i> Search
                    </button>
                </label>
                
                <!-- Search box for persons -->
                <input type="text" class="form-control mb-2" id="personSearch" placeholder="Search persons by name..." style="display: none;">
                
                <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto;">
                    <?php if (empty($persons)): ?>
                        <p class="text-muted text-center mb-0">No persons available</p>
                    <?php else: ?>
                        <?php foreach ($persons as $person): ?>
                            <div class="form-check person-item">
                                <input class="form-check-input" type="checkbox" name="person_ids[]" value="<?= $person['person_id'] ?>" id="person_<?= $person['person_id'] ?>">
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
                
                <!-- Search box for staff -->
                <input type="text" class="form-control mb-2" id="staffSearch" placeholder="Search staff by name..." style="display: none;">
                
                <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto;">
                    <?php if (empty($users)): ?>
                        <p class="text-muted text-center mb-0">No staff available</p>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <div class="form-check staff-item">
                                <input class="form-check-input" type="checkbox" name="staff_ids[]" value="<?= $user['id'] ?>" id="staff_<?= $user['id'] ?>">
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
                    <i class="bi bi-envelope"></i> Selected staff will receive email notifications if Google Calendar sync is enabled
                </small>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_datetime" class="form-label">Start Date & Time *</label>
                    <input type="datetime-local" class="form-control" id="start_datetime" name="start_datetime" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="end_datetime" class="form-label">End Date & Time *</label>
                    <input type="datetime-local" class="form-control" id="end_datetime" name="end_datetime" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="location" class="form-label">Location</label>
                <input type="text" class="form-control" id="location" name="location" placeholder="e.g., Barangay Hall">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter appointment details..."></textarea>
            </div>

            <hr class="my-4">

            <div class="mb-3">
                <div class="card bg-light">
                    <div class="card-body">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="syncGoogleCalendar" name="sync_google_calendar" value="1" checked>
                            <label class="form-check-label" for="syncGoogleCalendar">
                                <strong><i class="bi bi-calendar-check"></i> Sync with Google Calendar</strong>
                            </label>
                        </div>
                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-info-circle"></i> 
                            When enabled, this appointment will be added to Google Calendar, and email invitations with calendar events will be sent to all assigned staff and persons with emails.
                            <br>You can also sync manually later from the appointment details page.
                        </small>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save"></i> Create Appointment
            </button>
            <a href="/appointments" class="btn btn-secondary btn-lg">Cancel</a>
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
