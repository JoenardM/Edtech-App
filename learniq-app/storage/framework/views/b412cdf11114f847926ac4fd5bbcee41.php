<?php $__env->startSection('title', 'Classes'); ?>
<?php $__env->startSection('crumb', 'Classes'); ?>

<?php $__env->startSection('nav_action'); ?>
  <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#createModal">+ Create</button>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<main class="container-xxl px-3 px-lg-5 py-4 py-lg-5">
  <section class="card card-accent mb-4 mb-lg-5">
    <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center gap-3">
      <div class="flex-grow-1">
        <h2 class="h5 fw-bolder mb-1">AI Insights</h2>
        <p class="mb-0 text-body-secondary">AI can look at your classes' results and suggest where to focus. It's optional, and it's up to you whether to use it.</p>
      </div>
      <button class="btn btn-outline-pup rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#insightsModal" <?php if($courses->isEmpty()): echo 'disabled'; endif; ?>>Get AI suggestions</button>
    </div>
  </section>

  <h1 class="h3 fw-bolder mb-3">Your classes</h1>

  <?php if($courses->isEmpty()): ?>
    <div class="card card-body p-4 text-body-secondary">
      You haven't created a class yet. Use <strong>+ Create</strong> to set one up, then share its class code with your students.
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
          <a class="card-link-wrap" href="<?php echo e(route('classes.stream', $c)); ?>">
            <div class="card h-100 overflow-hidden">
              <div class="course-head course-<?php echo e($c->color); ?> p-4">
                <div class="fw-bolder fs-5"><?php echo e($c->name); ?></div>
                <div class="small opacity-75 mt-1">
                  <?php if($c->section): ?> Section <?php echo e($c->section); ?> · <?php endif; ?><?php echo e($c->students_count); ?> <?php echo e(\Illuminate\Support\Str::plural('student', $c->students_count)); ?>

                </div>
                <?php if(filled($c->room)): ?>
                  <div class="small opacity-75">Room <?php echo e($c->room); ?></div>
                <?php endif; ?>
              </div>
              <div class="card-body px-4 py-3">
                <div class="small text-body-secondary"><?php echo e(auth()->user()->name); ?></div>
                <?php if($c->supportCount > 0): ?>
                  <span class="badge rounded-pill badge-risk mt-3"><?php echo e($c->supportCount); ?> need support</span>
                <?php elseif($c->watchCount > 0): ?>
                  <span class="badge rounded-pill badge-watch mt-3"><?php echo e($c->watchCount); ?> to watch</span>
                <?php else: ?>
                  <span class="badge rounded-pill badge-ok mt-3">On track</span>
                <?php endif; ?>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  <?php endif; ?>
</main>

<!-- AI Insights pop-up (data is loaded only when the instructor asks) -->
<div class="modal fade" id="insightsModal" tabindex="-1" aria-labelledby="insightsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content insights-card">
      <div class="modal-header">
        <div>
          <h2 class="modal-title" id="insightsModalLabel">AI Insights</h2>
          <p class="sub">Based on quizzes, activities, and other work</p>
        </div>
        <button type="button" class="btn-close mt-1" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="homeIntro" class="p-3" style="background:#F7F3F1;border:1.5px dashed #C9BDB8;border-radius:14px;">
          <p class="mb-3">AI can review your classes' results and suggest weak topics and students who may need support. Nothing is requested until you click.</p>
          <button type="button" class="btn btn-apply" id="homeGetBtn">Get AI suggestions</button>
          <p class="small mb-0 mt-3" style="color:#5C5657">Only class statistics are sent. Student names are not shared.</p>
        </div>
        <div id="homeLoading" class="d-none d-flex align-items-center gap-3 py-3" role="status">
          <span class="spinner-border spinner-border-sm" style="color:var(--pup-maroon)" aria-hidden="true"></span>
          <span class="fw-semibold">Generating…</span>
        </div>
        <div id="homeError" class="d-none p-3" role="alert" style="background:#FBE3E1;color:#8A1D17;border-radius:14px;font-weight:600">Couldn't get suggestions right now. Please try again.</div>
        <div id="homeResults" class="d-none" aria-live="polite"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-pup" data-bs-dismiss="modal">Dismiss</button>
        <?php if($courses->isNotEmpty()): ?>
          <a class="btn btn-apply" href="<?php echo e(route('classes.insights', $courses->first())); ?>">View full insights</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Create class pop-up -->
<div class="modal fade" id="createModal" tabindex="-1" aria-label="Create class" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
    <div class="modal-content bg-transparent border-0 shadow-none">
      <iframe id="createFrame" title="Create class" class="w-100 border-0" style="height: 520px; background: transparent;" allowtransparency="true"></iframe>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  initDialog({ modal: 'createModal', frame: 'createFrame', prefix: 'create', src: "<?php echo e(route('classes.create')); ?>" });

  (function () {
    var modal = document.getElementById('insightsModal');
    var intro = document.getElementById('homeIntro');
    var loading = document.getElementById('homeLoading');
    var errorBox = document.getElementById('homeError');
    var results = document.getElementById('homeResults');

    function el(tag, cls, text) { var e = document.createElement(tag); if (cls) e.className = cls; if (text) e.textContent = text; return e; }
    function label(text) { return el('div', 'section-label', text); }

    function render(d) {
      results.innerHTML = '';
      results.appendChild(label('Weakest topics'));
      var wrap = el('div', 'd-flex flex-wrap gap-2');
      if (!d.topics.length) wrap.appendChild(el('span', 'small text-body-secondary', 'No topic scores yet.'));
      d.topics.forEach(function (t) { wrap.appendChild(el('span', 'badge rounded-pill ' + t.badge, t.name + ' · ' + t.avg + '%')); });
      results.appendChild(wrap);

      results.appendChild(label('Students who may need support (' + d.support_count + ')'));
      if (!d.students.length) results.appendChild(el('div', 'small text-body-secondary', 'No one is flagged right now.'));
      d.students.forEach(function (s) {
        var row = el('div', 'student-row');
        var av = el('span', 'avatar', s.initial); av.style.background = s.color;
        row.appendChild(av); row.appendChild(document.createTextNode(s.name));
        results.appendChild(row);
      });

      results.appendChild(label('Suggestions'));
      d.suggestions.forEach(function (s) {
        var box = el('div', 'note');
        var b = el('strong', '', s.title); box.appendChild(b);
        box.appendChild(document.createTextNode(' — ' + s.why + (s.course ? ' (' + s.course + ')' : '')));
        results.appendChild(box);
      });
      results.appendChild(el('div', 'note', 'Ideas only; you decide what to do.'));
    }

    document.getElementById('homeGetBtn').addEventListener('click', function () {
      intro.classList.add('d-none'); errorBox.classList.add('d-none'); loading.classList.remove('d-none');
      fetch("<?php echo e(route('insights.home')); ?>", { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
        .then(function (r) { if (!r.ok) throw new Error('failed'); return r.json(); })
        .then(function (d) { loading.classList.add('d-none'); render(d); results.classList.remove('d-none'); })
        .catch(function () { loading.classList.add('d-none'); errorBox.classList.remove('d-none'); intro.classList.remove('d-none'); });
    });

    modal.addEventListener('hidden.bs.modal', function () {
      intro.classList.remove('d-none'); loading.classList.add('d-none'); errorBox.classList.add('d-none'); results.classList.add('d-none');
    });
  })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/classes/home.blade.php ENDPATH**/ ?>