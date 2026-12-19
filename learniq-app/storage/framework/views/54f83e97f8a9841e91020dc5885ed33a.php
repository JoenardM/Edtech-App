<?php $__env->startSection('title', 'Professors'); ?>
<?php $__env->startSection('crumb', 'Dean · Professors'); ?>

<?php $__env->startSection('content'); ?>
<main class="container-xxl px-3 px-lg-5 py-4 py-lg-5">

  <?php if(session('credentials')): ?>
    <div class="alert alert-warning" role="alert">
      <div class="fw-bold mb-1">Temporary login — shown once</div>
      <div>Email: <strong><?php echo e(session('credentials')['email']); ?></strong></div>
      <div>Password: <strong class="user-select-all"><?php echo e(session('credentials')['password']); ?></strong></div>
      <div class="small mt-1">Give this to the professor. They will be asked to set their own password on first sign-in.</div>
    </div>
  <?php endif; ?>

  <?php if($errors->has('delete')): ?>
    <div class="alert alert-danger" role="alert"><?php echo e($errors->first('delete')); ?></div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-12 col-lg-4">
      <section class="card">
        <div class="card-body p-4">
          <h1 class="h5 fw-bolder mb-3">Add a professor</h1>
          <form method="post" action="<?php echo e(route('dean.professors.store')); ?>" novalidate>
            <?php echo csrf_field(); ?>
            <div class="mb-3">
              <label class="form-label" for="p-name">Full name</label>
              <input class="form-control form-control-pill <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="p-name" name="name" value="<?php echo e(old('name')); ?>" required>
              <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="mb-3">
              <label class="form-label" for="p-email">Email</label>
              <input class="form-control form-control-pill <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="p-email" name="email" type="email" value="<?php echo e(old('email')); ?>" required>
              <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="mb-4">
              <label class="form-label" for="p-password">Temporary password <span class="text-body-secondary fw-normal">(optional)</span></label>
              <input class="form-control form-control-pill <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="p-password" name="password" type="text" autocomplete="off">
              <div class="form-text">Leave blank to generate one. At least 8 characters if you type one.</div>
              <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <button class="btn btn-primary rounded-pill w-100" type="submit">Create professor account</button>
          </form>
        </div>
      </section>
    </div>

    <div class="col-12 col-lg-8">
      <section class="card">
        <div class="card-body p-4">
          <h2 class="h5 fw-bolder mb-3">Professors (<?php echo e($professors->count()); ?>)</h2>
          <?php if($professors->isEmpty()): ?>
            <p class="text-body-secondary mb-0">No professor accounts yet. Add one on the left.</p>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr><th>Name</th><th>Email</th><th class="text-center">Classes</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                  <?php $__currentLoopData = $professors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td class="fw-semibold"><?php echo e($p->name); ?></td>
                      <td><?php echo e($p->email); ?></td>
                      <td class="text-center"><?php echo e($p->taught_courses_count); ?></td>
                      <td>
                        <?php if($p->must_change_password): ?>
                          <span class="badge text-bg-warning">Awaiting first sign-in</span>
                        <?php else: ?>
                          <span class="badge text-bg-success">Active</span>
                        <?php endif; ?>
                      </td>
                      <td class="text-end text-nowrap">
                        <form class="d-inline" method="post" action="<?php echo e(route('dean.professors.reset', $p)); ?>"
                              onsubmit="return confirm('Reset the password for <?php echo e(e($p->name)); ?>?')">
                          <?php echo csrf_field(); ?>
                          <button class="btn btn-sm btn-outline-pup rounded-pill" type="submit">Reset password</button>
                        </form>
                        <form class="d-inline" method="post" action="<?php echo e(route('dean.professors.destroy', $p)); ?>"
                              onsubmit="return confirm('Remove <?php echo e(e($p->name)); ?>? This cannot be undone.')">
                          <?php echo csrf_field(); ?>
                          <?php echo method_field('DELETE'); ?>
                          <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit" <?php if($p->taught_courses_count > 0): echo 'disabled'; endif; ?> title="<?php echo e($p->taught_courses_count > 0 ? 'Has classes' : 'Remove account'); ?>">Remove</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/dean/professors.blade.php ENDPATH**/ ?>