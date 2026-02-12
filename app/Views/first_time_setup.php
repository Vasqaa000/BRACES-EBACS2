<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First Time Setup - BRACES</title>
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
        .setup-card {
            max-width: 450px;
            width: 100%;
            padding: 2rem;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .setup-header {
            text-align: center;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="setup-header">
            <h2>Welcome, <?= htmlspecialchars($_SESSION['setup_name'] ?? 'User') ?>!</h2>
            <p class="text-muted">Set your passcode for first-time login</p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form method="POST" action="/first-time-setup">
            <div class="mb-3">
                <label for="passcode" class="form-label">Choose a Passcode</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="passcode" name="passcode" minlength="6" required autofocus>
                    <button class="btn btn-outline-secondary" type="button" id="togglePasscode">
                        <i class="bi bi-eye" id="passcodeIcon"></i>
                    </button>
                </div>
                <small class="text-muted">Minimum 6 characters</small>
            </div>
            <div class="mb-3">
                <label for="confirm_passcode" class="form-label">Confirm Passcode</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="confirm_passcode" name="confirm_passcode" minlength="6" required>
                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPasscode">
                        <i class="bi bi-eye" id="confirmPasscodeIcon"></i>
                    </button>
                </div>
            </div>
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> <strong>Important:</strong> Remember this passcode. You'll need it to log in next time.
            </div>
            
            <button type="submit" class="btn btn-primary w-100">Set Passcode & Continue</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password visibility toggles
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
    </script>
</body>
</html>
