

<?php $__env->startSection('title', 'Add Travel Package - Travel Explorer'); ?>
<?php $__env->startSection('heading', 'Add Travel Package'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .create-page {
        color: #183153;
    }

    .form-banner {
        background: linear-gradient(120deg, #0d6efd, #174ea6);
        color: white;
        padding: 25px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .form-card {
        background: white;
        border: 1px solid #e8eef7;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 4px 18px rgba(20, 50, 90, 0.05);
    }

    .form-label {
        color: #344563;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border: 1px solid #dce4ef;
        border-radius: 9px;
        padding: 11px 13px;
        min-height: 45px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.10);
    }

    textarea.form-control {
        min-height: 110px;
    }

    .section-heading {
        font-weight: 700;
        color: #183153;
        border-bottom: 1px solid #edf1f7;
        padding-bottom: 13px;
        margin-bottom: 22px;
    }

    .required-star {
        color: #dc3545;
    }

    .save-btn {
        background: #0d6efd;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 11px 23px;
        font-weight: 600;
    }

    .save-btn:hover {
        background: #084298;
        color: white;
    }

    .back-btn {
        border-radius: 9px;
        padding: 11px 23px;
        font-weight: 600;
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
</style>

<div class="create-page">

    <!-- Banner -->
    <div class="form-banner d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h3 class="fw-bold mb-2">
                <i class="bi bi-plus-circle me-2"></i>
                Add New Travel Package
            </h3>

            <p class="mb-0 opacity-75">
                Create a new destination package for your customers.
            </p>
        </div>

        <i class="bi bi-globe-asia-australia"
           style="font-size:55px;opacity:.7;">
        </i>

    </div>

    <!-- Validation Errors -->
    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show">

            <strong>Please correct the following errors:</strong>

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

    <!-- Form Card -->
    <div class="form-card">

        <form action="<?php echo e(route('admin.packages.store')); ?>"
              method="POST"
              enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <h5 class="section-heading">
                <i class="bi bi-info-circle text-primary me-2"></i>
                Package Information
            </h5>

            <div class="row g-4">

                <!-- Destination -->
                <div class="col-md-6">

                    <label class="form-label">
                        Destination <span class="required-star">*</span>
                    </label>

                    <input type="text"
                           name="destination"
                           class="form-control"
                           value="<?php echo e(old('destination')); ?>"
                           placeholder="Example: Dwarka"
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
                <div class="col-md-6">

                    <label class="form-label">
                        Duration (Days) <span class="required-star">*</span>
                    </label>

                    <input type="number"
                           name="duration_days"
                           class="form-control"
                           value="<?php echo e(old('duration_days')); ?>"
                           min="1"
                           placeholder="Enter duration"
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

                <!-- Start Date -->
                <div class="col-md-6">

                    <label class="form-label">
                        Travel Start Date <span class="required-star">*</span>
                    </label>

                    <input type="date"
                           name="travel_start_date"
                           class="form-control"
                           value="<?php echo e(old('travel_start_date')); ?>"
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

                <!-- End Date -->
                <div class="col-md-6">

                    <label class="form-label">
                        Travel End Date <span class="required-star">*</span>
                    </label>

                    <input type="date"
                           name="travel_end_date"
                           class="form-control"
                           value="<?php echo e(old('travel_end_date')); ?>"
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

                <!-- Season -->
                <div class="col-md-6">

                    <label class="form-label">Season</label>

                    <select name="season" class="form-select">

                        <option value="">Select Season</option>

                        <?php $__currentLoopData = ['Summer', 'Winter', 'Monsoon', 'All Season']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $season): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($season); ?>"
                                <?php echo e(old('season') == $season ? 'selected' : ''); ?>>
                                <?php echo e($season); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>

                </div>

                <!-- Price -->
                <div class="col-md-6">

                    <label class="form-label">
                        Price Per Person (₹) <span class="required-star">*</span>
                    </label>

                    <div class="input-group">

                        <span class="input-group-text bg-light">₹</span>

                        <input type="number"
                               name="price_per_person"
                               class="form-control"
                               value="<?php echo e(old('price_per_person')); ?>"
                               min="0"
                               step="0.01"
                               placeholder="15000"
                               required>

                    </div>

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

                <!-- Seats -->
                <div class="col-md-6">

                    <label class="form-label">
                        Available Seats <span class="required-star">*</span>
                    </label>

                    <input type="number"
                           name="available_seats"
                           class="form-control"
                           value="<?php echo e(old('available_seats')); ?>"
                           min="0"
                           placeholder="Enter available seats"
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

                <!-- Status -->
                <div class="col-md-6">

                    <label class="form-label">
                        Package Status <span class="required-star">*</span>
                    </label>

                    <select name="status"
                            class="form-select"
                            required>

                        <option value="active"
                            <?php echo e(old('status', 'active') == 'active' ? 'selected' : ''); ?>>
                            Active
                        </option>

                        <option value="inactive"
                            <?php echo e(old('status') == 'inactive' ? 'selected' : ''); ?>>
                            Inactive
                        </option>

                    </select>

                </div>

                <!-- Destination Image Upload -->
                <div class="col-12">

                    <h5 class="section-heading mt-2">
                        <i class="bi bi-image text-primary me-2"></i>
                        Destination Image
                    </h5>

                    <label class="form-label">
                        Upload Destination Photo
                        <span class="required-star">*</span>
                    </label>

                    <input type="file"
                           name="image"
                           id="image"
                           class="form-control"
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           required>

                    <small class="text-muted">
                        Select a clear photo of the destination.
                        Allowed formats: JPG, JPEG, PNG, WEBP. Maximum size: 4 MB.
                    </small>

                    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <div>
                        <img id="imagePreview"
                             src="#"
                             alt="Destination Image Preview">
                    </div>

                </div>

                <!-- Inclusions -->
                <div class="col-12">

                    <label class="form-label">
                        Package Inclusions
                    </label>

                    <textarea name="inclusions"
                              class="form-control"
                              rows="4"
                              placeholder="Example: Hotel, Food, Transport, Sightseeing"><?php echo e(old('inclusions')); ?></textarea>

                    <small class="text-muted">
                        Enter facilities included in this travel package.
                    </small>

                </div>

            </div>

            <!-- Buttons -->
            <div class="d-flex gap-2 flex-wrap mt-4 pt-3 border-top">

                <button type="submit" class="save-btn">
                    <i class="bi bi-check-circle me-1"></i>
                    Save Package
                </button>

                <a href="<?php echo e(route('admin.packages.index')); ?>"
                   class="btn btn-outline-secondary back-btn">

                    <i class="bi bi-arrow-left me-1"></i>
                    Back to Packages

                </a>

            </div>

        </form>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');

        imageInput.addEventListener('change', function (event) {

            const file = event.target.files[0];

            if (!file) {
                imagePreview.style.display = 'none';
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image.');
                imageInput.value = '';
                imagePreview.style.display = 'none';
                return;
            }

            if (file.size > 4 * 1024 * 1024) {
                alert('Image size must be less than 4 MB.');
                imageInput.value = '';
                imagePreview.style.display = 'none';
                return;
            }

            imagePreview.src = URL.createObjectURL(file);
            imagePreview.style.display = 'block';
        });

    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/admin/packages/create.blade.php ENDPATH**/ ?>