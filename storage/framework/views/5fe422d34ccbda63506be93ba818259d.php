

<?php $__env->startSection('title', 'Edit Travel Package'); ?>
<?php $__env->startSection('heading', 'Edit Travel Package'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .edit-header {
        background: linear-gradient(120deg, #0d6efd, #084298);
        color: white;
        padding: 28px;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .edit-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.05);
    }

    .edit-card .card-body {
        padding: 28px;
    }

    .form-label {
        font-weight: 600;
        color: #344054;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border-radius: 9px;
        padding: 11px 13px;
        border-color: #dce3ed;
    }

    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13,110,253,0.10);
    }

    .section-title {
        color: #0d6efd;
        font-weight: 700;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf0f5;
        margin-bottom: 22px;
    }

    .edit-btn {
        border-radius: 9px;
        padding: 11px 22px;
        font-weight: 600;
    }

    .current-image {
        width: 100%;
        max-width: 350px;
        height: 200px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #ddd;
        margin-top: 10px;
    }

    #imagePreview {
        display: none;
        width: 100%;
        max-width: 350px;
        height: 200px;
        object-fit: cover;
        border-radius: 12px;
        margin-top: 15px;
        border: 1px solid #ddd;
    }

    .image-box {
        background: #f8faff;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #e5eaf2;
    }
</style>

