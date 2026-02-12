<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - BRACES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .reset-card {
            max-width: 480px;
            width: 100%;
            padding: 2rem 2.2rem;
            background: rgba(255, 255, 255, 0.97);
            border-radius: 24px;
            box-shadow: 0 10px 32px rgba(15, 23, 42, 0.28);
        }

        .reset-header {
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .reset-card .form-control {
            border-radius: 12px;
        }

        .reset-card .btn-primary {
            border-radius: 999px;
            font-weight: 600;
            padding-top: 0.6rem;
            padding-bottom: 0.6rem;
        }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="reset-header">
            <h2>Forgot Password</h2>
            <p class="text-muted">Enter your email to receive an OTP</p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <form method="POST" action="/forgot-password">
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" required autofocus>
                <small class="text-muted">We'll send a 6-digit OTP to this email</small>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send OTP</button>
        </form>

        <div class="mt-3 text-center">
            <a href="/login" class="text-decoration-none small">Back to Login</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
