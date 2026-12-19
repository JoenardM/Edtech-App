<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title>Join class – PUP LearnIQ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
  <style>
    :root { --cc-maroon: var(--pup-maroon, #8B1E2D); --cc-line: #E6DFDC; --cc-muted: #6B6566; }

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
      box-shadow: 0 0 0 .2rem rgba(139, 30, 45, .15);
    }
    .create-card .form-control.is-invalid { border-color: #B3261E; background-image: none; }
    .create-card .invalid-feedback { color: #8A1D17; font-weight: 600; font-size: .8125rem; margin-left: .5rem; }
    .create-card .form-floating > label { color: var(--cc-muted); }
    .create-card .form-floating > .form-control:focus ~ label,
    .create-card .form-floating > .form-control:not(:placeholder-shown) ~ label { color: var(--cc-maroon); }
    #classCode { letter-spacing: .12em; font-weight: 600; }

    /* Buttons: solid maroon, softly rounded square corners */
    .create-card .btn { border-radius: 8px; font-weight: 700; padding: 10px 24px; transition: opacity .15s, filter .15s, background-color .15s; }
    .create-card #joinBtn {
      background: var(--cc-maroon); border-color: var(--cc-maroon); color: #fff;
      box-shadow: 0 2px 6px rgba(139, 30, 45, .35);
    }
    .create-card #joinBtn:hover:not(:disabled) { background: #741524; border-color: #741524; }
    /* Not ready yet (code incomplete): faded and slightly blurred */
    .create-card #joinBtn:disabled {
      background: var(--cc-maroon); border-color: var(--cc-maroon); color: #fff;
      opacity: .35; filter: blur(.6px); box-shadow: none; cursor: not-allowed;
    }

    @media(max-width: 480px) {
      .create-card { padding: 28px 20px 22px; border-radius: 22px; }
    }
  </style>
</head>
<body>
<div class="create-card" id="card">
  <form id="joinForm" novalidate>
    <h1>Join a class</h1>
    <p class="lead-text mb-4">Ask your instructor for the class code, then enter it here.</p>

    <div class="form-floating mb-1">
      <input type="text" class="form-control" id="classCode" name="code" inputmode="numeric" maxlength="7"
             placeholder="Class code" autocomplete="off" aria-describedby="codeErr" required>
      <label for="classCode">Class code (7 digits) *</label>
      <div class="invalid-feedback" id="codeErr"></div>
    </div>
    <div class="small text-body-secondary mb-4 ms-2">* Required</div>

    <div class="d-flex justify-content-end gap-2">
      <button type="button" class="btn btn-outline-pup" id="cancelBtn">Cancel</button>
      <button type="submit" class="btn btn-primary" id="joinBtn" disabled>Join</button>
    </div>
  </form>
</div>

<script>
  (function () {
    var input = document.getElementById("classCode");
    var joinBtn = document.getElementById("joinBtn");
    var err = document.getElementById("codeErr");
    var card = document.getElementById("card");
    var inFrame = window.parent !== window;

    if (!inFrame) document.body.classList.add("standalone");

    function clearError() { input.classList.remove("is-invalid"); err.textContent = ""; err.classList.remove("d-block"); }

    // Digits only; Join stays disabled until all 7 digits are typed
    input.addEventListener("input", function () {
      this.value = this.value.replace(/\D/g, "").slice(0, 7);
      joinBtn.disabled = this.value.length !== 7;
      clearError();
    });

    function closeDialog() {
      if (inFrame) window.parent.postMessage("close-join", "*");
      else window.location.href = "<?php echo e(route('classes.index')); ?>";
    }
    document.getElementById("cancelBtn").addEventListener("click", closeDialog);
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") closeDialog(); });

    // Join: ask the parent page to navigate
    document.getElementById("joinForm").addEventListener("submit", function (e) {
      e.preventDefault();
      if (input.value.length !== 7) return;
      joinBtn.disabled = true;
      var fd = new FormData(); fd.append("code", input.value);
      fetch("<?php echo e(route('classes.join')); ?>", { method: "POST", body: fd, credentials: "same-origin",
        headers: { "Accept": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content } })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
          if (!res.ok) {
            joinBtn.disabled = false;
            input.classList.add("is-invalid");
            err.textContent = (res.data.errors && res.data.errors.code && res.data.errors.code[0]) || "We couldn\u2019t find a class with that code.";
            err.classList.add("d-block");
            return;
          }
          if (inFrame) window.parent.postMessage({ type: "join-done", url: res.data.url }, "*");
          else window.location.href = res.data.url;
        });
    });

    // Tell the pop-up how tall the card is so the frame fits it exactly
    function sendHeight() {
      if (inFrame) window.parent.postMessage({ type: "join-height", height: card.offsetHeight }, "*");
    }
    window.addEventListener("load", function () { sendHeight(); input.focus(); });
    if (window.ResizeObserver) new ResizeObserver(sendHeight).observe(card);
  })();
</script>
</body>
</html>
<?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/dialogs/join.blade.php ENDPATH**/ ?>