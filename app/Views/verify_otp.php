<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - BRACES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(180deg, rgba(3,169,244,0.65), rgba(13,71,161,0.7)),
                        url('/uploads/images/barangay.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: Tahoma, Geneva, Verdana, sans-serif;
        }
        .otp-card {
            max-width: 450px;
            width: 100%;
            padding: 2rem;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .otp-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .user-info-box {
            background-color: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 0.25rem;
        }
    </style>
</head>
<body>
    <div class="otp-card">
        <div class="otp-header">
            <i class="bi bi-shield-lock" style="font-size: 3rem; color: #667eea;"></i>
            <h2>Verify OTP</h2>
            <p class="text-muted">Enter the 6-digit code sent to your email</p>
        </div>

        <?php if (isset($_SESSION['reset_user_name']) && isset($_SESSION['reset_user_email'])): ?>
            <div class="user-info-box">
                <p class="mb-1"><i class="bi bi-person-circle me-2"></i><strong>Account:</strong> <?= htmlspecialchars($_SESSION['reset_user_name']) ?></p>
                <p class="mb-0"><i class="bi bi-envelope me-2"></i><strong>Email:</strong> <?= htmlspecialchars($_SESSION['reset_user_email']) ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="/verify-otp">
            <div class="mb-3">
                <label for="otp" class="form-label">OTP Code</label>
                <input type="text" class="form-control text-center" id="otp" name="otp" 
                       pattern="[0-9]{6}" maxlength="6" required autofocus 
                       style="font-size: 1.5rem; letter-spacing: 0.5rem;">
                <small class="text-muted">The code expires in 15 minutes</small>
            </div>
            <button type="submit" class="btn btn-primary w-100">Verify OTP</button>
        </form>

        <div class="mt-3 text-center">
            <form method="POST" action="/resend-otp" class="d-inline">
                <button type="submit" class="btn btn-link text-decoration-none small p-0">
                    <i class="bi bi-arrow-clockwise me-1"></i>Resend OTP
                </button>
            </form> | 
            <a href="/login" class="text-decoration-none small">Back to Login</a>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 start-0 p-3">
        <div id="toastNotification" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto" id="toastTitle">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastMessage"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show toast notifications
        <?php if (isset($_SESSION['toast_success'])): ?>
            showToast('Success', '<?= addslashes($_SESSION['toast_success']) ?>', 'success');
            <?php unset($_SESSION['toast_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['toast_error'])): ?>
            showToast('Error', '<?= addslashes($_SESSION['toast_error']) ?>', 'danger');
            <?php unset($_SESSION['toast_error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            showToast('Error', '<?= addslashes($_SESSION['error']) ?>', 'danger');
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        function showToast(title, message, type) {
            const toastEl = document.getElementById('toastNotification');
            const toastTitle = document.getElementById('toastTitle');
            const toastMessage = document.getElementById('toastMessage');
            const toastHeader = toastEl.querySelector('.toast-header');
            
            toastTitle.textContent = title;
            toastMessage.textContent = message;
            
            // Set color based on type
            toastHeader.className = 'toast-header';
            if (type === 'success') {
                toastHeader.classList.add('bg-success', 'text-white');
            } else if (type === 'danger') {
                toastHeader.classList.add('bg-danger', 'text-white');
            }
            
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    </script>
</body>
</html>
