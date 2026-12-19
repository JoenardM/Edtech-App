<?php $__env->startSection('title', 'Stream'); ?>
<?php $__env->startSection('crumb', $course->name); ?>

<?php if(!$isInstructor): ?>
  <?php $__env->startSection('nav_action'); ?>
    <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#joinModal">+ Join class</button>
  <?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('tabs'); ?>
  <?php echo $__env->make('partials.tabs', ['active' => 'stream'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php $colors = ['#8B1E2D', '#1F6F6B', '#3B4A9E', '#B07A12']; $total = $course->students()->count(); ?>
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="row g-4">
    <!-- Upcoming -->
    <div class="col-12 col-lg-3 d-flex flex-column gap-3">
      <?php if($isInstructor): ?>
        <div class="card">
          <div class="card-body p-4">
            <div class="small text-body-secondary">Class code</div>
            <div class="fw-bolder fs-4" style="letter-spacing:.08em"><?php echo e($course->code); ?></div>
            <?php if(filled($course->room)): ?>
              <div class="small text-body-secondary mt-2">Room</div>
              <div class="fw-semibold"><?php echo e($course->room); ?></div>
            <?php endif; ?>
            <div class="small text-body-secondary mt-1">Share this with students so they can join.</div>
          </div>
        </div>
      <?php elseif(filled($course->room)): ?>
        <div class="card">
          <div class="card-body p-4">
            <div class="small text-body-secondary">Room</div>
            <div class="fw-bolder fs-4"><?php echo e($course->room); ?></div>
          </div>
        </div>
      <?php endif; ?>
      <div class="card">
        <div class="card-body p-4">
          <div class="fw-bold">Upcoming</div>
          <?php $__empty_1 = true; $__currentLoopData = $upcoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="small text-body-secondary mt-2"><?php echo e($u->heading()); ?> · due <?php echo e($u->due_date->format('M j, Y')); ?></div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="small text-body-secondary mt-2">Nothing due soon.</div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Stream -->
    <div class="col-12 <?php echo e($isInstructor ? 'col-lg-6' : 'col-lg-9'); ?> d-flex flex-column gap-3" id="streamFeed">
      <?php if($isInstructor): ?>
        <div class="card">
          <div class="card-body px-4 py-3 d-flex flex-column flex-sm-row align-items-sm-center gap-3">
            <span class="avatar d-none d-sm-inline-flex"><?php echo e($user->initials()); ?></span>
            <label for="announce" class="visually-hidden">Announce something to your class</label>
            <input id="announce" type="text" class="form-control form-control-pill flex-grow-1" placeholder="Announce something to your class" readonly style="cursor:pointer" aria-haspopup="dialog">
          </div>
        </div>
      <?php endif; ?>

      <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card">
          <div class="card-body px-4 py-3 d-flex gap-3">
            <?php if($post->kind === 'announcement'): ?>
              <span class="avatar" style="background:<?php echo e($post->author->avatarColor()); ?>"><?php echo e($post->author->initials()); ?></span>
            <?php else: ?>
              <span class="avatar" <?php if($post->isGraded()): ?> style="background:<?php echo e($colors[$post->id % 4]); ?>" <?php endif; ?>></span>
            <?php endif; ?>
            <div class="flex-grow-1">
              <?php if($post->kind === 'announcement'): ?>
                <div class="fw-bold"><?php echo e($post->author->name); ?></div>
                <div class="small text-body-secondary mb-2">Posted <?php echo e($post->postedAt()->format('M j, Y')); ?></div>
                <div class="mb-2"><?php echo $post->body; ?></div>
              <?php else: ?>
                <div class="fw-bold"><?php echo e($post->heading()); ?></div>
                <div class="small text-body-secondary mb-2">Posted <?php echo e($post->postedAt()->format('M j, Y')); ?><?php if($post->due_date): ?> · Due <?php echo e($post->due_date->format('M j, Y')); ?><?php endif; ?></div>
                <?php if($post->isGraded()): ?>
                  <?php
                    $avg = $post->averagePercent();
                    $mine = $isInstructor ? null : $post->submissionFor($user->id);
                    $myPct = $mine?->percent($post->points);
                  ?>
                  <div class="d-flex flex-wrap gap-2 mb-2">
                    <?php if($isInstructor): ?>
                      <span class="badge rounded-pill badge-neutral"><?php echo e($post->turnedInCount()); ?> of <?php echo e($total); ?> turned in</span>
                      <?php if($avg !== null): ?><span class="badge rounded-pill <?php echo e(\App\Services\InsightService::badgeForPercent((float) $avg)); ?>">Average <?php echo e($avg); ?>%</span><?php endif; ?>
                    <?php elseif($myPct !== null): ?>
                      <span class="badge rounded-pill <?php echo e(\App\Services\InsightService::badgeForPercent($myPct)); ?>">Your score <?php echo e(rtrim(rtrim(number_format($myPct, 1), '0'), '.')); ?>%</span>
                      <?php if($avg !== null): ?><span class="badge rounded-pill badge-neutral">Class average <?php echo e($avg); ?>%</span><?php endif; ?>
                    <?php elseif($mine && $mine->turned_in_at): ?>
                      <span class="badge rounded-pill badge-ok">Turned in</span>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
                <?php if($post->body): ?><div class="small mb-2"><?php echo nl2br(e($post->body)); ?></div><?php endif; ?>
              <?php endif; ?>
              <?php echo $__env->make('partials.attachments', ['post' => $post], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card card-body px-4 py-3 text-body-secondary">
          <?php if($isInstructor): ?> Nothing here yet. Post an announcement or add classwork to get started. <?php else: ?> Your instructor hasn't posted anything yet. <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if($isInstructor): ?>
    <!-- AI Insights -->
    <aside class="col-12 col-lg-3" aria-labelledby="insightsTitle">
      <div class="card insights-panel">
        <div class="card-body p-4 pt-4 d-flex flex-column gap-3">
          <div>
            <h2 class="fw-bolder fs-5 mb-1" id="insightsTitle">AI Insights</h2>
            <div class="panel-sub">Optional</div>
          </div>
          <p class="mb-0" id="streamAiIntro">Want AI to point out weak topics and students who may need support? Get suggestions when you're ready. It's up to you.</p>
          <div id="streamAiLoading" class="d-none d-flex align-items-center gap-3" role="status">
            <span class="spinner-border spinner-border-sm" style="color:var(--pup-maroon)" aria-hidden="true"></span>
            <span class="fw-semibold">Generating…</span>
          </div>
          <div id="streamAiError" class="d-none" role="alert" style="background:#FBE3E1;color:#8A1D17;border-radius:14px;padding:12px 14px;font-weight:600;font-size:.9rem">Couldn't get suggestions right now.</div>
          <div id="streamAiResults" class="d-none flex-column gap-3" aria-live="polite"></div>
          <button class="btn btn-ask" type="button" id="streamAiBtn">Get AI suggestions</button>
          <a class="small fw-bold d-none" id="streamAiMore" href="<?php echo e(route('classes.insights', $course)); ?>" style="color:var(--pup-maroon)">See full AI Insights</a>
        </div>
      </div>
    </aside>
    <?php endif; ?>
  </div>
</main>

<?php if($isInstructor): ?>
<div class="modal fade" id="announceModal" tabindex="-1" aria-label="New announcement" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 560px;">
    <div class="modal-content bg-transparent border-0 shadow-none">
      <iframe id="announceFrame" title="New announcement" class="w-100 border-0" style="height: 560px; background: transparent;" allowtransparency="true"></iframe>
    </div>
  </div>
</div>
<?php else: ?>
  <?php echo $__env->make('partials.join-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php if($isInstructor): ?>
<?php $__env->startPush('scripts'); ?>
<script>
  (function () {
    var trigger = document.getElementById('announce');
    var modalEl = document.getElementById('announceModal');
    var modal = function () { return bootstrap.Modal.getOrCreateInstance(modalEl); };
    trigger.addEventListener('click', function () { modal().show(); });
    trigger.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); modal().show(); } });
    initDialog({ modal: 'announceModal', frame: 'announceFrame', prefix: 'announce',
                 src: "<?php echo e(route('classes.announce.dialog', $course)); ?>", after: function () { trigger.focus(); } });
  })();

  (function () {
    var btn = document.getElementById('streamAiBtn');
    var intro = document.getElementById('streamAiIntro');
    var loading = document.getElementById('streamAiLoading');
    var err = document.getElementById('streamAiError');
    var results = document.getElementById('streamAiResults');
    var more = document.getElementById('streamAiMore');
    function el(tag, cls, text) { var e = document.createElement(tag); if (cls) e.className = cls; if (text) e.textContent = text; return e; }
    btn.addEventListener('click', function () {
      btn.disabled = true; err.classList.add('d-none'); loading.classList.remove('d-none');
      fetch("<?php echo e(route('classes.ai.suggestions', $course)); ?>", { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
        .then(function (r) { if (!r.ok) throw new Error('failed'); return r.json(); })
        .then(function (d) {
          results.innerHTML = '';
          d.suggestions.slice(0, 3).forEach(function (s) {
            var box = el('div', 'insight');
            box.appendChild(el('span', 'tag', s.tag)); box.appendChild(document.createElement('br'));
            box.appendChild(el('strong', '', s.title + '. ')); box.appendChild(document.createTextNode(s.why));
            results.appendChild(box);
          });
          results.appendChild(el('div', 'rule-note', 'AI-generated ideas based on class results. You decide what to do.'));
          loading.classList.add('d-none'); intro.classList.add('d-none');
          results.classList.remove('d-none'); results.classList.add('d-flex');
          more.classList.remove('d-none'); btn.textContent = 'Regenerate'; btn.disabled = false;
        })
        .catch(function () { loading.classList.add('d-none'); err.classList.remove('d-none'); btn.disabled = false; });
    });
  })();
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/classes/stream.blade.php ENDPATH**/ ?>