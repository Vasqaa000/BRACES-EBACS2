<?php $pageTitle = 'Create User'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .user-form-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .user-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .user-form-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .user-form-page .breadcrumb {
        margin-bottom: 0;
        font-size: 0.85rem;
    }

    .user-form-card,
    .user-roles-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .user-form-card .card-body,
    .user-roles-card .card-body {
        padding: 20px 22px;
    }

    .user-form-page .form-control,
    .user-form-page .form-select {
        border-radius: 12px;
    }

    .user-form-page .btn-primary,
    .user-form-page .btn-secondary,
    .user-form-page .btn-outline-secondary {
        border-radius: 999px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .user-form-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .user-form-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white user-form-page">

<div class="mb-4 user-form-header">
    <div>
        <h2 class="user-form-title">Create New User</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/users">Users</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card user-form-card">
            <div class="card-body">
                <form method="POST" action="/users/create">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <small class="text-muted">Required for password resets and OTP verification</small>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="staff">Staff</option>
                            <option value="admin">Admin</option>
                        </select>
                        <small class="text-muted">Admin users can manage templates, settings, and other users</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="passcode" class="form-label">Passcode <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="passcode" name="passcode" minlength="6" required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePasscode">
                                    <i class="bi bi-eye" id="passcodeIcon"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimum 6 characters</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="confirm_passcode" class="form-label">Confirm Passcode <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirm_passcode" name="confirm_passcode" minlength="6" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPasscode">
                                    <i class="bi bi-eye" id="confirmPasscodeIcon"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Create User
                        </button>
                        <a href="/users" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-light user-roles-card">
            <div class="card-body">
                <h5 class="card-title">User Roles</h5>
                <p class="card-text small"><strong>Staff:</strong> Can manage persons, documents, and appointments.</p>
                <p class="card-text small"><strong>Admin:</strong> Has full access including user management, templates, and system settings.</p>
            </div>
        </div>
    </div>
</div>

</div>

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

<?php include __DIR__ . '/../layouts/footer.php'; ?>
