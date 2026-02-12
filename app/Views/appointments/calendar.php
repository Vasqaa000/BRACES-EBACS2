<?php $pageTitle = 'Appointment Calendar'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .appointments-page {
        display: block;
    }

    .appointments-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .appointments-page-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .create-appt-btn {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 20px;
    }

    .appointments-layout {
        margin-top: 4px;
    }

    .appointments-list-card,
    .appointments-calendar-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .appointments-list-card .card-body {
        padding: 16px 18px;
    }

    .appointments-calendar-card .card-body {
        padding: 12px 14px;
    }

    .appointments-calendar {
        font-size: 0.9rem;
    }

    .appointments-calendar .fc .fc-toolbar-title {
        font-size: 1.2rem;
    }

    .appointments-calendar .fc .fc-button {
        padding: 0.3rem 0.6rem;
        font-size: 0.85rem;
        border-radius: 999px;
    }

    .appointments-calendar .fc .fc-daygrid-day-frame {
        min-height: 80px;
    }

    .calendar-loading-overlay {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        color: #1f2937;
        z-index: 10;
    }

    @media (max-width: 992px) {
        .appointments-page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .appointments-page-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white appointments-page">

    <div class="appointments-page-header">
        <h1 class="appointments-page-title">Appointments</h1>
        <a href="/appointments/create" class="btn btn-primary create-appt-btn">
            <i class="bi bi-calendar-plus"></i> Create Appointment
        </a>
    </div>

    <div class="row g-3 appointments-layout">
        <div class="col-lg-4">
            <div class="card appointments-list-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-calendar-week me-2"></i> Today & Upcoming</h5>
                </div>
                <div class="card-body">
                    <div id="appointmentsListLoading" class="text-center text-muted small py-3">
                        Loading appointments...
                    </div>
                    <ul id="appointmentsList" class="list-group list-group-flush small mb-0"></ul>
                    <p id="appointmentsListEmpty" class="text-muted small text-center py-3 d-none">
                        No upcoming appointments.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card appointments-calendar-card">
                <div class="card-body position-relative">
                    <div id="calendarLoading" class="calendar-loading-overlay d-none">
                        <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                        <span>Syncing calendar...</span>
                    </div>
                    <div id="calendar" class="appointments-calendar" style="max-height: 650px; overflow: auto;"></div>
                </div>
            </div>
        </div>
    </div>

</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendarLoadingEl = document.getElementById('calendarLoading');
    var listEl = document.getElementById('appointmentsList');
    var listLoadingEl = document.getElementById('appointmentsListLoading');
    var listEmptyEl = document.getElementById('appointmentsListEmpty');

    function updateUpcomingList(events) {
        if (!listEl) {
            return;
        }

        var now = new Date();
        var upcoming = [];

        for (var i = 0; i < events.length; i++) {
            var ev = events[i];
            if (!ev.start) {
                continue;
            }
            var start = ev.start;
            var end = ev.end || ev.start;
            if (end < now) {
                continue; // past event
            }
            upcoming.push({ event: ev, start: start });
        }

        upcoming.sort(function(a, b) {
            return a.start - b.start;
        });

        // Limit to first 8 upcoming events for readability
        upcoming = upcoming.slice(0, 8);

        listEl.innerHTML = '';

        if (upcoming.length === 0) {
            if (listEmptyEl) {
                listEmptyEl.classList.remove('d-none');
            }
            return;
        }

        if (listEmptyEl) {
            listEmptyEl.classList.add('d-none');
        }

        for (var j = 0; j < upcoming.length; j++) {
            var e = upcoming[j].event;
            var startDate = upcoming[j].start;

            var dateOptions = { month: 'short', day: 'numeric' };
            var timeOptions = { hour: 'numeric', minute: '2-digit' };
            var dateLabel = startDate.toLocaleDateString(undefined, dateOptions);
            var timeLabel = startDate.toLocaleTimeString(undefined, timeOptions);

            var li = document.createElement('li');
            li.className = 'list-group-item d-flex justify-content-between align-items-start';

            var main = document.createElement('div');
            main.className = 'me-2';

            var title = document.createElement('div');
            title.className = 'fw-semibold';
            title.textContent = e.title || 'Untitled appointment';

            var meta = document.createElement('div');
            meta.className = 'text-muted small';
            meta.textContent = dateLabel + ' · ' + timeLabel;

            if (e.extendedProps && e.extendedProps.location) {
                meta.textContent += ' · ' + e.extendedProps.location;
            }

            main.appendChild(title);
            main.appendChild(meta);

            var link = document.createElement('a');
            link.href = '/appointments/' + e.id;
            link.className = 'btn btn-sm btn-outline-primary rounded-pill';
            link.textContent = 'View';

            li.appendChild(main);
            li.appendChild(link);

            listEl.appendChild(li);
        }
    }

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        contentHeight: 600,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        events: '/appointments/api/list',
        loading: function(isLoading) {
            if (calendarLoadingEl) {
                if (isLoading) {
                    calendarLoadingEl.classList.remove('d-none');
                } else {
                    calendarLoadingEl.classList.add('d-none');
                }
            }

            if (listLoadingEl) {
                if (isLoading) {
                    listLoadingEl.classList.remove('d-none');
                } else {
                    listLoadingEl.classList.add('d-none');
                }
            }
        },
        eventsSet: function(events) {
            // Called whenever events are loaded or changed; keeps list in sync without reloading page
            updateUpcomingList(events);
        },
        eventClick: function(info) {
            window.location.href = '/appointments/' + info.event.id;
        },
        dateClick: function(info) {
            window.location.href = '/appointments/create?date=' + info.dateStr;
        },
        eventColor: '#667eea',
        eventTimeFormat: {
            hour: 'numeric',
            minute: '2-digit',
            meridiem: 'short'
        }
    });

    calendar.render();
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

