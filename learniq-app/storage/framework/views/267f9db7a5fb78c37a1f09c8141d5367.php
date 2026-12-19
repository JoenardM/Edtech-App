<?php $__env->startSection('title', 'Change password'); ?>
<?php $__env->startSection('crumb', 'Change password'); ?>

<?php $__env->startSection('content'); ?>
<main class="container-xxl px-3 px-lg-5 py-4 py-lg-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
      <section class="card">
        <div class="card-body p-4">
          <h1 class="h4 fw-bolder mb-2">Change password</h1>
          <?php if(auth()->user()->must_change_password): ?>
            <p class="text-body-secondary">You're signed in with a temporary password. Please choose your own before continuing.</p>
          <?php endif; ?>
          <form method="post" action="<?php echo e(route('password.update')); ?>" novalidate>
            <?php echo csrf_field(); ?>
            <div class="mb-3">
              <label class="form-label" for="cp-current">Current password</label>
              <input class="form-control form-control-pill <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="cp-current" name="current_password" type="password" autocomplete="current-password" required>
              <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="mb-3">
              <label class="form-label" for="cp-new">New password</label>
              <input class="form-control form-control-pill <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="cp-new" name="password" type="password" autocomplete="new-password" required>
              <div class="form-text">Use at least 8 characters.</div>
              <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="mb-4">
              <label class="form-label" for="cp-confirm">Confirm new password</label>
              <input class="form-control form-control-pill" id="cp-confirm" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>
            <button class="btn btn-primary rounded-pill w-100" type="submit">Update password</button>
          </form>
        </div>
      </section>
    </div>
  </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/account/change-password.blade.php ENDPATH**/ ?>