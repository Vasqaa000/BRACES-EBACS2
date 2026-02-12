<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - BRACES</title>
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

        .auth-wrapper {
            display: flex;
            gap: 1.25rem;
            align-items: stretch;
            width: 100%;
            max-width: 980px;
            padding: 1.5rem;
            box-sizing: border-box;
        }

        .brand-card {
            flex: 1 1 40%;
            background: #ffffff;
            border-radius: 24px;
            padding: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.24);
            position: relative;
        }

        .brand-content {
            text-align: center;
        }

        .brand-logo-img {
            max-width: 80%;
            height: auto;
            margin-bottom: 1rem;
        }

        .brand-card-title {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #0f172a;
            margin-bottom: 0.25rem;
        }

        .brand-card-subtitle {
            font-size: 0.9rem;
            color: #4b5563;
            line-height: 1.4;
        }

        .brand-back-btn {
            position: absolute;
            top: 0.85rem;
            left: 1rem;
            border-radius: 999px;
            padding-inline: 0.9rem;
            font-size: 0.8rem;
        }

        .signup-card {
            flex: 1 1 60%;
            max-width: 560px;
            width: 100%;
            padding: 2.2rem 2.5rem;
            background: rgba(255, 255, 255, 0.97);
            border-radius: 24px;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.28);
        }

        .signup-header {
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .signup-header h2 {
            color: #0f172a;
            font-weight: 650;
        }

        .info-box {
            background-color: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 0.75rem;
        }

        .info-box i {
            color: #2196f3;
            margin-right: 0.5rem;
        }

        .info-box ul {
            margin-bottom: 0;
            padding-left: 1.5rem;
        }

        .info-box ul li {
            margin-bottom: 0.25rem;
        }

        .signup-card .form-control {
            border-radius: 12px;
        }

        .signup-card .btn-primary,
        .signup-card .btn-outline-secondary {
            border-radius: 999px;
            font-weight: 600;
            padding-top: 0.6rem;
            padding-bottom: 0.6rem;
        }

        @media (max-width: 767px) {
            .auth-wrapper {
                flex-direction: column;
                padding: 1rem;
            }

            .brand-card,
            .signup-card {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="brand-card">
            <a href="javascript:void(0);" onclick="window.history.back();" class="btn btn-outline-secondary btn-sm brand-back-btn">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <div class="brand-content">
                <img src="/uploads/images/braces.png" alt="BRACES Logo" class="brand-logo-img">
                <div class="brand-card-title">BRACES</div>
                <div class="brand-card-subtitle">Barangay Records, Actions, &amp; Civil E-Services System</div>
                <div class="mt-4 text-start">
                    <div class="alert alert-info mb-0" role="alert">
                        <h6 class="alert-heading mb-2"><i class="bi bi-info-circle-fill me-2"></i>Important Information</h6>
                        <ul class="mb-0 ps-3 small">
                            <li>Your account will require <strong>admin approval</strong> before you can login</li>
                            <li>You'll receive an email notification once your account is reviewed</li>
                            <li>All fields are required</li>
                            <li>Use a valid email address for account notifications</li>
                            <li>Passcode must be at least 6 characters long</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="signup-card">
            <div class="signup-header">
                <i class="bi bi-person-plus-fill" style="font-size: 3rem; color: #667eea;"></i>
                <h2>Create Your BRACES Account</h2>
                <p class="text-muted mb-0">Sign up to access BRACES (Barangay Records, Actions, &amp; Civil E-Services System)</p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form method="POST" action="/signup" id="signupForm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="first_name" name="first_name" 
                               value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" required autofocus>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="last_name" name="last_name" 
                               value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    <small class="text-muted">You'll receive approval notifications here</small>
                </div>

                <div class="mb-3">
                    <label for="passcode" class="form-label">Passcode <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="passcode" name="passcode" minlength="6" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePasscode">
                            <i class="bi bi-eye" id="passcodeIcon"></i>
                        </button>
                    </div>
                    <small class="text-muted">Minimum 6 characters</small>
                </div>

                <div class="mb-3">
                    <label for="confirm_passcode" class="form-label">Confirm Passcode <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="confirm_passcode" name="confirm_passcode" minlength="6" required>
                        <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPasscode">
                            <i class="bi bi-eye" id="confirmPasscodeIcon"></i>
                        </button>
                    </div>
                    <small class="text-muted" id="matchStatus"></small>
                </div>

                <div class="alert alert-warning small">
                    <i class="bi bi-shield-check me-2"></i>
                    <strong>Security Note:</strong> Your information is secure and will only be accessible after admin approval.
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-circle me-2"></i>Submit Application
                </button>
            </form>

            <div class="mt-4 text-center">
                <p class="text-muted small mb-2">Already have an account?</p>
                <a href="/login" class="btn btn-outline-secondary">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login Instead
                </a>
            </div>

            <hr class="my-4">
            
            <div class="text-center text-muted small">
                <p class="mb-0"><i class="bi bi-lock-fill me-1"></i>Your data is stored locally and securely</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password visibility toggle
        document.getElementById('togglePasscode').addEventListener('click', function() {
            const passcodeInput = document.getElementById('passcode');
            const passcodeIcon = document.getElementById('passcodeIcon');
            
            if (passcodeInput.type === 'password') {
                passcodeInput.type = 'text';
                passcodeIcon.classList.remove('bi-eye');
                passcodeIcon.classList.add('bi-eye-slash');
            } else {
                passcodeInput.type = 'password';
                passcodeIcon.classList.remove('bi-eye-slash');
                passcodeIcon.classList.add('bi-eye');
            }
        });

        document.getElementById('toggleConfirmPasscode').addEventListener('click', function() {
            const confirmInput = document.getElementById('confirm_passcode');
            const confirmIcon = document.getElementById('confirmPasscodeIcon');
            
            if (confirmInput.type === 'password') {
                confirmInput.type = 'text';
                confirmIcon.classList.remove('bi-eye');
                confirmIcon.classList.add('bi-eye-slash');
            } else {
                confirmInput.type = 'password';
                confirmIcon.classList.remove('bi-eye-slash');
                confirmIcon.classList.add('bi-eye');
            }
        });

        // Real-time password matching validation
        function checkPasswordMatch() {
            const passcode = document.getElementById('passcode').value;
            const confirmPasscode = document.getElementById('confirm_passcode').value;
            const matchStatus = document.getElementById('matchStatus');
            const submitBtn = document.querySelector('button[type="submit"]');
            
            if (confirmPasscode.length === 0) {
                matchStatus.textContent = '';
                matchStatus.className = 'text-muted';
                return;
            }
            
            if (passcode === confirmPasscode) {
                matchStatus.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Passcodes match!';
                matchStatus.className = 'text-success';
                submitBtn.disabled = false;
            } else {
                matchStatus.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Passcodes do not match';
                matchStatus.className = 'text-danger';
                submitBtn.disabled = true;
            }
        }

        document.getElementById('passcode').addEventListener('input', checkPasswordMatch);
        document.getElementById('confirm_passcode').addEventListener('input', checkPasswordMatch);

        // Form validation before submit
        document.getElementById('signupForm').addEventListener('submit', function(e) {
            const passcode = document.getElementById('passcode').value;
            const confirmPasscode = document.getElementById('confirm_passcode').value;
            
            if (passcode !== confirmPasscode) {
                e.preventDefault();
                alert('Passcodes do not match. Please make sure both passcode fields are identical.');
                return false;
            }
            
            if (passcode.length < 6) {
                e.preventDefault();
                alert('Passcode must be at least 6 characters long.');
                return false;
            }
        });
    </script>
</body>
</html>
