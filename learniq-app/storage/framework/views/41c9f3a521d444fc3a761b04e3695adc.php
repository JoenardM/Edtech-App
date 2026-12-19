<?php $__env->startSection('title', 'Student work'); ?>
<?php $__env->startSection('crumb', $course->name); ?>

<?php $__env->startSection('tabs'); ?>
  <?php echo $__env->make('partials.tabs', ['active' => 'classwork'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
  $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
  $labels = ['turned_in' => 'Turned in', 'late' => 'Late', 'graded' => 'Graded', 'missing' => 'Missing', 'assigned' => 'Assigned'];
  $badges = ['turned_in' => 'badge-ok', 'late' => 'badge-watch', 'graded' => 'badge-ok', 'missing' => 'badge-risk', 'assigned' => 'badge-neutral'];
  $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
  $sel = $selected;
  $selSub = $sel['sub'] ?? null;
  $quizQs = $post->kind === 'quiz' ? $post->questions()->get() : collect();
?>
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="row g-4 justify-content-center">
    <div class="col-12 col-xl-10">
      <a class="small fw-bold text-decoration-none d-inline-block mb-3" style="color:var(--pup-maroon)" href="<?php echo e(route('classes.posts.show', [$course, $post])); ?>">&larr; Back to <?php echo e($post->title); ?></a>
      <h1 class="fw-bolder fs-3 mb-1"><?php echo e($post->heading()); ?></h1>
      <div class="small text-body-secondary mb-4">
        <?php echo e($counts['turned_in']); ?> turned in · <?php echo e($counts['assigned']); ?> assigned · <?php echo e($counts['missing']); ?> missing
        <?php if($post->points !== null): ?> · <?php echo e($fmt($post->points)); ?> points <?php endif; ?>
      </div>

      <div class="row g-4">
        <div class="col-12 col-lg-4">
          <div class="card"><div class="list-group list-group-flush rounded-4">
            <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <a href="<?php echo e(route('classes.posts.submissions', [$course, $post, 'student' => $r['user']->id])); ?>"
                 class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-2 <?php echo e($sel && $sel['user']->id === $r['user']->id ? 'active-row' : ''); ?>"
                 <?php if($sel && $sel['user']->id === $r['user']->id): ?> style="background:#F9EEEF" aria-current="true" <?php endif; ?>>
                <span class="fw-semibold text-truncate"><?php echo e($r['user']->name); ?></span>
                <span class="badge rounded-pill <?php echo e($badges[$r['state']]); ?>"><?php echo e($labels[$r['state']]); ?></span>
              </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <div class="list-group-item text-body-secondary">No students have joined this class yet.</div>
            <?php endif; ?>
          </div></div>
        </div>

        <div class="col-12 col-lg-8">
          <div class="card"><div class="card-body p-4">
            <?php if(!$sel): ?>
              <p class="text-body-secondary mb-0">Select a student to see their work.</p>
            <?php else: ?>
              <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                <div>
                  <h2 class="fs-5 fw-bolder mb-1"><?php echo e($sel['user']->name); ?></h2>
                  <div class="small text-body-secondary">
                    <?php if($selSub && $selSub->turned_in_at): ?> Turned in <?php echo e($selSub->turned_in_at->format('M j, Y g:i A')); ?> <?php else: ?> Not turned in <?php endif; ?>
                  </div>
                </div>
                <span class="badge rounded-pill <?php echo e($badges[$sel['state']]); ?>"><?php echo e($labels[$sel['state']]); ?></span>
              </div>
              <hr>

              <?php if($selSub && $selSub->file_path): ?>
                <div class="mb-2"><span class="small text-body-secondary d-block">File</span>
                  <a class="fw-bold" href="<?php echo e(route('submissions.download', $selSub)); ?>"><?php echo e($selSub->file_name); ?></a></div>
              <?php endif; ?>
              <?php if($selSub && $selSub->link): ?>
                <div class="mb-2"><span class="small text-body-secondary d-block">Link</span>
                  <a href="<?php echo e($selSub->link); ?>" target="_blank" rel="noopener noreferrer"><?php echo e($selSub->link); ?></a></div>
              <?php endif; ?>

              <?php if($quizQs->isNotEmpty() && $selSub && $selSub->turned_in_at): ?>
                <?php $given = $selSub->answers ?? []; ?>
                <h3 class="fs-6 fw-bolder mb-3">Quiz answers</h3>
                <?php $__currentLoopData = $quizQs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php
                    $g = $given[$q->id] ?? null;
                    $ok = \App\Services\QuizSupport::isCorrect($q, $g);
                    $shown = $g === null || $g === '' ? 'No answer'
                      : ($q->type === 'mc' ? (($letters[(int) $g] ?? '') . '. ' . ($q->options[(int) $g] ?? ''))
                      : ($q->type === 'tf' ? ($g === 'true' ? 'True' : 'False') : $g));
                    $right = $q->type === 'mc' ? (($letters[(int) $q->answer] ?? '') . '. ' . ($q->options[(int) $q->answer] ?? ''))
                      : ($q->type === 'tf' ? ($q->answer ? 'True' : 'False') : implode(' / ', (array) $q->answer));
                  ?>
                  <div class="mb-3">
                    <div class="fw-bold mb-1"><?php echo e($i + 1); ?>. <?php echo e($q->question); ?></div>
                    <div class="small ms-3"><span class="badge rounded-pill <?php echo e($ok ? 'badge-ok' : 'badge-watch'); ?>"><?php echo e($ok ? 'Correct' : 'Incorrect'); ?></span> Answer: <?php echo e($shown); ?></div>
                    <?php if (! ($ok)): ?><div class="small ms-3 text-body-secondary">Correct answer: <?php echo e($right); ?></div><?php endif; ?>
                  </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <hr>
              <?php elseif(!$selSub || !$selSub->turned_in_at): ?>
                <p class="text-body-secondary">Nothing turned in yet.</p>
              <?php endif; ?>

              <form id="scoreForm" class="d-flex align-items-end gap-2 flex-wrap" data-user="<?php echo e($sel['user']->id); ?>">
                <div>
                  <label for="score" class="form-label fw-semibold small mb-1">Score <?php if($post->points !== null): ?>(out of <?php echo e($fmt($post->points)); ?>)<?php endif; ?></label>
                  <input id="score" type="number" min="0" step="any" class="form-control" style="width:140px"
                         value="<?php echo e($selSub && $selSub->score !== null ? $fmt($selSub->score) : ''); ?>">
                </div>
                <button class="btn btn-primary rounded-pill px-4" type="submit" id="saveScore">Save score</button>
                <span class="small" id="scoreMsg" role="status"></span>
              </form>
              <?php if($quizQs->isNotEmpty()): ?>
                <div class="small text-body-secondary mt-2">Quizzes are scored automatically. You can still change the score here.</div>
              <?php endif; ?>
            <?php endif; ?>
          </div></div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  (function () {
    var form = document.getElementById('scoreForm');
    if (!form) return;
    var msg = document.getElementById('scoreMsg'), btn = document.getElementById('saveScore');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var v = document.getElementById('score').value;
      btn.disabled = true; msg.textContent = ''; msg.style.color = '';
      fetch("<?php echo e(route('classes.posts.score', [$course, $post])); ?>", {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ user_id: Number(form.dataset.user), score: v === '' ? null : Number(v) })
      }).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }, function () { return { ok: r.ok, d: {} }; }); })
        .then(function (res) {
          if (res.ok) { msg.style.color = '#1B6B3A'; msg.textContent = 'Saved.'; setTimeout(function () { location.reload(); }, 600); return; }
          var e = res.d.errors; msg.style.color = '#8A1D17';
          msg.textContent = e ? e[Object.keys(e)[0]][0] : "Couldn't save the score.";
        })
        .catch(function () { msg.style.color = '#8A1D17'; msg.textContent = "Couldn't save the score."; })
        .then(function () { btn.disabled = false; });
    });
  })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/classes/submissions.blade.php ENDPATH**/ ?>