<?php $pageTitle = 'Dashboard'; ?>
<?php include __DIR__ . '/layouts/header.php'; ?>

<style>
    .dashboard-page {
        display: block;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    .dashboard-title {
        font-size: 1.9rem;
        font-weight: 600;
        letter-spacing: 0.02em;
    }

    .dashboard-date-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 999px;
        background-color: rgba(255, 255, 255, 0.88);
        color: #1f2937;
        font-size: 0.9rem;
    }

    .dashboard-date-pill i {
        font-size: 1rem;
        color: #2563eb;
    }

    .stat-row {
        margin-bottom: 24px;
    }

    .stat-card {
        border: none;
        border-radius: 22px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.18);
        color: #ffffff;
        background-color: #2563eb;
    }

    .stat-card .card-body {
        padding: 20px 22px;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.95;
    }

    .stat-value {
        font-size: 2.6rem;
        font-weight: 600;
        margin: 0;
    }

    .stat-documents {
        background: linear-gradient(135deg, #2563eb, #38bdf8);
    }

    .stat-appointments {
        background: linear-gradient(135deg, #0ea5e9, #22c55e);
    }

    .section-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .section-card .card-header {
        background-color: transparent;
        border-bottom: 1px solid rgba(148, 163, 184, 0.35);
    }

    .section-card .card-header h5 {
        font-size: 1rem;
        font-weight: 600;
        margin: 0;
    }

    .quick-actions .btn {
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .quick-actions .btn + .btn {
        margin-top: 8px;
    }

    .recent-documents .list-group-item {
        border: none;
        padding-left: 0;
        padding-right: 0;
    }

    .privacy-card,
    .updates-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .privacy-card .card-header,
    .updates-card .card-header {
        background-color: transparent;
        border-bottom: 1px solid rgba(148, 163, 184, 0.35);
    }

    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .dashboard-title {
            font-size: 1.6rem;
        }
    }
</style>

<div class="inner-white dashboard-page">

<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title">Dashboard</h1>
    </div>
    <div class="dashboard-date-pill">
        <i class="bi bi-calendar-day"></i> <span><?= date('F d, Y') ?></span>
    </div>
</div>

<!-- Today's Statistics -->
<div class="row stat-row">
    <div class="col-md-6 mb-3 mb-md-0">
        <div class="card stat-card stat-documents text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="stat-label mb-1">Documents Issued Today</h5>
                        <p class="stat-value"><?= $stats['documents_today'] ?? 0 ?></p>
                    </div>
                    <div>
                        <i class="bi bi-file-earmark-text" style="font-size: 2.6rem; opacity: 0.9;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card stat-appointments text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="stat-label mb-1">Appointments Today</h5>
                        <p class="stat-value"><?= $stats['appointments_today'] ?? 0 ?></p>
                    </div>
                    <div>
                        <i class="bi bi-calendar-event" style="font-size: 2.6rem; opacity: 0.9;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Appointments Calendar -->
    <div class="col-md-6">
        <div class="card section-card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-calendar3 me-2"></i> Upcoming Appointments</h5>
                <small class="text-muted">
                    <i class="bi bi-arrow-clockwise" id="refreshIcon"></i> 
                    <span id="lastUpdated">Just now</span>
                </small>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;" id="appointmentsContainer">
                <?php if (!empty($upcoming_appointments)): ?>
                    <?php 
                    $currentMonth = '';
                    foreach ($upcoming_appointments as $apt): 
                        $aptDate = date('F Y', strtotime($apt['start_datetime']));
                        if ($aptDate !== $currentMonth):
                            $currentMonth = $aptDate;
                    ?>
                        <h6 class="text-primary mt-3 mb-2"><?= $aptDate ?></h6>
                    <?php endif; ?>
                    <div class="border-start border-3 border-primary ps-3 pb-3 mb-2">
                        <div class="d-flex justify-content-between">
                            <strong><?= date('M d, D', strtotime($apt['start_datetime'])) ?></strong>
                            <span class="badge bg-info"><?= date('g:i A', strtotime($apt['start_datetime'])) ?></span>
                        </div>
                        <div><?= htmlspecialchars($apt['title']) ?></div>
                        <?php if (!empty($apt['location'])): ?>
                            <small class="text-muted">
                                <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($apt['location']) ?>
                            </small>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-4">
                        <i class="bi bi-calendar-x" style="font-size: 2rem;"></i><br>
                        No upcoming appointments
                    </p>
                <?php endif; ?>
                
                <div class="text-center mt-3">
                    <a href="/appointments" class="btn btn-sm btn-outline-primary">View All Appointments</a>
                </div>
            </div>
        </div>
        
        <script>
        // Auto-refresh appointments every 60 seconds
        let lastUpdate = new Date();
        
        function updateTimestamp() {
            const now = new Date();
            const diff = Math.floor((now - lastUpdate) / 1000);
            const elem = document.getElementById('lastUpdated');
            
            if (diff < 60) {
                elem.textContent = 'Just now';
            } else if (diff < 3600) {
                const mins = Math.floor(diff / 60);
                elem.textContent = mins + ' min' + (mins > 1 ? 's' : '') + ' ago';
            } else {
                const hours = Math.floor(diff / 3600);
                elem.textContent = hours + ' hour' + (hours > 1 ? 's' : '') + ' ago';
            }
        }
        
        function refreshAppointments() {
            const icon = document.getElementById('refreshIcon');
            icon.classList.add('rotate');
            
            fetch('/dashboard/api/appointments')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('appointmentsContainer').innerHTML = data.html;
                        lastUpdate = new Date();
                        updateTimestamp();
                    }
                })
                .catch(error => console.error('Error refreshing appointments:', error))
                .finally(() => {
                    setTimeout(() => icon.classList.remove('rotate'), 500);
                });
        }
        
        // Refresh every 60 seconds
        setInterval(refreshAppointments, 60000);
        // Update timestamp every 30 seconds
        setInterval(updateTimestamp, 30000);
        
        // Add rotation animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes rotate {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
            .rotate {
                animation: rotate 0.5s linear;
                display: inline-block;
            }
        `;
        document.head.appendChild(style);
        </script>
    </div>

    <div class="col-md-6">
        <!-- Quick Actions -->
        <div class="card section-card quick-actions mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning me-2"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="/persons/create" class="btn btn-primary mb-2 w-100">
                    <i class="bi bi-person-plus"></i> Add New Person
                </a>
                <a href="/documents/new" class="btn btn-success mb-2 w-100">
                    <i class="bi bi-file-earmark-plus"></i> Generate Document
                </a>
                <a href="/appointments/create" class="btn btn-info mb-2 w-100">
                    <i class="bi bi-calendar-plus"></i> Create Appointment
                </a>
            </div>
        </div>

        <!-- Recent Documents -->
        <div class="card section-card recent-documents">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i> Recent Documents</h5>
                <a href="/documents" class="btn btn-sm btn-success">View All</a>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_documents)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($recent_documents as $doc): ?>
                            <li class="list-group-item px-0">
                                <a href="/documents/<?= $doc['doc_id'] ?>" class="text-decoration-none">
                                    <strong><?= htmlspecialchars($doc['template_name']) ?></strong><br>
                                    <small class="text-muted">
                                        <i class="bi bi-person"></i> <?= htmlspecialchars($doc['first_name'] . ' ' . $doc['last_name']) ?> - 
                                        <i class="bi bi-calendar"></i> <?= date('M d, Y', strtotime($doc['issued_on'])) ?>
                                    </small>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted text-center py-3">No recent documents</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8 mb-3">
        <div class="card privacy-card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Privacy Notice</h5>
            </div>
            <div class="card-body">
                <p>This system stores personal information (name, address, ID references) for the sole purpose of processing barangay documents and scheduling appointments. Records are stored locally on this device. By proceeding you consent to this data being stored locally. Contact the barangay data controller for requests to access or delete your records.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card updates-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-facebook"></i> Municipal Updates</h5>
            </div>
            <div class="card-body p-0">
                <div class="ratio ratio-4x3">
                    <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fbagongluisiana&tabs=timeline&width=340&height=400&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" 
                            style="border:none;overflow:hidden" 
                            scrolling="no" frameborder="0" allowfullscreen="true" 
                            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
                </div>
            </div>
        </div>
    </div>

</div>

</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>

