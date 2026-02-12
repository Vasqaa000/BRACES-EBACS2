<style>
    .users-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .users-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .users-page-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .add-user-btn {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 20px;
    }

    .data-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .data-card .card-body {
        padding: 16px 20px;
    }
</style>

<div class="inner-white users-page">

    <div class="mb-4 users-page-header">
        <div>
            <h2 class="users-page-title"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/users">Users</a></li>
                    <li class="breadcrumb-item active">View User</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="/users/<?= $user['id'] ?>/edit" class="btn btn-primary add-user-btn">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card data-card">
            <div class="card-header">
                <h5 class="mb-0">User Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Full Name:</th>
                        <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                    </tr>
                    <tr>
                        <th>Role:</th>
                        <td>
                            <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'secondary' ?>">
                                <?= ucfirst(htmlspecialchars($user['role'])) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge bg-<?= $user['is_active'] ? 'success' : 'warning' ?>">
                                <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td><?= date('F d, Y', strtotime($user['created_at'])) ?></td>
                    </tr>
                    <tr>
                        <th>Last Login:</th>
                        <td><?= $user['last_login'] ? date('F d, Y H:i:s', strtotime($user['last_login'])) : 'Never' ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card data-card">
            <div class="card-header">
                <h5 class="mb-0">Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/users/<?= $user['id'] ?>/change-password" class="btn btn-outline-primary">
                        <i class="bi bi-key"></i> Change Password
                    </a>
                    
                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                        <form method="POST" action="/users/<?= $user['id'] ?>/toggle-status">
                            <button type="submit" class="btn btn-outline-<?= $user['is_active'] ? 'warning' : 'success' ?> w-100"
                                    onclick="return confirm('Are you sure you want to <?= $user['is_active'] ? 'deactivate' : 'activate' ?> this user?');">
                                <i class="bi bi-<?= $user['is_active'] ? 'x-circle' : 'check-circle' ?>"></i> 
                                <?= $user['is_active'] ? 'Deactivate' : 'Activate' ?> User
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
