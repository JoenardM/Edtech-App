<?php $__env->startSection('title', 'People'); ?>
<?php $__env->startSection('crumb', $course->name); ?>

<?php if(!$isInstructor): ?>
  <?php $__env->startSection('nav_action'); ?>
    <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#joinModal">+ Join class</button>
  <?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('tabs'); ?>
  <?php echo $__env->make('partials.tabs', ['active' => 'people'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9">
      <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <h1 class="fw-bolder fs-4 mb-0">People</h1>
        <div>
          <label for="search" class="visually-hidden">Search people</label>
          <input id="search" type="text" class="form-control form-control-pill" placeholder="Search people">
        </div>
      </div>
      <div class="d-flex flex-column gap-3">
        <section class="card">
          <div class="px-4 py-3 d-flex align-items-center justify-content-between">
            <h2 class="fw-bolder fs-5 mb-0">Teachers</h2>
            <span class="badge rounded-pill badge-risk">1</span>
          </div>
          <ul class="list-unstyled mb-0">
            <li class="card-body border-top px-4 py-3 d-flex gap-3" data-person>
              <span class="avatar" style="background:<?php echo e($teacher->avatarColor()); ?>"><?php echo e($teacher->initials()); ?></span>
              <div>
                <div class="fw-bold"><?php echo e($teacher->name); ?></div>
                <div class="small text-body-secondary mb-2">Instructor</div>
                <span class="badge rounded-pill badge-neutral">Teacher</span>
              </div>
            </li>
          </ul>
        </section>
        <section class="card">
          <div class="px-4 py-3 d-flex align-items-center justify-content-between">
            <h2 class="fw-bolder fs-5 mb-0"><?php echo e($isInstructor ? 'Students' : 'Classmates'); ?></h2>
            <span class="badge rounded-pill badge-neutral"><?php echo e($students->count()); ?></span>
          </div>
          <ul class="list-unstyled mb-0">
            <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <li class="card-body border-top px-4 py-3 d-flex align-items-center gap-3" data-person>
                <span class="avatar" style="background:<?php echo e($s->avatarColor()); ?>"><?php echo e($s->initials()); ?></span>
                <div>
                  <div class="fw-bold"><?php echo e($s->name); ?></div>
                  <?php if($isInstructor): ?><div class="small text-body-secondary"><?php echo e($s->email); ?></div><?php endif; ?>
                </div>
              </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <li class="card-body border-top px-4 py-3 text-body-secondary">No students have joined yet.<?php if($isInstructor): ?> Share the class code <strong><?php echo e($course->code); ?></strong>.<?php endif; ?></li>
            <?php endif; ?>
          </ul>
        </section>
        <div id="none" class="card card-body px-4 py-3 text-body-secondary d-none">No one found.</div>
      </div>
    </div>
  </div>
</main>
<?php if(!$isInstructor): ?> <?php echo $__env->make('partials.join-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  (function () {
    var input = document.getElementById('search');
    var none = document.getElementById('none');
    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase(), shown = 0;
      document.querySelectorAll('[data-person]').forEach(function (li) {
        var hit = li.textContent.toLowerCase().indexOf(q) !== -1;
        li.classList.toggle('d-none', !hit);
        if (hit) shown++;
      });
      none.classList.toggle('d-none', shown > 0);
    });
  })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/classes/people.blade.php ENDPATH**/ ?>