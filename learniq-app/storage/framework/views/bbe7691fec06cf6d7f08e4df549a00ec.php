<?php $__env->startSection('title', 'Study tips'); ?>
<?php $__env->startSection('crumb', $course->name); ?>

<?php $__env->startSection('nav_action'); ?>
  <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#joinModal">+ Join class</button>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('tabs'); ?>
  <?php echo $__env->make('partials.tabs', ['active' => 'studytips'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
  $bar = fn ($p) => $p < 60 ? '#8A1D17' : ($p < 75 ? '#B07A12' : '#1E5C40');
  $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, '.', ''), '0'), '.');
  $recent = $mine['rows']->filter(fn ($r) => $r['percent'] !== null)->take(-5);
?>
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="mb-4">
    <h1 class="fw-bolder fs-4 mb-1">Study tips</h1>
    <p class="muted mb-0">Your results from quizzes and other work. Study tips are optional and only appear when you ask for them.</p>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-12 col-md-4">
      <div class="card h-100"><div class="card-body p-4">
        <div class="stat-label">Your average</div>
        <div class="stat-value mt-2"><?php echo e($mine['avg'] !== null ? $mine['avg'] . '%' : '–'); ?></div>
        <div class="mt-2"><span class="badge rounded-pill <?php echo e($mine['status']['badge']); ?>"><?php echo e($mine['status']['label']); ?></span></div>
      </div></div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card h-100"><div class="card-body p-4">
        <div class="stat-label">Lowest topic</div>
        <div class="stat-value mt-2"><?php echo e($mine['lowest']['name'] ?? '–'); ?></div>
        <div class="mt-2">
          <?php if($mine['lowest']): ?>
            <span class="badge rounded-pill <?php echo e(\App\Services\InsightService::badgeForPercent((float) $mine['lowest']['mine'])); ?>">Your score <?php echo e($mine['lowest']['mine']); ?>%</span>
            <span class="badge rounded-pill badge-neutral">Class <?php echo e($mine['lowest']['class']); ?>%</span>
          <?php else: ?>
            <span class="badge rounded-pill badge-neutral">No topic scores yet</span>
          <?php endif; ?>
        </div>
      </div></div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card h-100"><div class="card-body p-4">
        <div class="stat-label">Coming up</div>
        <div class="stat-value mt-2 fs-4"><?php echo e($mine['next'] ? $mine['next']->heading() : 'Nothing due'); ?></div>
        <div class="mt-2"><?php if($mine['next']): ?><span class="badge rounded-pill badge-neutral">Due <?php echo e($mine['next']->due_date->format('M j, Y')); ?></span><?php endif; ?></div>
      </div></div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-12 col-lg-7 d-flex flex-column gap-4">
      <section class="card" aria-labelledby="topicsTitle">
        <div class="card-body p-4">
          <h2 class="fw-bolder fs-5 mb-1" id="topicsTitle">Your topics</h2>
          <p class="small muted mb-4">Your score compared with the class average. Lowest first.</p>
          <?php $__empty_1 = true; $__currentLoopData = $mine['topics']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="topic-row">
              <div class="d-flex justify-content-between mb-1"><span class="fw-semibold"><?php echo e($t['name']); ?></span><span class="fw-bold"><?php echo e($t['mine']); ?>%</span></div>
              <div class="progress" role="progressbar" aria-label="<?php echo e($t['name']); ?> score" aria-valuenow="<?php echo e($t['mine']); ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar" style="width:<?php echo e($t['mine']); ?>%;background:<?php echo e($bar($t['mine'])); ?>"></div>
              </div>
              <div class="small muted mt-1"><?php echo e($t['detail']); ?> · Class average <?php echo e($t['class']); ?>%</div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="muted mb-0">No topic scores yet.</p>
          <?php endif; ?>
        </div>
      </section>

      <section class="card" aria-labelledby="scoresTitle">
        <div class="card-body p-4">
          <h2 class="fw-bolder fs-5 mb-4" id="scoresTitle">Recent scores</h2>
          <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $st = \App\Services\InsightService::status((float) $r['percent']); ?>
            <div class="score-row"><div class="flex-grow-1 fw-semibold"><?php echo e($r['post']->heading()); ?></div><span class="fw-bolder"><?php echo e($fmt($r['percent'])); ?>%</span><span class="badge rounded-pill <?php echo e($st['badge']); ?>"><?php echo e($st['label']); ?></span></div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="muted mb-0">Scores will show here once your instructor enters them.</p>
          <?php endif; ?>
          <a class="d-inline-block mt-3 fw-bold small" style="color:var(--pup-maroon)" href="<?php echo e(route('classes.grades', $course)); ?>">View all in Grades</a>
        </div>
      </section>
    </div>

    <aside class="col-12 col-lg-5" aria-labelledby="tipsTitle">
      <div class="card">
        <div class="card-body p-4 d-flex flex-column gap-3">
          <div>
            <h2 class="fw-bolder fs-5 mb-1" id="tipsTitle">Study tips</h2>
            <p class="small muted mb-0">Optional ideas to help you keep up with your topics and coursework.</p>
          </div>
          <div id="aiIntro" class="ai-optin">
            <p class="mb-3">Want ideas on what to study next? Tips are built from your results. It's up to you whether to use them.</p>
            <button type="button" class="btn btn-solid" id="getBtn">Get study tips</button>
            <p class="small muted mt-3 mb-0">Only your scores are used to make the tips.</p>
          </div>
          <div id="aiLoading" class="d-none d-flex align-items-center gap-3 py-2" role="status">
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            <span class="fw-semibold">Generating tips…</span>
          </div>
          <div id="aiError" class="d-none ai-error" role="alert">
            Couldn't get tips right now.
            <button type="button" class="btn btn-outline-pup btn-plain ms-2" id="retryBtn" style="min-height:36px; padding:4px 14px;">Try again</button>
          </div>
          <div id="aiResults" class="d-none flex-column gap-3" aria-live="polite"></div>
          <div id="aiFooter" class="d-none">
            <p class="small muted">Ideas based on your results. You decide what to do.</p>
            <div class="d-flex flex-wrap justify-content-end gap-2">
              <button type="button" class="btn btn-outline-pup btn-plain" id="hideBtn">Hide tips</button>
              <button type="button" class="btn btn-solid" id="regenBtn">Regenerate</button>
            </div>
          </div>
        </div>
      </div>
    </aside>
  </div>
</main>
<?php echo $__env->make('partials.join-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php echo $__env->make('partials.ai-tips-script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/classes/studytips.blade.php ENDPATH**/ ?>