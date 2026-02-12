<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRACES - Barangay Records, Actions, &amp; Civil E-Services System</title>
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
            padding: 2rem 1.5rem;
            font-family: Tahoma, Geneva, Verdana, sans-serif;
        }

        .landing-card {
            max-width: 960px;
            width: 100%;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 24px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.28);
            padding: 2.5rem 2.75rem;
        }

        .landing-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 1.75rem;
        }

        .landing-header img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }

        .landing-title {
            font-size: 1.9rem;
            font-weight: 700;
            margin-bottom: 0.35rem;
        }

        .landing-subtitle {
            font-size: 0.95rem;
            color: #6b7280;
            margin-bottom: 0;
        }

        .landing-body {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1.5fr);
            gap: 1.75rem;
        }

        .feature-list li {
            margin-bottom: 0.4rem;
        }

        .cta-buttons .btn {
            border-radius: 999px;
            font-weight: 600;
            padding-top: 0.6rem;
            padding-bottom: 0.6rem;
        }

        .tag-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            background-color: #e0f2fe;
            color: #0369a1;
            font-size: 0.8rem;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .landing-card {
                padding: 1.75rem 1.5rem;
            }
            .landing-body {
                grid-template-columns: 1fr;
            }
            .landing-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="landing-card">
        <div class="landing-header">
            <img src="/uploads/images/braces.png" alt="BRACES logo">
            <div>
                <div class="tag-pill mb-1">
                    <i class="bi bi-buildings"></i>
                    <span>Barangay E-Services Platform</span>
                </div>
                <h1 class="landing-title mb-0">BRACES</h1>
                <p class="landing-subtitle mb-0">Barangay Records, Actions, &amp; Civil E-Services System</p>
            </div>
        </div>

        <div class="landing-body">
            <div>
                <h5 class="mb-2">Manage barangay records with confidence.</h5>
                <p class="text-muted mb-3">
                    BRACES helps your barangay securely manage residents, documents, and appointments in one
                    streamlined system — with easy-to-use interfaces for staff and officials.
                </p>

                <ul class="feature-list text-muted mb-3">
                    <li><strong>Reliable records:</strong> Centralized person profiles and document history.</li>
                    <li><strong>Smart documents:</strong> Generate barangay clearances and certificates from templates.</li>
                    <li><strong>Appointments:</strong> Schedule and sync meetings with Google Calendar.</li>
                    <li><strong>Auditing & security:</strong> Track changes and protect sensitive data.</li>
                </ul>

                <p class="small text-muted mb-0">
                    BRACES is designed for desktops and laptops used inside the barangay office, with clear
                    layouts and readable typography for day-to-day operations.
                </p>
            </div>

            <div class="d-flex flex-column justify-content-between">
                <div class="cta-buttons mb-3">
                    <a href="/login" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login to BRACES
                    </a>
                    <a href="/signup" class="btn btn-outline-primary w-100">
                        <i class="bi bi-person-plus me-2"></i>Create an Account
                    </a>
                </div>

                <div class="border rounded-3 p-3 bg-light small">
                    <h6 class="mb-2"><i class="bi bi-info-circle me-1"></i>Access &amp; approvals</h6>
                    <p class="mb-1">New accounts require admin approval before they can login.</p>
                    <p class="mb-0 text-muted">For assistance, please contact your barangay administrator.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Auth required toast (shown when redirected after logout) -->
    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1080;">
        <div id="authToast" class="toast align-items-center text-bg-info border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-info-circle me-2"></i>
                    Please login or create an account to access the BRACES web app.
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php if (isset($_GET['auth_notice'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toastEl = document.getElementById('authToast');
            if (toastEl) {
                var toast = new bootstrap.Toast(toastEl, { delay: 5000 });
                toast.show();
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>
