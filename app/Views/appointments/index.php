<?php $pageTitle = 'Appointments'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="inner-white">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Appointments</h1>
    <div>
        <a href="/appointments/calendar" class="btn btn-info">
            <i class="bi bi-calendar3"></i> Calendar View
        </a>
        <a href="/appointments/create" class="btn btn-primary">
            <i class="bi bi-calendar-plus"></i> Create Appointment
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($appointments)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Person</th>
                            <th>Date & Time</th>
                            <th>Location</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appt): ?>
                            <tr>
                                <td><?= $appt['appt_id'] ?></td>
                                <td><?= htmlspecialchars($appt['title']) ?></td>
                                <td>
                                    <?php if ($appt['person_id']): ?>
                                        <a href="/persons/<?= $appt['person_id'] ?>">
                                            <?= htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']) ?>
                                        </a>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M d, Y g:i A', strtotime($appt['start_datetime'])) ?></td>
                                <td><?= htmlspecialchars($appt['location'] ?? 'N/A') ?></td>
                                <td>
                                    <a href="/appointments/<?= $appt['appt_id'] ?>" class="btn btn-sm btn-info">View</a>
                                    <a href="/appointments/<?= $appt['appt_id'] ?>/edit" class="btn btn-sm btn-warning">Edit</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-center">No appointments scheduled. <a href="/appointments/create">Create your first appointment.</a></p>
        <?php endif; ?>
    </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

