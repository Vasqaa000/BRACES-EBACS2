/**
 * Settings Page JavaScript
 * Handles AJAX testing, validation, and UI interactions
 */

// Test SMTP Connection
function testSMTP() {
    const btn = event.target.closest('button');
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Testing...';
    
    const testEmail = document.getElementById('test_email_address')?.value || '';
    const resultDiv = document.getElementById('smtp_test_result');
    
    fetch('/settings/test-smtp', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `csrf_token=${encodeURIComponent(CSRF_TOKEN)}&test_email=${encodeURIComponent(testEmail)}`
    })
    .then(r => r.json())
    .then(data => {
        const alertClass = data.success ? 'alert-success' : 'alert-danger';
        const icon = data.success ? 'check-circle' : 'x-circle';
        resultDiv.innerHTML = `
            <div class="alert ${alertClass} alert-dismissible fade show">
                <i class="bi bi-${icon}"></i> <strong>${data.message}</strong>
                ${data.response_time ? `<br><small>Response time: ${data.response_time}ms</small>` : ''}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    })
    .catch(err => {
        resultDiv.innerHTML = `
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-x-circle"></i> Error: ${err.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    });
}

// Test Google Calendar Connection
function testGoogleCalendar() {
    const btn = event.target.closest('button');
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Testing...';
    
    const resultDiv = document.getElementById('google_test_result');
    
    fetch('/settings/test-google-calendar', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `csrf_token=${encodeURIComponent(CSRF_TOKEN)}`
    })
    .then(r => r.json())
    .then(data => {
        const alertClass = data.success ? 'alert-success' : 'alert-danger';
        const icon = data.success ? 'check-circle' : 'x-circle';
        resultDiv.innerHTML = `
            <div class="alert ${alertClass} alert-dismissible fade show">
                <i class="bi bi-${icon}"></i> <strong>${data.message}</strong>
                ${data.response_time ? `<br><small>Response time: ${data.response_time}ms</small>` : ''}
                ${data.calendars_found !== undefined ? `<br><small>Calendars accessible: ${data.calendars_found}</small>` : ''}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    })
    .catch(err => {
        resultDiv.innerHTML = `
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-x-circle"></i> Error: ${err.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    });
}

// Show Clean Logs Modal
function showCleanLogsModal() {
    const modal = new bootstrap.Modal(document.getElementById('cleanLogsModal'));
    modal.show();
}

// Toggle password visibility
function showToken() {
    const input = event.target.closest('.input-group').querySelector('input');
    if (input.type === 'password') {
        input.type = 'text';
        event.target.innerHTML = '<i class="bi bi-eye-slash"></i>';
    } else {
        input.type = 'password';
        event.target.innerHTML = '<i class="bi bi-eye"></i>';
    }
}

// Filter audit logs
function filterLogs(category) {
    if (category) {
        window.location.href = `/settings/audit-logs?category=${category}`;
    } else {
        window.location.href = '/settings/audit-logs';
    }
}

// Form validation before submit
document.getElementById('settingsForm')?.addEventListener('submit', function(e) {
    // Add any custom validation here
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Saving...';
});

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert:not(.alert-dismissible)');
        alerts.forEach(alert => {
            if (alert.classList.contains('alert-success')) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        });
    }, 5000);
});

// Confirm destructive actions
document.querySelectorAll('[data-confirm]').forEach(element => {
    element.addEventListener('click', function(e) {
        const message = this.getAttribute('data-confirm');
        if (!confirm(message)) {
            e.preventDefault();
            return false;
        }
    });
});
