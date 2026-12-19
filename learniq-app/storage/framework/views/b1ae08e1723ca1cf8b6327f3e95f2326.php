<?php $__env->startSection('title', 'Grades'); ?>
<?php $__env->startSection('crumb', $course->name); ?>

<?php if(!$isInstructor): ?>
  <?php $__env->startSection('nav_action'); ?>
    <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#joinModal">+ Join class</button>
  <?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('tabs'); ?>
  <?php echo $__env->make('partials.tabs', ['active' => 'grades'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
  $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, '.', ''), '0'), '.');
  $status = fn ($p) => \App\Services\InsightService::status($p === null ? null : (float) $p);
?>
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
<?php if($isInstructor): ?>
  <?php
    $rows = $stats['students'];
    $posts = $stats['posts'];
    $selected = $rows->first(fn ($r) => $r['status']['key'] === 'risk') ?? $rows->first();
  ?>
  <div class="row g-4">
    <div class="col-12 col-lg-8">
      <div class="card mb-3">
        <div class="card-body p-3 p-lg-4">
          <form method="POST" action="<?php echo e(route('classes.grading.update', $course)); ?>" class="d-flex flex-wrap align-items-end gap-3">
            <?php echo csrf_field(); ?>
            <div class="flex-grow-1" style="min-width:240px">
              <label for="gradingSystem" class="fw-bold small mb-1">Grading system</label>
              <select id="gradingSystem" name="grading_system" class="form-select">
                <?php $__currentLoopData = \App\Services\GradingSystem::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $gs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($key); ?>" <?php if(\App\Services\GradingSystem::normalize($course->grading_system) === $key): echo 'selected'; endif; ?>><?php echo e($gs['label']); ?> (<?php echo e($gs['note']); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
            <button type="submit" class="btn btn-primary rounded-pill px-4">Save</button>

            <div class="w-100 d-none" id="customScale">
              <div class="small text-body-secondary mb-2">A score gets the highest grade whose starting percentage it reaches. The lowest grade must start at 0.</div>
              <table class="table table-sm mb-2" style="max-width:420px">
                <thead><tr><th>Grade</th><th>From %</th><th><span class="visually-hidden">Remove</span></th></tr></thead>
                <tbody id="scaleRows">
                  <?php $__currentLoopData = old('custom_grades', $course->custom_grades ?: \App\Services\GradingSystem::CUSTOM_DEFAULT); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><input class="form-control form-control-sm" name="custom_grades[<?php echo e($i); ?>][label]" value="<?php echo e($row['label'] ?? ''); ?>" maxlength="10" required aria-label="Grade"></td>
                      <td><input class="form-control form-control-sm" type="number" name="custom_grades[<?php echo e($i); ?>][min]" value="<?php echo e($row['min'] ?? ''); ?>" min="0" max="100" step="any" required aria-label="From percent"></td>
                      <td><button type="button" class="btn btn-sm btn-link text-danger" data-remove aria-label="Remove row">&#10005;</button></td>
                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
              </table>
              <button type="button" class="btn btn-outline-pup btn-sm rounded-pill px-3" id="scaleAdd">+ Add grade</button>
            </div>
            <?php if($errors->any()): ?><div class="w-100 small fw-semibold" style="color:#8A1D17" role="alert"><?php echo e($errors->first()); ?></div><?php endif; ?>
          </form>
          <script>
            (function () {
              var select = document.getElementById('gradingSystem'), box = document.getElementById('customScale');
              var rows = document.getElementById('scaleRows'), next = 100;
              function toggle() {
                var on = select.value === 'custom';
                box.classList.toggle('d-none', !on);
                // Hidden fields are disabled so they never block saving another system
                box.querySelectorAll('input').forEach(function (i) { i.disabled = !on; });
              }
              select.addEventListener('change', toggle);
              rows.addEventListener('click', function (e) {
                if (e.target.closest('[data-remove]') && rows.children.length > 2) e.target.closest('tr').remove();
              });
              document.getElementById('scaleAdd').addEventListener('click', function () {
                if (rows.children.length >= 20) return;
                var tr = rows.lastElementChild.cloneNode(true), n = next++;
                tr.querySelectorAll('input').forEach(function (i) { i.value = ''; i.name = i.name.replace(/\[\d+\]/, '[' + n + ']'); });
                rows.appendChild(tr);
              });
              toggle();
            })();
          </script>
          <div class="small text-body-secondary mt-2">
            Scores are still entered in points; grades and averages are shown in this system.
            <?php echo e($stats['weighted'] ? 'Averages are weighted by each item’s weight.' : 'No weights set, so averages are the regular average (sum of grades ÷ number of grades). Add a weight when you create or edit classwork to use a weighted average.'); ?>

          </div>
        </div>
      </div>
      <div class="card overflow-hidden">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th scope="col">Student</th>
                <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <th scope="col" title="<?php echo e($post->heading()); ?>"><?php echo e(\Illuminate\Support\Str::limit($post->title, 16)); ?>

                    <div class="small fw-normal text-body-secondary"><?php echo e($post->points ? '/ ' . $fmt($post->points) : 'no points'); ?><?php if($post->weight !== null): ?> · <?php echo e($fmt($post->weight)); ?>%<?php endif; ?></div></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <th scope="col">Average</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="student-select" style="cursor:pointer"
                    data-name="<?php echo e($row['user']->name); ?>" data-note="<?php echo e($row['suggestion']); ?>"
                    data-status="<?php echo e($row['status']['label']); ?>" data-avg="<?php echo e($course->grade($row['avg'])); ?>">
                  <th scope="row" class="fw-semibold"><?php echo e($row['user']->name); ?></th>
                  <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $sub = $post->submissionFor($row['user']->id); $pct = $sub?->percent($post->points); ?>
                    <td>
                      <input type="number" min="0" step="any" <?php if($post->points): ?> max="<?php echo e($post->points); ?>" <?php endif; ?>
                             class="form-control form-control-sm score-input" style="width:84px"
                             value="<?php echo e($sub && $sub->score !== null ? $fmt($sub->score) : ''); ?>"
                             data-post="<?php echo e($post->id); ?>" data-user="<?php echo e($row['user']->id); ?>"
                             aria-label="Score for <?php echo e($row['user']->name); ?> on <?php echo e($post->title); ?>">
                      <?php if($pct !== null): ?><div class="small text-body-secondary"><?php echo e($course->grade($pct)); ?></div><?php endif; ?>
                    </td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <td class="fw-bolder"><?php echo e($course->grade($row['avg'])); ?></td>
                  <td><span class="badge rounded-pill <?php echo e($row['status']['badge']); ?>"><?php echo e($row['status']['label']); ?></span></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="<?php echo e($posts->count() + 3); ?>" class="text-body-secondary px-4 py-4">No students have joined yet. Share the class code <strong><?php echo e($course->code); ?></strong>.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php if($posts->isEmpty()): ?>
        <p class="small text-body-secondary mt-3 mb-0">No graded work yet. Create a quiz or assignment under Classwork, then enter scores here.</p>
      <?php else: ?>
        <p class="small text-body-secondary mt-3 mb-0">Type a score (in points) and press Tab or Enter to save it.</p>
      <?php endif; ?>
    </div>
    <aside class="col-12 col-lg-4">
      <div class="card">
        <div class="card-body p-4">
          <div class="small text-body-secondary">Selected student</div>
          <div class="fw-bolder fs-4 mt-1 mb-3" id="selName"><?php echo e($selected['user']->name ?? '–'); ?></div>
          <div class="ai-box"><strong>Suggestion:</strong> <span id="selNote"><?php echo e($selected['suggestion'] ?? 'No students yet.'); ?></span></div>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <a class="btn btn-outline-pup rounded-pill px-4" href="<?php echo e(route('classes.insights', $course)); ?>">View AI Insights</a>
          </div>
        </div>
      </div>
    </aside>
  </div>
