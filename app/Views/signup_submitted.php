<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted - BRACES</title>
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
            padding: 1.5rem 1.25rem;
            font-family: Tahoma, Geneva, Verdana, sans-serif;
        }
        .success-card {
            max-width: 640px;
            width: 100%;
            padding: 2.5rem 2.7rem;
            background: rgba(255, 255, 255, 0.97);
            border-radius: 24px;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.28);
            text-align: center;
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: #4caf50;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            animation: scaleIn 0.5s ease-out;
        }
        .success-icon i {
            font-size: 2.5rem;
            color: white;
        }
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        .info-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 1rem 1.25rem;
            text-align: left;
            margin: 1.5rem 0;
            border-radius: 0.75rem;
        }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="success-icon">
            <i class="bi bi-check-lg"></i>
        </div>

        <h2 class="mb-3">Application Submitted Successfully!</h2>
        <p class="text-muted mb-4">Thank you for registering with BRACES (Barangay Records, Actions, &amp; Civil E-Services System).</p>

        <div class="info-box">
            <h5><i class="bi bi-hourglass-split me-2"></i>What Happens Next?</h5>
            <ol class="mb-0 ps-3">
                <li class="mb-2"><strong>Admin Review:</strong> Your application will be reviewed by the system administrator</li>
                <li class="mb-2"><strong>Email Notification:</strong> You'll receive an email at <strong><?= htmlspecialchars($email ?? 'your email address') ?></strong> with the approval decision</li>
                <li class="mb-0"><strong>Login Access:</strong> Once approved, you can login using the credentials you provided</li>
            </ol>
        </div>

        <div class="alert alert-info">
            <i class="bi bi-info-circle-fill me-2"></i>
            <strong>Please wait for approval</strong> before attempting to login. The approval process typically takes 24-48 hours.
        </div>

        <div class="d-grid gap-2 mt-4">
            <a href="/signup" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Submit Another Application
            </a>
            <a href="/login" class="btn btn-outline-secondary">
                <i class="bi bi-box-arrow-in-right me-2"></i>Back to Login
            </a>
        </div>

        <hr class="my-4">

        <div class="text-muted small">
            <p class="mb-2"><i class="bi bi-envelope-fill me-1"></i>Check your email regularly for updates</p>
            <p class="mb-0"><i class="bi bi-shield-check me-1"></i>Your information is stored securely</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
