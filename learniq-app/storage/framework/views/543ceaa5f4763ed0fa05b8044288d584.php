
<?php $__env->startSection('title', $post->title); ?>
<?php $__env->startSection('crumb', $course->name); ?>

<?php $__env->startPush('styles'); ?>
<style>
  /* Same look as the Classwork filter menu */
  #postMenu { border-radius: 16px; padding: 6px; min-width: 150px; margin-top: 6px; }
  #postMenu .dropdown-item { border-radius: 10px; padding: 7px 12px; font-weight: 500; font-size: .9rem; }
  #postMenu .dropdown-item:hover,
  #postMenu .dropdown-item:focus { background: #F7F3F1; }
  #postMenu .dropdown-item:active { background: var(--pup-maroon, #8B1E2D); color: #fff; font-weight: 600; }
  #postMenu .dropdown-item.item-delete { color: #8A1D17; }
  #postMenu .dropdown-item.item-delete:hover,
  #postMenu .dropdown-item.item-delete:focus { background: #FBE3E1; color: #8A1D17; }
  #postMenu .dropdown-item.item-delete:active { background: #8A1D17; color: #fff; }

  /* Delete confirmation: same card look as the other pop-ups */
  #deleteModal .modal-content { background: #fff; border: 0; border-radius: 28px; padding: 32px 32px 28px; box-shadow: 0 10px 40px rgba(0,0,0,.18); }
  #deleteModal h2 { font-size: 1.5rem; font-weight: 800; letter-spacing: -0.01em; margin: 0 0 8px; }
  #deleteModal .lead-text { color: #6B6566; font-size: .95rem; margin-bottom: 24px; }
  #deleteModal .btn { border-radius: 8px; font-weight: 700; padding: 10px 24px; }
  #deleteModal #confirmDeleteBtn { background: #8A1D17; border-color: #8A1D17; color: #fff; box-shadow: 0 2px 6px rgba(138, 29, 23, .35); }
  #deleteModal #confirmDeleteBtn:hover:not(:disabled) { background: #6E1712; border-color: #6E1712; }
  #deleteModal #confirmDeleteBtn:disabled { opacity: .5; cursor: not-allowed; box-shadow: none; }
  #deleteModal .delete-err { background: #FBE3E1; color: #8A1D17; border-radius: 14px; padding: 10px 14px; font-weight: 600; font-size: .9rem; margin-bottom: 16px; }
  @media (max-width: 480px) { #deleteModal .modal-content { padding: 28px 20px 22px; border-radius: 22px; } }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('tabs'); ?>
  <?php echo $__env->make('partials.tabs', ['active' => 'classwork'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
  $mine = $isInstructor ? null : $post->submissionFor($user->id);
  $myPct = $mine?->percent($post->points);
  $hasQuiz = $post->kind === 'quiz' && $post->questions->isNotEmpty();
  $taken = $mine && $mine->turned_in_at;
  $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
  $avg = $post->averagePercent();
  $opensAt = $post->publish_at && $post->publish_at->isFuture() ? $post->publish_at : null;
  $locked = !$isInstructor && $opensAt !== null;
  $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
?>
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="row g-4 justify-content-center">
    <div class="col-12 col-lg-8">
      <a class="small fw-bold text-decoration-none d-inline-block mb-3" style="color:var(--pup-maroon)" href="<?php echo e(route('classes.classwork', $course)); ?>">&larr; Back to Classwork</a>
      <div class="card"><div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start gap-3">
          <div>
            <div class="small text-body-secondary mb-1"><?php echo e(\Illuminate\Support\Str::headline($post->kind)); ?></div>
            <h1 class="fw-bolder fs-3 mb-1"><?php echo e($post->title); ?></h1>
            <div class="small text-body-secondary">
              <?php echo e($course->instructor->name); ?> · Posted <?php echo e($post->postedAt()->format('M j, Y')); ?>

              <?php if($post->points !== null): ?> · <?php echo e($fmt($post->points)); ?> <?php echo e($post->points == 1 ? 'point' : 'points'); ?> <?php endif; ?>
              <?php if($post->weight !== null): ?> · Weight <?php echo e($fmt($post->weight)); ?>% <?php endif; ?>
            </div>
          </div>
          <?php if($isInstructor): ?>
            <div class="dropdown">
              <button class="btn btn-outline-pup rounded-pill px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More actions">&#8942;</button>
              <ul id="postMenu" class="dropdown-menu dropdown-menu-end border-0 shadow">
                <li><button type="button" class="dropdown-item" id="editBtn">Edit</button></li>
                <li><button type="button" class="dropdown-item item-delete" id="deleteBtn">Delete</button></li>
              </ul>
            </div>
          <?php endif; ?>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3">
          <?php if($post->due_date): ?><span class="badge rounded-pill badge-watch">Due <?php echo e($post->due_date->format('M j, Y')); ?></span><?php endif; ?>
          <?php if($post->topic): ?><span class="badge rounded-pill badge-neutral"><?php echo e($post->topic->name); ?></span><?php endif; ?>
          <?php if($locked): ?><span class="badge rounded-pill badge-neutral">Available <?php echo e($opensAt->format('M j, Y g:i A')); ?></span><?php endif; ?>
          <?php if($isInstructor): ?>
            <?php if($post->publish_at && $post->publish_at->isFuture()): ?>
              <span class="badge rounded-pill badge-neutral">Posts <?php echo e($post->publish_at->format('M j, g:i A')); ?></span>
            <?php endif; ?>
            <span class="badge rounded-pill <?php echo e($post->visibility === 'private' ? 'badge-watch' : 'badge-ok'); ?>"><?php echo e($post->visibility === 'private' ? 'Private' : 'Public'); ?></span>
          <?php endif; ?>
        </div>

        <hr>
        <?php if($locked): ?>
          <p class="text-body-secondary mb-0">This will be available on <?php echo e($opensAt->format('M j, Y')); ?> at <?php echo e($opensAt->format('g:i A')); ?>. The instructions and attachments will appear then.</p>
        <?php else: ?>
          <?php if($post->body): ?><div class="mb-3"><?php echo nl2br(e($post->body)); ?></div><?php endif; ?>
          <?php echo $__env->make('partials.attachments', ['post' => $post], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php if(!empty($post->rubric_json)): ?>
            <h2 class="fs-5 fw-bolder mt-4 mb-2">Grading rubric</h2>
            <div class="table-responsive">
              <table class="table table-sm align-top">
                <thead><tr><th>Criterion</th><th class="text-end">Points</th></tr></thead>
                <tbody>
                  <?php $__currentLoopData = $post->rubric_json; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><div class="fw-bold"><?php echo e($row['criterion']); ?></div><div class="small text-body-secondary"><?php echo e($row['description']); ?></div></td>
                      <td class="text-end"><?php echo e($fmt($row['points'])); ?></td>
                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
          <?php if(!$post->body && $post->attachments->isEmpty() && !$hasQuiz && empty($post->rubric_json)): ?>
            <p class="text-body-secondary mb-0">No instructions were added.</p>
          <?php endif; ?>

          <?php if($hasQuiz): ?>
            <?php $given = $mine?->answers ?? []; ?>
            <hr>
            <?php if($isInstructor): ?>
              <h2 class="fs-5 fw-bolder mb-1">Questions (<?php echo e($post->questions->count()); ?>)</h2>
              <p class="small text-body-secondary mb-3">Students answer these on this page and the quiz is scored automatically. Only you can see the correct answers.</p>
              <?php $__currentLoopData = $post->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="mb-4">
                  <div class="fw-bold mb-2"><?php echo e($i + 1); ?>. <?php echo e($q->question); ?></div>
                  <?php if($q->type === 'mc'): ?>
                    <?php $__currentLoopData = $q->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $oi => $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <div class="small ms-3 mb-1 <?php echo e($oi === (int) $q->answer ? 'fw-bold' : ''); ?>" <?php if($oi === (int) $q->answer): ?> style="color:#1B6B3A" <?php endif; ?>>
                        <?php echo e($letters[$oi] ?? ''); ?>. <?php echo e($opt); ?> <?php if($oi === (int) $q->answer): ?>&#10003; <span class="visually-hidden">(correct)</span><?php endif; ?>
                      </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php elseif($q->type === 'tf'): ?>
                    <div class="small ms-3" style="color:#1B6B3A"><b>Answer:</b> <?php echo e($q->answer ? 'True' : 'False'); ?></div>
                  <?php else: ?>
                    <div class="small ms-3" style="color:#1B6B3A"><b>Accepted:</b> <?php echo e(implode(' / ', (array) $q->answer)); ?></div>
                  <?php endif; ?>
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php elseif(!$taken): ?>
              <h2 class="fs-5 fw-bolder mb-1">Quiz</h2>
              <p class="small text-body-secondary mb-3"><?php echo e($post->questions->count()); ?> <?php echo e($post->questions->count() === 1 ? 'question' : 'questions'); ?>. You can only submit once, so check your answers first.</p>
              <form method="post" action="<?php echo e(route('classes.posts.quiz.submit', [$post->course_id, $post])); ?>"
                    onsubmit="return confirm('Submit your answers? You will not be able to change them afterwards.');">
                <?php echo csrf_field(); ?>
                <?php $__currentLoopData = $post->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <fieldset class="mb-4">
                    <legend class="fw-bold fs-6 mb-2"><?php echo e($i + 1); ?>. <?php echo e($q->question); ?></legend>
                    <?php if($q->type === 'mc'): ?>
                      <?php $__currentLoopData = $q->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $oi => $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="form-check mb-1">
                          <input class="form-check-input" type="radio" name="a[<?php echo e($q->id); ?>]" id="q<?php echo e($q->id); ?>-<?php echo e($oi); ?>" value="<?php echo e($oi); ?>" required>
                          <label class="form-check-label" for="q<?php echo e($q->id); ?>-<?php echo e($oi); ?>"><?php echo e($letters[$oi] ?? ''); ?>. <?php echo e($opt); ?></label>
                        </div>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php elseif($q->type === 'tf'): ?>
                      <?php $__currentLoopData = ['true' => 'True', 'false' => 'False']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $lab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="form-check mb-1">
                          <input class="form-check-input" type="radio" name="a[<?php echo e($q->id); ?>]" id="q<?php echo e($q->id); ?>-<?php echo e($val); ?>" value="<?php echo e($val); ?>" required>
                          <label class="form-check-label" for="q<?php echo e($q->id); ?>-<?php echo e($val); ?>"><?php echo e($lab); ?></label>
                        </div>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                      <input type="text" class="form-control" name="a[<?php echo e($q->id); ?>]" maxlength="300" autocomplete="off" placeholder="Your answer" required aria-label="Answer to question <?php echo e($i + 1); ?>">
                    <?php endif; ?>
                  </fieldset>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <button class="btn btn-primary rounded-pill px-4" type="submit">Submit quiz</button>
              </form>
            <?php else: ?>
              <h2 class="fs-5 fw-bolder mb-3">Your answers</h2>
              <?php $__currentLoopData = $post->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                  $g = $given[$q->id] ?? null;
                  $ok = \App\Services\QuizSupport::isCorrect($q, $g);
                  $show = fn ($v) => $v === null || $v === '' ? 'No answer'
                    : ($q->type === 'mc' ? (($letters[(int) $v] ?? '') . '. ' . ($q->options[(int) $v] ?? ''))
                    : ($q->type === 'tf' ? ($v === 'true' ? 'True' : 'False') : $v));
                  $right = $q->type === 'mc' ? (($letters[(int) $q->answer] ?? '') . '. ' . ($q->options[(int) $q->answer] ?? ''))
                    : ($q->type === 'tf' ? ($q->answer ? 'True' : 'False') : implode(' / ', (array) $q->answer));
                ?>
                <div class="mb-3">
                  <div class="fw-bold mb-1"><?php echo e($i + 1); ?>. <?php echo e($q->question); ?></div>
                  <div class="small ms-3">
                    <span class="badge rounded-pill <?php echo e($ok ? 'badge-ok' : 'badge-watch'); ?>"><?php echo e($ok ? 'Correct' : 'Incorrect'); ?></span>
                    Your answer: <?php echo e($show($g)); ?>

                  </div>
                  <?php if (! ($ok)): ?><div class="small ms-3 text-body-secondary">Correct answer: <?php echo e($right); ?></div><?php endif; ?>
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
          <?php endif; ?>
        <?php endif; ?>
      </div></div>
    </div>

    <aside class="col-12 col-lg-4">
      <div class="card"><div class="card-body p-4">
        <?php if($isInstructor): ?>
          <?php if($post->isGraded()): ?>
            <div class="small text-body-secondary">Turned in</div>
            <div class="fw-bolder fs-3"><?php echo e($post->turnedInCount()); ?> <span class="fs-6 fw-semibold text-body-secondary">of <?php echo e($total); ?></span></div>
            <?php if($avg !== null): ?><span class="badge rounded-pill <?php echo e(\App\Services\InsightService::badgeForPercent((float) $avg)); ?> mt-2">Average <?php echo e($course->grade((float) $avg)); ?></span><?php endif; ?>
            <div class="d-flex flex-wrap gap-2 mt-3">
              <a class="btn btn-primary rounded-pill px-4" href="<?php echo e(route('classes.posts.submissions', [$course, $post])); ?>">View student work</a>
              <a class="btn btn-outline-pup rounded-pill px-4" href="<?php echo e(route('classes.grades', $course)); ?>">Open Grades</a>
            </div>
          <?php else: ?>
            <div class="text-body-secondary">Materials aren't graded.</div>
          <?php endif; ?>
        <?php elseif($post->isGraded()): ?>
          <div class="small text-body-secondary">Your work</div>
          <?php if($myPct !== null): ?>
            <div class="fw-bolder fs-3"><?php echo e($course->grade($myPct)); ?></div>
            <?php if($avg !== null): ?><span class="badge rounded-pill badge-neutral">Class average <?php echo e($course->grade((float) $avg)); ?></span><?php endif; ?>
          <?php elseif($mine && $mine->turned_in_at): ?>
            <span class="badge rounded-pill badge-ok mt-1">Turned in</span>
          <?php else: ?>
            <span class="badge rounded-pill badge-neutral mt-1">Not yet turned in</span>
          <?php endif; ?>

          <?php if($locked): ?>
            <div class="small text-body-secondary mt-3">Opens <?php echo e($opensAt->format('M j, Y')); ?> at <?php echo e($opensAt->format('g:i A')); ?>. You can upload or turn in your work once it's available.</div>
          <?php elseif($hasQuiz && !$taken): ?>
            <div class="small text-body-secondary mt-3">Answer the questions on this page, then press <b>Submit quiz</b>. It is scored automatically.</div>
          <?php elseif($post->kind !== 'material' && !($mine && $mine->turned_in_at)): ?>
            <form method="post" action="<?php echo e(route('classes.posts.turnin', [$post->course_id, $post])); ?>"
                  enctype="multipart/form-data" class="mt-3 d-flex flex-column gap-3">
              <?php echo csrf_field(); ?>
              <?php $__errorArgs = ['submission'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="ai-error small" role="alert"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              <div>
                <label for="file" class="form-label fw-semibold small">Attach a file (max 10 MB)</label>
                <input id="file" type="file" name="file" class="form-control <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <?php if($mine && $mine->file_path): ?><div class="small text-body-secondary mt-1">Current file: <?php echo e($mine->file_name); ?>. Leave empty to keep it.</div><?php endif; ?>
              </div>
              <div>
                <label for="link" class="form-label fw-semibold small">Or paste a link</label>
                <input id="link" type="url" name="link" class="form-control <?php $__errorArgs = ['link'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('link', $mine?->link)); ?>" placeholder="https://">
                <?php $__errorArgs = ['link'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <button class="btn btn-primary rounded-pill px-4" type="submit">Turn in</button>
            </form>
          <?php endif; ?>

          <?php if($mine && $mine->turned_in_at): ?>
            <hr>
            <div class="small text-body-secondary mb-2">Turned in <?php echo e($mine->turned_in_at->format('M j, Y g:i A')); ?></div>
            <?php if($mine->file_path): ?>
              <div class="small mb-1"><a class="fw-bold" href="<?php echo e(route('submissions.download', $mine)); ?>"><?php echo e($mine->file_name); ?></a></div>
            <?php endif; ?>
            <?php if($mine->link): ?>
              <div class="small mb-1"><a href="<?php echo e($mine->link); ?>" target="_blank" rel="noopener noreferrer"><?php echo e($mine->link); ?></a></div>
            <?php endif; ?>
            <?php if($mine->score === null): ?>
              <form method="post" action="<?php echo e(route('classes.posts.unsubmit', [$post->course_id, $post])); ?>" class="mt-3"
                    onsubmit="return confirm('Unsubmit this work? You can edit it and turn it in again.');">
                <?php echo csrf_field(); ?>
                <button class="btn btn-outline-pup rounded-pill px-4" type="submit">Unsubmit</button>
              </form>
            <?php elseif(!$hasQuiz): ?>
              <div class="small text-body-secondary mt-2">This has been graded, so it can't be unsubmitted.</div>
            <?php endif; ?>
          <?php endif; ?>
        <?php else: ?>
          <div class="text-body-secondary">Nothing to turn in for this material.</div>
        <?php endif; ?>
      </div></div>
    </aside>
  </div>
</main>

<?php if($isInstructor): ?>
<div class="modal fade" id="workModal" tabindex="-1" aria-label="Edit classwork" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 720px;">
    <div class="modal-content bg-transparent border-0 shadow-none">
      <iframe id="workFrame" title="Edit classwork" class="w-100 border-0" style="height: 700px; background: transparent;" allowtransparency="true"></iframe>
    </div>
  </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
    <div class="modal-content">
      <h2 id="deleteTitle">Delete this classwork?</h2>
      <p class="lead-text">&ldquo;<?php echo e($post->title); ?>&rdquo; will be removed from the class, and any scores entered for it will be deleted too. This can&rsquo;t be undone.</p>
      <div class="delete-err d-none" id="deleteErr" role="alert">Couldn&rsquo;t delete this classwork. Please try again.</div>
      <div class="d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-outline-pup" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn" id="confirmDeleteBtn">Delete</button>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php if($isInstructor): ?>
<?php $__env->startPush('scripts'); ?>
<script>
  (function () {
    var workModal = document.getElementById('workModal');
    initDialog({ modal: 'workModal', frame: 'workFrame', prefix: 'work',
                 src: "<?php echo e(route('classes.work.edit.dialog', [$course, $post])); ?>" });

    document.getElementById('editBtn').addEventListener('click', function () {
      bootstrap.Modal.getOrCreateInstance(workModal).show();
    });
    // Linked from the Classwork list with ?edit=1
    if (location.search.indexOf('edit=1') !== -1) bootstrap.Modal.getOrCreateInstance(workModal).show();

    // Delete: confirm in a pop-up instead of the browser's confirm box
    var deleteModal = document.getElementById('deleteModal');
    var confirmBtn = document.getElementById('confirmDeleteBtn');
    var deleteErr = document.getElementById('deleteErr');
    document.getElementById('deleteBtn').addEventListener('click', function () {
      deleteErr.classList.add('d-none');
      confirmBtn.disabled = false;
      bootstrap.Modal.getOrCreateInstance(deleteModal).show();
    });
    confirmBtn.addEventListener('click', function () {
      confirmBtn.disabled = true;
      fetch("<?php echo e(route('classes.posts.destroy', [$course, $post])); ?>", {
        method: 'DELETE', credentials: 'same-origin',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
      }).then(function (r) { if (!r.ok) throw new Error('failed'); return r.json(); })
        .then(function (d) { window.location.href = d.url; })
        .catch(function () { confirmBtn.disabled = false; deleteErr.classList.remove('d-none'); });
    });
  })();
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?>

<?php if(!$isInstructor && $post->publish_at && $post->publish_at->isFuture()): ?>
<?php $__env->startPush('scripts'); ?>
<script>
  // Reload once the work becomes available so the turn-in form appears
  setTimeout(function () { location.reload(); }, <?php echo e((int) min(max(now()->diffInMilliseconds($post->publish_at, false), 1000), 2000000000)); ?>);
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/classes/post.blade.php ENDPATH**/ ?>