<?php else: ?>
  <div class="row g-4">
    <div class="col-12 col-lg-8">
      <div class="card overflow-hidden">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr><th scope="col">Quiz</th><th scope="col">Your score</th><th scope="col">Class average</th><th scope="col">Status</th></tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $mine['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $st = $status($r['percent']); ?>
                <tr>
                  <th scope="row" class="fw-semibold"><?php echo e($r['post']->heading()); ?><?php if($r['post']->weight !== null): ?><div class="small fw-normal text-body-secondary">Weight <?php echo e($fmt($r['post']->weight)); ?>%</div><?php endif; ?></th>
                  <?php if($r['percent'] !== null): ?>
                    <td class="fw-bolder"><?php echo e($course->grade($r['percent'])); ?></td>
                    <td><?php echo e($course->grade($r['classAvg'] !== null ? (float) $r['classAvg'] : null)); ?></td>
                    <td><span class="badge rounded-pill <?php echo e($st['badge']); ?>"><?php echo e($st['label']); ?></span></td>
                  <?php else: ?>
                    <td class="text-body-secondary"><?php echo e($r['complete'] ? 'Turned in' : 'Not taken yet'); ?></td>
                    <td class="text-body-secondary">–</td>
                    <td><span class="badge rounded-pill badge-neutral"><?php echo e($r['complete'] ? 'Waiting for score' : ($r['post']->due_date ? 'Due ' . $r['post']->due_date->format('M j') : 'Not yet')); ?></span></td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-body-secondary px-4 py-4">No graded work has been posted yet.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <aside class="col-12 col-lg-4">
      <div class="card">
        <div class="card-body p-4">
          <div class="small text-body-secondary">Your average</div>
          <div class="fw-bolder fs-4 mt-1"><?php echo e($course->grade($mine['avg'] !== null ? (float) $mine['avg'] : null)); ?></div>
          <div class="small text-body-secondary mb-3"><?php echo e($course->gradingLabel()); ?> · <?php echo e($mine['weighted'] ? 'weighted average' : 'regular average'); ?></div>
          <?php if($tip): ?>
            <div class="ai-box"><strong>Study tip:</strong> <?php echo e($tip['why']); ?> <?php echo e($tip['tips'][0] ?? ''); ?></div>
          <?php endif; ?>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <a class="btn btn-outline-pup rounded-pill px-4" href="<?php echo e(route('classes.studytips', $course)); ?>">More study tips</a>
          </div>
        </div>
      </div>
    </aside>
  </div>
  <?php echo $__env->make('partials.join-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php if($isInstructor): ?>
<?php $__env->startPush('scripts'); ?>
<script>
  (function () {
    document.querySelectorAll('tr.student-select').forEach(function (tr) {
      tr.addEventListener('click', function () {
        document.getElementById('selName').textContent = tr.dataset.name;
        document.getElementById('selNote').textContent = tr.dataset.note;
      });
    });
    document.querySelectorAll('.score-input').forEach(function (inp) {
      inp.dataset.orig = inp.value;
      inp.addEventListener('change', function () {
        var fd = new FormData();
        fd.append('user_id', inp.dataset.user);
        fd.append('score', inp.value);
        inp.disabled = true;
        fetch("<?php echo e(url('/classes/' . $course->id . '/posts')); ?>/" + inp.dataset.post + "/scores", {
          method: 'POST', body: fd, credentials: 'same-origin',
          headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        }).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
          .then(function (res) {
            if (res.ok) { window.location.reload(); return; }
            inp.disabled = false; inp.value = inp.dataset.orig;
            var e = res.data.errors; alert(e ? e[Object.keys(e)[0]][0] : 'Couldn’t save that score.');
          })
          .catch(function () { inp.disabled = false; inp.value = inp.dataset.orig; alert('Network error.'); });
      });
    });
  })();
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/classes/grades.blade.php ENDPATH**/ ?>