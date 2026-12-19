<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title>Create class – PUP LearnIQ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
  <style>
    :root { --cc-maroon: var(--pup-maroon, #8A1C2E); --cc-line: #E6DFDC; --cc-muted: #6B6566; }

    /* Inside the pop-up: no page background, so only the dialog card shows */
    html, body { background: transparent !important; margin: 0; }
    /* Opened on its own: center the card on a normal page background */
    body.standalone {
      background: #F7F3F1 !important; min-height: 100vh;
      display: grid; place-items: center; padding: 1rem;
    }

    .create-card {
      background: #fff;
      border-radius: 28px;
      padding: 32px 32px 28px;
      width: 100%;
      max-width: 520px;
      position: relative;
      overflow: hidden;
    }
    .create-card h1 { font-size: 1.5rem; font-weight: 800; margin: 6px 0 4px; letter-spacing: -0.01em; }
    .create-card .lead-text { color: var(--cc-muted); font-size: .95rem; }

    .create-card .form-control {
      border: 1.5px solid var(--cc-line);
      border-radius: 14px;
      background: #fff;
      box-shadow: none;
    }
    .create-card .form-control:hover { border-color: #CFC5C1; }
    .create-card .form-control:focus {
      border-color: var(--cc-maroon);
      box-shadow: 0 0 0 .2rem rgba(138, 28, 46, .15);
    }
    .create-card .form-floating > label { color: var(--cc-muted); }
    .create-card .form-floating > .form-control:focus ~ label,
    .create-card .form-floating > .form-control:not(:placeholder-shown) ~ label { color: var(--cc-maroon); }

    .create-card .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    /* Buttons: solid maroon, softly rounded square corners */
    .create-card .btn { border-radius: 8px; font-weight: 700; padding: 10px 24px; transition: opacity .15s, filter .15s, background-color .15s; }
    .create-card #createBtn {
      background: var(--cc-maroon); border-color: var(--cc-maroon); color: #fff;
      box-shadow: 0 2px 6px rgba(138, 28, 46, .35);
    }
    .create-card #createBtn:hover:not(:disabled) { background: #741524; border-color: #741524; }
    /* Not ready yet (no class name): faded and slightly blurred */
    .create-card #createBtn:disabled {
      background: var(--cc-maroon); border-color: var(--cc-maroon); color: #fff;
      opacity: .35; filter: blur(.6px); box-shadow: none; cursor: not-allowed;
    }

    @media(max-width: 480px) {
      .create-card { padding: 28px 20px 22px; border-radius: 22px; }
      .create-card .row-2 { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
<div class="create-card" id="card">
  <form id="createForm" novalidate>
    <h1>Create a class</h1>
    <p class="lead-text mb-4">Set up a space for your students. You can change these details later.</p>

    <div class="form-floating mb-1">
      <input type="text" class="form-control" id="className" placeholder="Class name" autocomplete="off" required>
      <label for="className">Class name *</label>
    </div>
    <div class="small text-body-secondary mb-3 ms-2">* Required</div>

    <div class="row-2 mb-3">
      <div class="form-floating">
        <input type="text" class="form-control" id="section" placeholder="Section" autocomplete="off">
        <label for="section">Section</label>
      </div>
      <div class="form-floating">
        <input type="text" class="form-control" id="levels" placeholder="Level(s)" autocomplete="off">
        <label for="levels">Level(s)</label>
      </div>
    </div>

    <div class="row-2 mb-4">
      <div class="form-floating">
        <input type="text" class="form-control" id="subject" placeholder="Subject" autocomplete="off">
        <label for="subject">Subject</label>
      </div>
      <div class="form-floating">
        <input type="text" class="form-control" id="room" placeholder="Room" autocomplete="off">
        <label for="room">Room</label>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
      <button type="button" class="btn btn-outline-pup" id="cancelBtn">Cancel</button>
      <button type="submit" class="btn btn-primary" id="createBtn" disabled>Create</button>
    </div>
  </form>
</div>

<script>
  (function () {
    // Don't call this variable "name": at the top level it clashes with window.name
    var classNameInput = document.getElementById("className");
    var createBtn = document.getElementById("createBtn");
    var card = document.getElementById("card");
    var inFrame = window.parent !== window;

    if (!inFrame) document.body.classList.add("standalone");

    // Create stays disabled until a class name is typed
    classNameInput.addEventListener("input", function () {
      createBtn.disabled = this.value.trim() === "";
    });

    function closeDialog() {
      if (inFrame) window.parent.postMessage("close-create", "*");
      else window.location.href = "<?php echo e(route('classes.index')); ?>";
    }
    document.getElementById("cancelBtn").addEventListener("click", closeDialog);
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") closeDialog(); });

    // Create: ask the parent page to navigate (works even when the browser blocks top-frame changes)
    document.getElementById("createForm").addEventListener("submit", function (e) {
      e.preventDefault();
      if (classNameInput.value.trim() === "") return;
      createBtn.disabled = true;
      var fd = new FormData();
      fd.append("name", classNameInput.value.trim());
      fd.append("section", document.getElementById("section").value.trim());
      fd.append("level", document.getElementById("levels").value.trim());
      fd.append("subject", document.getElementById("subject").value.trim());
      fd.append("room", document.getElementById("room").value.trim());
      fetch("<?php echo e(route('classes.store')); ?>", { method: "POST", body: fd, credentials: "same-origin",
        headers: { "Accept": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content } })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
          if (!res.ok) { createBtn.disabled = false; alert((res.data.errors && res.data.errors.name && res.data.errors.name[0]) || "Couldn't create the class."); return; }
          if (inFrame) window.parent.postMessage({ type: "create-done", url: res.data.url }, "*");
          else window.location.href = res.data.url;
        });
    });

    // Tell the pop-up how tall the card is so the frame fits it exactly
    function sendHeight() {
      if (inFrame) window.parent.postMessage({ type: "create-height", height: card.offsetHeight }, "*");
    }
    window.addEventListener("load", function () { sendHeight(); classNameInput.focus(); });
    if (window.ResizeObserver) new ResizeObserver(sendHeight).observe(card);
  })();
</script>
</body>
</html>
<?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/dialogs/create.blade.php ENDPATH**/ ?>