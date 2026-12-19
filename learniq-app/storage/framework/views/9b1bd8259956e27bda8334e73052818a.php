<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PUP LearnIQ – Learning management with AI insights</title>
  <meta name="description" content="PUP LearnIQ brings your class stream, grades, and AI-flagged weak topics into one place.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/public.css')); ?>">
</head>
<body>

<nav class="navbar navbar-expand-md bg-white border-bottom px-3 px-lg-4 sticky-top">
  <div class="container-fluid gap-3">
    <a class="navbar-brand me-0" href="<?php echo e(route('landing')); ?>">PUP LearnIQ</a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="siteNav">
      <ul class="navbar-nav me-auto ms-md-3 gap-md-2">
        <li class="nav-item"><a class="nav-link fw-semibold" href="#features">Features</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="#ai">AI Insights</a></li>
      </ul>
      <div class="d-flex flex-column flex-md-row gap-2 py-3 py-md-0">
        <a class="btn btn-outline-pup rounded-pill px-4" href="<?php echo e(route('login')); ?>">Sign in</a>
        <a class="btn btn-primary rounded-pill px-4" href="<?php echo e(route('login')); ?>#signup">Create account</a>
      </div>
    </div>
  </div>
</nav>

<header class="hero">
  <div class="container-xxl px-3 px-lg-5 py-5">
    <div class="row align-items-center g-5 py-lg-4">
      <div class="col-12 col-lg-6">
        <h1>See who needs help before the next quiz.</h1>
        <p class="hero-lead my-4">PUP LearnIQ keeps your class stream, grades, and AI-flagged weak topics in one place, so you can step in while it still makes a difference.</p>
        <div class="d-flex flex-wrap gap-3">
          <a class="btn btn-on-maroon rounded-pill px-4" href="<?php echo e(route('login')); ?>#signup">Create account</a>
          <a class="btn btn-outline-on-maroon rounded-pill px-4" href="<?php echo e(route('login')); ?>">Sign in</a>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="preview-stack" role="img" aria-label="Preview of a quiz result and an AI insight from a sample class">
          <div class="card">
            <div class="card-body px-4 py-3 d-flex gap-3">
              <span class="avatar" style="background:#1F6F6B"></span>
              <div class="flex-grow-1">
                <div class="fw-bold">Quiz 6: Recursion</div>
                <div class="small text-body-secondary mb-2">Posted this week</div>
                <div class="d-flex flex-wrap gap-2">
                  <span class="badge rounded-pill badge-neutral">38 of 42 turned in</span>
                  <span class="badge rounded-pill badge-risk">Average 52%</span>
                </div>
              </div>
            </div>
          </div>
          <div class="card card-accent">
            <div class="card-body p-4">
              <div class="fw-bolder fs-5 mb-2">AI Insights</div>
              <div class="ai-box"><strong>Recursion is the weakest topic (44%).</strong> Consider a worked example on tracing the call stack, then an ungraded practice set.</div>
              <span class="badge rounded-pill badge-risk mt-3">7 need support</span>
            </div>
          </div>
        </div>
        <p class="small hero-note mt-3 mb-0">Sample data from a demo class.</p>
      </div>
    </div>
  </div>
</header>

<main>
  <section id="features" class="container-xxl px-3 px-lg-5 py-5">
    <div class="py-lg-4">
      <h2 class="fw-bolder h2 mb-2">One place for the whole class</h2>
      <p class="text-body-secondary mb-4 mb-lg-5" style="max-width:56ch">Everything you check between lessons, laid out so the students who are slipping stand out first.</p>

      <div class="row g-4">
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100 overflow-hidden">
            <div class="course-head course-1 p-4 d-flex align-items-end">
              <div class="fw-bolder fs-5">Class stream</div>
            </div>
            <div class="card-body p-4 d-flex flex-column gap-3">
              <p class="mb-0">Post announcements, share materials, and watch quiz turn-ins and averages arrive as students submit.</p>
              <a class="feature-link mt-auto" href="<?php echo e(route('classes.index')); ?>">Open your classes</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100 overflow-hidden">
            <div class="course-head course-2 p-4 d-flex align-items-end">
              <div class="fw-bolder fs-5">Grades</div>
            </div>
            <div class="card-body p-4 d-flex flex-column gap-3">
              <p class="mb-0">See every quiz per student with a status next to each name, so a falling average is easy to spot.</p>
              <a class="feature-link mt-auto" href="<?php echo e(route('classes.index')); ?>">Open your classes</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100 overflow-hidden">
            <div class="course-head course-3 p-4 d-flex align-items-end">
              <div class="fw-bolder fs-5">AI Insights</div>
            </div>
            <div class="card-body p-4 d-flex flex-column gap-3">
              <p class="mb-0">Weak topics and students who may need support, drawn from quiz results across your classes.</p>
              <a class="feature-link mt-auto" href="<?php echo e(route('classes.index')); ?>">Open your classes</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="ai" class="principle border-top border-bottom">
    <div class="container-xxl px-3 px-lg-5 py-5">
      <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
          <div class="card card-accent">
            <div class="card-body p-4 p-lg-5">
              <h2 class="fw-bolder h3 mb-2">AI suggests. You decide.</h2>
              <p class="mb-0 text-body-secondary" style="max-width:62ch">Every insight is a suggestion based on quiz results. Nothing is applied to your class until you choose to act on it.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="cta-band">
    <div class="container-xxl px-3 px-lg-5 py-5 text-center">
      <div class="py-lg-3">
        <h2 class="fw-bolder h2 mb-4">Ready to try it with your class?</h2>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a class="btn btn-on-maroon rounded-pill px-4" href="<?php echo e(route('login')); ?>#signup">Create account</a>
          <a class="btn btn-outline-on-maroon rounded-pill px-4" href="<?php echo e(route('login')); ?>">Sign in</a>
        </div>
      </div>
    </div>
  </section>
</main>

<footer class="site-footer bg-white border-top">
  <div class="container-xxl px-3 px-lg-5 py-4 d-flex flex-column flex-md-row justify-content-between gap-3 small">
    <div>
      <a class="fw-bold" href="<?php echo e(route('landing')); ?>" style="color:var(--pup-maroon)">PUP LearnIQ</a>
      <span class="text-body-secondary ms-2">Demo build with sample data.</span>
    </div>
    <nav class="d-flex flex-wrap gap-3" aria-label="Footer">
      <a href="<?php echo e(route('login')); ?>">Sign in</a>
      <a href="<?php echo e(route('login')); ?>#signup">Create account</a>
      
      
    </nav>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/landing.blade.php ENDPATH**/ ?>