<?php $__env->startSection('title', 'Classwork'); ?>
<?php $__env->startSection('crumb', $course->name); ?>

<?php if(!$isInstructor): ?>
  <?php $__env->startSection('nav_action'); ?>
    <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#joinModal">+ Join class</button>
  <?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('tabs'); ?>
  <?php echo $__env->make('partials.tabs', ['active' => 'classwork'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php $total = $course->students()->count(); ?>
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9">
      <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <h1 class="fw-bolder fs-4 mb-0">Classwork</h1>
        <div class="d-flex align-items-center gap-2">
          <?php if($isInstructor): ?>
            <button class="btn btn-primary rounded-pill px-4 text-nowrap" type="button" data-bs-toggle="modal" data-bs-target="#workModal">+ Create</button>
          <?php endif; ?>
          <div class="dropdown" style="width:150px;">
            <button id="filterBtn" class="btn btn-outline-pup rounded-pill px-4 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span id="filterLabel">All classwork</span>
            </button>
            <ul id="filterMenu" class="dropdown-menu dropdown-menu-end border-0 shadow">
              <li><button type="button" class="dropdown-item active" data-filter="all">All classwork</button></li>
              <li><button type="button" class="dropdown-item" data-filter="upcoming">Upcoming</button></li>
              <li><button type="button" class="dropdown-item" data-filter="assignment">Assignments</button></li>
              <li><button type="button" class="dropdown-item" data-filter="quiz">Quizzes</button></li>
              <li><button type="button" class="dropdown-item" data-filter="material">Materials</button></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="d-flex flex-column gap-3">
        <?php $__currentLoopData = [
          ['id' => 'upcoming', 'title' => 'Upcoming', 'type' => 'upcoming quiz assignment', 'items' => $upcoming, 'risk' => true, 'empty' => $isInstructor ? 'Nothing scheduled.' : 'Nothing due soon.'],
          ['id' => 'assignments', 'title' => 'Assignments', 'type' => 'assignment', 'items' => $assignments, 'risk' => false, 'empty' => 'No assignments yet.'],
          ['id' => 'quizzes', 'title' => 'Quizzes', 'type' => 'quiz', 'items' => $quizzes, 'risk' => false, 'empty' => 'No quizzes yet.'],
          ['id' => 'materials', 'title' => 'Materials', 'type' => 'material', 'items' => $materials, 'risk' => false, 'empty' => 'No materials yet.'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <section class="card" data-type="<?php echo e($sec['type']); ?>" <?php if($sec['id'] === 'upcoming'): ?> id="upcomingSection" <?php endif; ?>>
            <button class="btn w-100 text-start px-4 py-3 d-flex align-items-center justify-content-between"
                    type="button" data-bs-toggle="collapse" data-bs-target="#sec-<?php echo e($sec['id']); ?>" aria-expanded="true">
              <span class="fw-bolder fs-5"><?php echo e($sec['title']); ?></span>
              <span class="badge rounded-pill <?php echo e($sec['risk'] && $sec['items']->count() ? 'badge-risk' : 'badge-neutral'); ?>"><?php echo e($sec['items']->count()); ?></span>
            </button>
            <div id="sec-<?php echo e($sec['id']); ?>" class="collapse show">
              <?php $__empty_1 = true; $__currentLoopData = $sec['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php echo $__env->make('partials.work-row', ['post' => $post, 'total' => $total], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="card-body border-top px-4 py-3 text-body-secondary"><?php echo e($sec['empty']); ?></div>
              <?php endif; ?>
            </div>
          </section>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</main>

<?php if($isInstructor): ?>
<div class="modal fade" id="workModal" tabindex="-1" aria-label="Create classwork" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 720px;">
    <div class="modal-content bg-transparent border-0 shadow-none">
      <iframe id="workFrame" title="Create classwork" class="w-100 border-0" style="height: 700px; background: transparent;" allowtransparency="true"></iframe>
    </div>
  </div>
</div>
<?php else: ?>
  <?php echo $__env->make('partials.join-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  // Filter sections by type
  (function () {
    var items = document.querySelectorAll('#filterMenu .dropdown-item');
    var label = document.getElementById('filterLabel');
    items.forEach(function (item) {
      item.addEventListener('click', function () {
        var v = item.dataset.filter;
        items.forEach(function (i) { i.classList.toggle('active', i === item); });
        label.textContent = item.textContent;
        document.querySelectorAll('section[data-type]').forEach(function (sec) {
          sec.classList.toggle('d-none', v !== 'all' && sec.dataset.type.split(' ').indexOf(v) === -1);
        });
      });
    });
  })();
</script>
<?php if($isInstructor): ?>
<script>
  var CLASS_TOPICS = <?php echo json_encode($topics, 15, 512) ?>;
  var CLASS_POSTS = <?php echo json_encode($reusable, 15, 512) ?>;
  initDialog({ modal: 'workModal', frame: 'workFrame', prefix: 'work', src: function () {
    return "<?php echo e(route('classes.work.dialog', $course)); ?>?topics=" + encodeURIComponent(JSON.stringify(CLASS_TOPICS))
         + "&posts=" + encodeURIComponent(JSON.stringify(CLASS_POSTS));
  } });
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/classes/classwork.blade.php ENDPATH**/ ?>