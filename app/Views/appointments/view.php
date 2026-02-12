<?php $pageTitle = 'Appointment Details'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .appointment-view-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .appointment-view-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .appointment-view-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .appointment-view-actions .btn {
        border-radius: 999px;
        font-weight: 500;
        padding-inline: 14px;
    }

    .appointment-view-page .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .appointment-view-page .card-header {
        border-bottom: 1px solid rgba(148, 163, 184, 0.35);
        background-color: rgba(248, 250, 252, 0.9);
    }

    .appointment-view-page .badge {
        border-radius: 999px;
        padding-inline: 10px;
    }

    .appointment-view-page .card.border-danger {
        border: 1px solid rgba(248, 113, 113, 0.7);
    }

    .appointment-view-page .card.border-danger .card-header {
        background-color: #dc2626;
        color: #ffffff;
    }

    .appointment-view-page .card.border-danger .card-header h5 {
        margin-bottom: 0;
    }

    .appointment-view-page .btn-sm {
        border-radius: 999px;
        padding-inline: 12px;
    }

    @media (max-width: 768px) {
        .appointment-view-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .appointment-view-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white appointment-view-page">

<div class="d-flex justify-content-between align-items-center mb-4 appointment-view-header">
    <h1 class="appointment-view-title">Appointment Details</h1>
    <div class="appointment-view-actions">
        <a href="/appointments/<?= $appointment['appt_id'] ?>/edit" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="/appointments" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5><?= htmlspecialchars($appointment['title']) ?></h5>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th width="30%">Persons:</th>
                <td>
                    <?php if (!empty($appointment['persons']) && count($appointment['persons']) > 0): ?>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($appointment['persons'] as $person): ?>
                                <div>
                                    <a href="/persons/<?= $person['person_id'] ?>" class="text-decoration-none">
                                        <i class="bi bi-person-circle"></i> 
                                        <?= htmlspecialchars($person['first_name'] . ' ' . $person['last_name']) ?>
                                    </a>
                                    <?php if (!empty($person['email'])): ?>
                                        <br><small class="text-muted ms-3">
                                            <i class="bi bi-envelope"></i> <?= htmlspecialchars($person['email']) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <span class="text-muted">No persons assigned</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>Assigned Staff:</th>
                <td>
                    <?php if (!empty($appointment['staff']) && count($appointment['staff']) > 0): ?>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($appointment['staff'] as $staff): ?>
                                <div>
                                    <i class="bi bi-person-badge"></i> 
                                    <?= htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']) ?>
                                    <?php if (!empty($staff['email'])): ?>
                                        <br><small class="text-muted ms-3">
                                            <i class="bi bi-envelope"></i> <?= htmlspecialchars($staff['email']) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <span class="text-muted">No staff assigned</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>Start:</th>
                <td>
                    <i class="bi bi-calendar-event"></i> 
                    <?= date('F d, Y g:i A', strtotime($appointment['start_datetime'])) ?>
                </td>
            </tr>
            <tr>
                <th>End:</th>
                <td>
                    <i class="bi bi-calendar-event"></i> 
                    <?= date('F d, Y g:i A', strtotime($appointment['end_datetime'])) ?>
                </td>
            </tr>
            <tr>
                <th>Duration:</th>
                <td>
                    <?php
                    $start = new DateTime($appointment['start_datetime']);
                    $end = new DateTime($appointment['end_datetime']);
                    $interval = $start->diff($end);
                    $duration = '';
                    if ($interval->h > 0) $duration .= $interval->h . ' hour' . ($interval->h > 1 ? 's' : '');
                    if ($interval->i > 0) $duration .= ($duration ? ' ' : '') . $interval->i . ' minute' . ($interval->i > 1 ? 's' : '');
                    echo $duration ?: 'Less than a minute';
                    ?>
                </td>
            </tr>
            <tr>
                <th>Location:</th>
                <td>
                    <?php if (!empty($appointment['location'])): ?>
                        <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($appointment['location']) ?>
                    <?php else: ?>
                        <span class="text-muted">Not specified</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>Description:</th>
                <td>
                    <?php if (!empty($appointment['description'])): ?>
                        <?= nl2br(htmlspecialchars($appointment['description'])) ?>
                    <?php else: ?>
                        <span class="text-muted">No description</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>Google Calendar:</th>
                <td>
                    <?php if (!empty($appointment['google_event_id'])): ?>
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle"></i> Synced to Google Calendar
                        </span>
                        <br><small class="text-muted mt-1">Event ID: <?= htmlspecialchars($appointment['google_event_id']) ?></small>
                    <?php else: ?>
                        <span class="badge bg-secondary">
                            <i class="bi bi-x-circle"></i> Not synced
                        </span>
                        <br>
                        <form method="POST" action="/appointments/<?= $appointment['appt_id'] ?>/sync-calendar" class="mt-2" onsubmit="return confirm('This will sync the appointment to Google Calendar and send email invitations to all assigned staff and persons. Continue?');">
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="bi bi-calendar-plus"></i> Sync to Google Calendar Now
                            </button>
                        </form>
                        <small class="text-muted d-block mt-1">
                            <i class="bi bi-info-circle"></i> This will add the appointment to Google Calendar and send email invitations to all assigned staff and persons with emails.
                        </small>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </div>
    </div>
</div>

<div class="card border-danger">
    <div class="card-header bg-danger text-white">
        <h5>Delete Appointment</h5>
    </div>
    <div class="card-body">
        <p>Deleting this appointment is permanent and cannot be undone.</p>
        <form method="POST" action="/appointments/<?= $appointment['appt_id'] ?>/delete" onsubmit="return confirm('Are you sure you want to delete this appointment?');">
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash"></i> Delete Appointment
            </button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