<div class="container-fluid">

    <!-- Header -->
    <div class="edit-header">

        <h2 class="fw-bold mb-2">
            <i class="bi bi-pencil-square me-2"></i>
            Edit Travel Package
        </h2>

        <p class="mb-0 opacity-75">
            Update package information and destination photo.
        </p>

    </div>

    <!-- Validation Errors -->
    <?php if($errors->any()): ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <strong>Please fix the following errors:</strong>

            <ul class="mb-0 mt-2">

                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </ul>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>

    <!-- Success Message -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>


            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    <?php endif; ?>

    <!-- Edit Form -->
    <div class="card edit-card mb-4">

        <div class="card-body">

            <form method="POST"
                  action="<?php echo e(route('admin.packages.update', $travelPackage->id)); ?>"
                  enctype="multipart/form-data">

                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <!-- Basic Information -->
                <h5 class="section-title">

                    <i class="bi bi-info-circle me-2"></i>
                    Basic Package Information

                </h5>

                <div class="row">

                    <!-- Destination -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Destination *
                        </label>

                        <input type="text"
                               name="destination"
                               class="form-control"
                               value="<?php echo e(old('destination', $travelPackage->destination)); ?>"
                               placeholder="Enter destination"
                               required>

                        <?php $__errorArgs = ['destination'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small class="text-danger"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                    <!-- Duration -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Duration (Days) *
                        </label>

                        <input type="number"
                               name="duration_days"
                               class="form-control"
                               value="<?php echo e(old('duration_days', $travelPackage->duration_days)); ?>"
                               min="1"
                               required>

                        <?php $__errorArgs = ['duration_days'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small class="text-danger"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                    <!-- Season -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Season
                        </label>

                        <input type="text"
                               name="season"
                               class="form-control"
                               value="<?php echo e(old('season', $travelPackage->season)); ?>"
                               placeholder="Summer, Winter, Monsoon">

                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Status *
                        </label>

                        <select name="status"
                                class="form-select"
                                required>

                            <option value="active"
                                <?php echo e(old('status', $travelPackage->status) == 'active' ? 'selected' : ''); ?>>
                                Active
                            </option>

                            <option value="inactive"
                                <?php echo e(old('status', $travelPackage->status) == 'inactive' ? 'selected' : ''); ?>>
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>

                <!-- Travel Dates -->
                <h5 class="section-title mt-4">

                    <i class="bi bi-calendar-event me-2"></i>
                    Travel Schedule

                </h5>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Travel Start Date *
                        </label>

                        <input type="date"
                               name="travel_start_date"
                               class="form-control"
                               value="<?php echo e(old('travel_start_date', $travelPackage->travel_start_date->format('Y-m-d'))); ?>"
                               required>

                        <?php $__errorArgs = ['travel_start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small class="text-danger"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Travel End Date *
                        </label>

                        <input type="date"
                               name="travel_end_date"
                               class="form-control"
                               value="<?php echo e(old('travel_end_date', $travelPackage->travel_end_date->format('Y-m-d'))); ?>"
                               required>

                        <?php $__errorArgs = ['travel_end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small class="text-danger"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                </div>

                <!-- Price and Seats -->
                <h5 class="section-title mt-4">

                    <i class="bi bi-currency-rupee me-2"></i>
                    Pricing & Availability

                </h5>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Price Per Person (₹) *
                        </label>

                        <input type="number"
                               name="price_per_person"
                               class="form-control"
                               value="<?php echo e(old('price_per_person', $travelPackage->price_per_person)); ?>"
                               min="0"
                               step="0.01"
                               placeholder="15000"
                               required>

                        <?php $__errorArgs = ['price_per_person'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small class="text-danger"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Available Seats *
                        </label>

                        <input type="number"
                               name="available_seats"
                               class="form-control"
                               value="<?php echo e(old('available_seats', $travelPackage->available_seats)); ?>"
                               min="0"
                               required>

                        <?php $__errorArgs = ['available_seats'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small class="text-danger"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                </div>

                <!-- Destination Image -->
                <h5 class="section-title mt-4">

                    <i class="bi bi-image me-2"></i>
                    Destination Image

                </h5>

                <div class="image-box mb-4">

                    <label class="form-label">
                        Current Destination Photo
                    </label>

                    <?php if($travelPackage->image): ?>

                        <div>
                            <img
                                src="<?php echo e(asset('storage/' . ltrim($travelPackage->image, '/'))); ?>"
                                class="current-image"
                                alt="<?php echo e($travelPackage->destination); ?>"
                                onerror="this.style.display='none';"
                            >
                        </div>

                    <?php else: ?>

                        <p class="text-muted mb-3">
                            No photo uploaded for this package yet.
                        </p>

                    <?php endif; ?>

                    <hr>

                    <label class="form-label">
                        Choose New Destination Photo
                    </label>

                    <input type="file"
                           name="image"
                           id="image"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                    <small class="text-muted d-block mt-2">
                        Select JPG, JPEG, PNG or WEBP image.
                        Maximum size: 4 MB.
                        Leave empty to keep the current photo.
                    </small>

                    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small class="text-danger d-block mt-2">
                            <?php echo e($message); ?>

                        </small>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <!-- New Image Preview -->
                    <div>
                        <img id="imagePreview"
                             src="#"
                             alt="New Destination Preview">
                    </div>

                </div>

                <!-- Inclusions -->
                <h5 class="section-title mt-4">

                    <i class="bi bi-list-check me-2"></i>
                    Package Inclusions

                </h5>

                <div class="mb-4">

                    <label class="form-label">
                        Inclusions
                    </label>

                    <textarea name="inclusions"
                              class="form-control"
                              rows="4"
                              placeholder="Enter food, hotel, transport and other inclusions"><?php echo e(old('inclusions', $travelPackage->inclusions)); ?></textarea>

                    <?php $__errorArgs = ['inclusions'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small class="text-danger"><?php echo e($message); ?></small>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>

                <!-- Buttons -->
                <div class="d-flex flex-wrap gap-2 border-top pt-4">

                    <button type="submit"
                            class="btn btn-primary edit-btn">

                        <i class="bi bi-check-circle me-2"></i>
                        Update Package

                    </button>

                    <a href="<?php echo e(route('admin.packages.index')); ?>"
                       class="btn btn-outline-secondary edit-btn">

                        <i class="bi bi-arrow-left me-2"></i>
                        Back to Packages

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- Image Preview Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            imagePreview.style.display = 'none';
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Please select a JPG, PNG or WEBP image.');
            this.value = '';
            imagePreview.style.display = 'none';
            return;
        }

        if (file.size > 4 * 1024 * 1024) {
            alert('Image size must be less than 4 MB.');
            this.value = '';
            imagePreview.style.display = 'none';
            return;
        }

        imagePreview.src = URL.createObjectURL(file);
        imagePreview.style.display = 'block';

    });

});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/admin/packages/edit.blade.php ENDPATH**/ ?>