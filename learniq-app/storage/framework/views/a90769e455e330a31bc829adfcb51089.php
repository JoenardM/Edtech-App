<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo $__env->yieldContent('title'); ?> – PUP LearnIQ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/pages.css')); ?>">
  <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
<nav class="navbar bg-white border-bottom px-3 px-lg-4">
  <div class="container-fluid gap-3">
    <a class="navbar-brand me-0" href="<?php echo e(route('classes.index')); ?>">PUP LearnIQ</a>
    <span class="fw-semibold d-none d-sm-inline"><?php echo $__env->yieldContent('crumb'); ?></span>
    <div class="ms-auto d-flex align-items-center gap-3">
      <?php echo $__env->yieldContent('nav_action'); ?>
      <div class="dropdown">
        <button class="avatar border-0 p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu"><?php echo e(auth()->user()->initials()); ?></button>
        <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
          <li class="px-3 py-1 small text-body-secondary"><?php echo e(auth()->user()->name); ?></li>
          <?php if(auth()->user()->isDean()): ?>
            <li><a class="dropdown-item" href="<?php echo e(route('dean.professors')); ?>">Manage professors</a></li>
          <?php else: ?>
            <li><a class="dropdown-item" href="<?php echo e(route('classes.index')); ?>">Your classes</a></li>
          <?php endif; ?>
          <li><a class="dropdown-item" href="<?php echo e(route('password.change')); ?>">Change password</a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form method="post" action="<?php echo e(route('logout')); ?>">
              <?php echo csrf_field(); ?>
              <button class="dropdown-item" type="submit">Sign out</button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>
<?php echo $__env->yieldContent('tabs'); ?>
<?php if(session('status')): ?>
  <div class="container-xxl px-3 px-lg-5 pt-3">
    <div class="alert alert-success mb-0" role="status"><?php echo e(session('status')); ?></div>
  </div>
<?php endif; ?>
<?php echo $__env->yieldContent('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo e(asset('js/dialogs.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/layouts/app.blade.php ENDPATH**/ ?>