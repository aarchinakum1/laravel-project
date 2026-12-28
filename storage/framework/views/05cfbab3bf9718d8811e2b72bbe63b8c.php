

<?php $__env->startSection('title', 'Admin Profile'); ?>
<?php $__env->startSection('heading', 'My Profile'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .profile-header {
        background: linear-gradient(120deg, #0d6efd, #174ea6);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .profile-card {
        background: white;
        border: 1px solid #e8eef7;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 4px 18px rgba(20, 50, 90, .06);
    }

    .profile-avatar {
        width: 75px;
        height: 75px;
        background: #e8f1ff;
        color: #0d6efd;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-bottom: 15px;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
    }

    .form-control {
        padding: 11px 14px;
        border-radius: 9px;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .10);
    }

    .section-title {
        font-weight: 700;
        color: #183153;
        margin-bottom: 20px;
    }
</style>

<div class="container-fluid">

    <!-- Profile Header -->
    <div class="profile-header">
        <h3 class="fw-bold mb-2">Admin Profile Settings</h3>
        <p class="mb-0 opacity-75">
            Manage your personal information and account password.
        </p>
    </div>

    <div class="row g-4">

        <!-- Admin Information Card -->
        <div class="col-lg-4">
            <div class="profile-card text-center h-100">

                <div class="profile-avatar mx-auto">
                    <i class="bi bi-person-fill"></i>
                </div>

                <h4 class="fw-bold mb-1">
                    <?php echo e($admin->name); ?>

                </h4>

                <p class="text-muted mb-3">
                    <?php echo e($admin->email); ?>

                </p>

                <span class="badge bg-primary px-3 py-2">
                    Administrator
                </span>

                <hr>

                <div class="text-start">
                    <small class="text-muted d-block">Admin ID</small>
                    <strong>#<?php echo e($admin->id); ?></strong>
                </div>

            </div>
        </div>

        <!-- Profile Form -->
        <div class="col-lg-8">
            <div class="profile-card">

                <form action="<?php echo e(route('admin.profile.update')); ?>"
                      method="POST">

                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <!-- Personal Information -->
                    <h5 class="section-title">
                        <i class="bi bi-person-circle text-primary me-2"></i>
                        Personal Information
                    </h5>

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="<?php echo e(old('name', $admin->name)); ?>"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Email Address</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?php echo e(old('email', $admin->email)); ?>"
                               required>
                    </div>

                    <hr class="my-4">

                    <!-- Change Password -->
                    <h5 class="section-title">
                        <i class="bi bi-shield-lock text-primary me-2"></i>
                        Change Password
                    </h5>

                    <p class="text-muted small">
                        Leave password fields empty if you do not want to
                        change your current password.
                    </p>

                    <div class="mb-3">
                        <label class="form-label">Current Password</label>

                        <input type="password"
                               name="current_password"
                               class="form-control"
                               autocomplete="current-password">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Password</label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               autocomplete="new-password">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>

                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               autocomplete="new-password">
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex flex-wrap gap-2">

                        <button type="submit"
                                class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-1"></i>
                            Save Changes
                        </button>

                        <a href="<?php echo e(route('admin.dashboard')); ?>"
                           class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/admin/profile/edit.blade.php ENDPATH**/ ?>