<?php $__env->startSection('title', 'Classes'); ?>
<?php $__env->startSection('crumb', 'Classes'); ?>

<?php $__env->startSection('nav_action'); ?>
  <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#joinModal">+ Join class</button>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<main class="container-xxl px-3 px-lg-5 py-4 py-lg-5">
  <?php if($courses->isNotEmpty()): ?>
  <section class="card card-accent mb-4 mb-lg-5">
    <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center gap-3">
      <div class="flex-grow-1">
        <h2 class="h5 fw-bolder mb-1">Study tips</h2>
        <p class="mb-0 text-body-secondary">
          <?php if($lowest): ?>
            <?php echo e($lowest['name']); ?> is your weakest topic (<?php echo e($lowest['mine']); ?>%) in <?php echo e($lowest['course']); ?>. A short practice set could help. Suggestions only; you decide what to apply.
          <?php else: ?>
            Your study tips appear here once some of your work has been scored. Suggestions only; you decide what to apply.
          <?php endif; ?>
        </p>
      </div>
      <a class="btn btn-outline-pup rounded-pill px-4" href="<?php echo e(route('classes.grades', $courses->first())); ?>">View my grades</a>
    </div>
  </section>
  <?php endif; ?>

  <h1 class="h3 fw-bolder mb-3">Your classes</h1>

  <?php if($courses->isEmpty()): ?>
    <div class="card card-body p-4 text-body-secondary">
      You haven't joined a class yet. Ask your instructor for the 7-digit class code, then use <strong>+ Join class</strong>.
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
          <a class="card-link-wrap" href="<?php echo e(route('classes.stream', $c)); ?>">
            <div class="card h-100 overflow-hidden">
              <div class="course-head course-<?php echo e($c->color); ?> p-4">
                <div class="fw-bolder fs-5"><?php echo e($c->name); ?></div>
                <div class="small opacity-75 mt-1"><?php if($c->section): ?> Section <?php echo e($c->section); ?> <?php endif; ?></div>
                <?php if(filled($c->room)): ?>
                  <div class="small opacity-75">Room <?php echo e($c->room); ?></div>
                <?php endif; ?>
              </div>
              <div class="card-body px-4 py-3">
                <div class="small text-body-secondary"><?php echo e($c->instructor->name); ?></div>
                <?php if($c->nextDue): ?>
                  <span class="badge rounded-pill badge-watch mt-3"><?php echo e($c->nextDue->heading()); ?> due <?php echo e($c->nextDue->due_date->format('M j')); ?></span>
                <?php else: ?>
                  <span class="badge rounded-pill badge-ok mt-3">Nothing due</span>
                <?php endif; ?>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  <?php endif; ?>
</main>
<?php echo $__env->make('partials.join-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/classes/student-home.blade.php ENDPATH**/ ?>