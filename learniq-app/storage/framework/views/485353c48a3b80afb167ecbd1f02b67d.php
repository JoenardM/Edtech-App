<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title>Create classwork – PUP LearnIQ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
  <style>
    :root { --cc-maroon: var(--pup-maroon, #8B1E2D); --cc-line: #E6DFDC; --cc-muted: #6B6566; }

    /* Inside the pop-up: no page background, so only the dialog card shows */
    html, body { background: transparent !important; margin: 0; }
    /* Opened on its own: center the card on a normal page background */
    body.standalone { background: #F7F3F1 !important; min-height: 100vh; display: grid; place-items: center; padding: 1rem; }

    .create-card { background: #fff; border-radius: 32px; padding: 44px 48px 40px; width: 100%; max-width: 720px; position: relative; overflow: hidden; }
    .create-card h1 { font-size: 1.85rem; font-weight: 800; margin: 6px 0 4px; letter-spacing: -0.01em; }
    .create-card .lead-text { color: var(--cc-muted); font-size: 1.05rem; }
    /* Roomier spacing between fields */
    .create-card .mb-3 { margin-bottom: 1.5rem !important; }
    .create-card .form-control, .create-card .form-select { font-size: 1.05rem; }
    .create-card .form-floating > .form-control { min-height: 64px; }
    .create-card .form-floating > label { font-size: 1rem; }
    .create-card .field-label { font-size: .95rem; margin-bottom: 10px; }
    .create-card .actions .btn { padding: 12px 32px; font-size: 1rem; }
    .create-card .field-label { font-weight: 700; font-size: .875rem; margin-bottom: 8px; display: block; }

    .create-card .form-control, .create-card .form-select { border: 1.5px solid var(--cc-line); border-radius: 14px; background-color: #fff; box-shadow: none; }
    .create-card .form-control:hover, .create-card .form-select:hover { border-color: #CFC5C1; }
    .create-card .form-control:focus, .create-card .form-select:focus { border-color: var(--cc-maroon); box-shadow: 0 0 0 .2rem rgba(139, 30, 45, .15); }
    .create-card .form-floating > label { color: var(--cc-muted); }
    .create-card .form-floating > .form-control:focus ~ label { color: var(--cc-maroon); }
    .create-card textarea.form-control { min-height: 160px; resize: vertical; }
    .create-card input[type="file"].form-control { padding: .6rem .9rem; min-height: 48px; }
    .create-card input[type="file"]::file-selector-button { border: 0; border-radius: 8px; background: #F1ECEA; color: #201A1B; font-weight: 700; padding: .35rem .75rem; margin-right: .75rem; }

    /* Reuse list */
    .post-list { max-height: 230px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px; }
    .post-list .btn { border-radius: 14px; padding: 12px 16px; font-weight: 600; text-align: left; justify-content: flex-start; flex-direction: column; align-items: flex-start; gap: 2px; border-color: var(--cc-line); }
    .post-list .btn small { color: var(--cc-muted); font-weight: 500; }
    .post-list .btn-check:checked + .btn-outline-pup { border-color: var(--cc-maroon); box-shadow: inset 0 0 0 1px var(--cc-maroon); }
    .post-list .btn-check:focus-visible + .btn-outline-pup { outline: 2px solid var(--cc-maroon); outline-offset: 2px; }

    /* Buttons: solid maroon, softly rounded square corners */
    .create-card .actions .btn { border-radius: 8px; font-weight: 700; padding: 10px 24px; transition: opacity .15s, filter .15s, background-color .15s; }
    .create-card #createBtn { background: var(--cc-maroon); border-color: var(--cc-maroon); color: #fff; box-shadow: 0 2px 6px rgba(139, 30, 45, .35); }
    .create-card #createBtn:hover:not(:disabled) { background: #741524; border-color: #741524; }
    /* Not ready yet: faded and slightly blurred */
    .create-card #createBtn:disabled { background: var(--cc-maroon); border-color: var(--cc-maroon); color: #fff; opacity: .35; filter: blur(.6px); box-shadow: none; cursor: not-allowed; }

    /* Type menu: same look as the Classwork filter */
    .create-card { overflow: visible; }
    #typeMenu { border-radius: 16px; padding: 6px; min-width: 0; width: 100%; margin-top: 6px; }
    #typeMenu .dropdown-item { border-radius: 10px; padding: 7px 12px; font-weight: 500; font-size: .9rem; }
    #typeMenu .dropdown-item:hover { background: #F7F3F1; }
    #typeMenu .dropdown-item.active,
    #typeMenu .dropdown-item:active { background: var(--pup-maroon, #8B1E2D); color: #fff; font-weight: 600; }
    #typeBtn { width: 150px; padding: 8px 14px !important; font-size: .9rem; text-align: left; display: flex; align-items: center; justify-content: space-between; gap: 8px; white-space: nowrap; }

    /* Due date and points side by side */
    .due-points { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    @media(max-width: 575px) { .due-points { grid-template-columns: 1fr; } }

    /* Radio pills (When to post / Who can see it) */
    .pill-group .btn-check:checked + .btn-outline-pup { border-color: var(--cc-maroon); background: #F9EEEF; box-shadow: inset 0 0 0 1px var(--cc-maroon); }
    .pill-group .btn-check:focus-visible + .btn-outline-pup { outline: 2px solid var(--cc-maroon); outline-offset: 2px; }

    /* Quiz builder */
    .q-card { border: 1.5px solid var(--cc-line); border-radius: 16px; padding: 14px 16px; background: #fff; }
    .q-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
    .q-title { font-weight: 700; font-size: .9rem; }
    .q-opt { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
    .q-opt .form-control { flex: 1; }
    .q-opt .form-check-input { margin-top: 0; flex: none; width: 1.15rem; height: 1.15rem; }
    .q-link { border: 0; background: transparent; color: var(--cc-maroon); font-weight: 700; font-size: .8125rem; border-radius: 8px; padding: 4px 10px; }
    .q-link:hover { background: #F9EEEF; }
    .q-ai { border: 1.5px dashed var(--cc-line); border-radius: 16px; padding: 14px 16px; }

    /* Links list */
    .link-item { display: flex; align-items: center; justify-content: space-between; gap: 8px; border: 1.5px solid var(--cc-line); border-radius: 12px; padding: 8px 8px 8px 14px; font-size: .875rem; font-weight: 600; }
    .link-item span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .link-item button { border: 0; background: transparent; color: var(--cc-maroon); font-weight: 700; font-size: .8125rem; border-radius: 8px; padding: 4px 10px; }
    .link-item button:hover { background: #F9EEEF; }
    .create-card #addLinkBtn { padding: 10px 16px; }

    @media(max-width: 575px) { .create-card { padding: 28px 20px 22px; border-radius: 22px; } }
  </style>
</head>
<body>
<div class="create-card" id="card">
  <form id="workForm" novalidate>
    <h1 id="heading">Create classwork</h1>
    <p class="lead-text mb-4" id="lead"></p>

    <div class="mb-3 d-none" id="typeGroup">
      <label class="field-label" for="typeBtn">Type of classwork *</label>
      <div class="dropdown" style="width:150px;">
        <button id="typeBtn" class="btn btn-outline-pup rounded-pill px-4 dropdown-toggle" type="button" aria-expanded="false" aria-haspopup="true">
          <span id="typeLabelText">Quiz</span>
        </button>
        <ul id="typeMenu" class="dropdown-menu border-0 shadow">
          <li><button type="button" class="dropdown-item" data-type="assignment">Assignment</button></li>
          <li><button type="button" class="dropdown-item active" data-type="quiz">Quiz</button></li>
          <li><button type="button" class="dropdown-item" data-type="material">Material</button></li>
          <li><button type="button" class="dropdown-item" data-type="topic">Topic</button></li>
        </ul>
      </div>
    </div>

    <div class="mb-3 d-none pill-group" id="sourceGroup">
      <span class="field-label" id="srcLabel">How do you want to make this material?</span>
      <div class="d-flex flex-wrap gap-2" role="radiogroup" aria-labelledby="srcLabel">
        <input type="radio" class="btn-check" name="src" id="src-own" value="own" checked>
        <label class="btn btn-outline-pup rounded-pill px-4" for="src-own">I'll create it myself</label>
        <input type="radio" class="btn-check" name="src" id="src-ai" value="ai">
        <label class="btn btn-outline-pup rounded-pill px-4" for="src-ai">Generate with AI</label>
      </div>
    </div>

    <div class="mb-3 d-none" id="aiGroup">
      <div class="form-floating mb-2">
        <input type="text" class="form-control" id="aiTopic" placeholder="Topic" maxlength="200" autocomplete="off">
        <label for="aiTopic">What should the material be about? *</label>
      </div>
      <div class="form-floating mb-2">
        <textarea class="form-control" id="aiDetails" placeholder="Details" maxlength="1000" style="min-height:90px"></textarea>
        <label for="aiDetails">Extra instructions (optional)</label>
      </div>
      <span class="field-label mt-3" id="fmtLabel">What should the AI make?</span>
      <div class="pill-group d-flex flex-wrap gap-2 mb-3" role="radiogroup" aria-labelledby="fmtLabel">
        <input type="radio" class="btn-check" name="fmt" id="fmt-text" value="text" checked>
        <label class="btn btn-outline-pup rounded-pill px-4" for="fmt-text">Text only</label>
        <input type="radio" class="btn-check" name="fmt" id="fmt-pptx" value="pptx">
        <label class="btn btn-outline-pup rounded-pill px-4" for="fmt-pptx">PowerPoint (.pptx)</label>
        <input type="radio" class="btn-check" name="fmt" id="fmt-pdf" value="pdf">
        <label class="btn btn-outline-pup rounded-pill px-4" for="fmt-pdf">PDF</label>
      </div>
      <button type="button" class="btn btn-outline-pup" id="aiGenBtn" disabled>Generate draft</button>
      <div class="small mt-2 d-none" id="aiMsg"></div>
      <div class="small text-body-secondary mt-1">The AI writes a draft into the fields below. Review and edit it before you post.</div>
    </div>

    <div id="titleGroup">
      <div class="form-floating mb-1">
        <input type="text" class="form-control" id="title" placeholder="Title" autocomplete="off">
        <label for="title" id="titleLabel">Title *</label>
      </div>
      <div class="small text-body-secondary mb-3 ms-2">* Required</div>
    </div>

    <div class="form-floating mb-3 d-none" id="instrGroup">
      <textarea class="form-control" id="instructions" placeholder="Instructions"></textarea>
      <label for="instructions">Instructions (optional)</label>
    </div>

    <div class="form-floating mb-3 d-none" id="topicGroup">
      <select class="form-select" id="topic"><option value="">No topic</option></select>
      <label for="topic">Topic (optional)</label>
    </div>

    <div class="mb-3 d-none due-points" id="duePointsRow">
      <div id="dueGroup">
        <div class="form-floating">
          <input type="date" class="form-control" id="due" placeholder="Due date">
          <label for="due" id="dueLabel">Due date (optional)</label>
        </div>
      </div>
      <div id="pointsGroup">
        <div class="form-floating">
          <input type="number" class="form-control" id="points" placeholder="Points" min="0" step="any" inputmode="decimal" value="100">
          <label for="points">Points</label>
        </div>
        <div class="small mt-1 ms-2 d-none" id="pointsErr" style="color:#8A1D17;font-weight:600">Points must be 0 or more.</div>
      </div>
    </div>

    <div class="mb-3 d-none" id="weightGroup">
      <div class="form-floating">
        <input type="number" class="form-control" id="weight" placeholder="Weight" min="0" max="100" step="any" inputmode="decimal">
        <label for="weight">Weight % (optional)</label>
      </div>
      <div class="small mt-1 ms-2 d-none" id="weightErr" style="color:#8A1D17;font-weight:600">Weight must be between 0 and 100.</div>
      <div class="small text-body-secondary mt-1 ms-2">Used to compute the weighted average (0 to 100). Leave empty for a regular average. Once any item in the class has a weight, items without one are left out of the average.</div>
    </div>

    <div class="mb-3 d-none" id="rubricGroup">
      <span class="field-label">Grading rubric (optional)</span>
      <div class="small text-body-secondary mb-2">Check and edit every row. Saving approves the rubric, and students will see it.</div>
      <div class="table-responsive">
        <table class="table table-sm align-top d-none mb-1" id="rubricTable">
          <thead><tr><th>Criterion</th><th style="width:90px">Points</th><th style="width:40px"><span class="visually-hidden">Remove</span></th></tr></thead>
          <tbody id="rubricRows"></tbody>
        </table>
      </div>
      <div class="small mb-2 d-none" id="rubricTotal" role="status"></div>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-pup btn-sm rounded-pill px-3" id="rubricGen">Generate Rubric</button>
        <button type="button" class="btn btn-outline-pup btn-sm rounded-pill px-3" id="rubricAdd">+ Add row</button>
      </div>
      <div class="small mt-2 d-none" id="rubricMsg" role="status"></div>
    </div>

    <div class="mb-3 d-none" id="quizGroup">
      <span class="field-label">Questions (optional)</span>
      <div class="small text-body-secondary mb-2" id="quizHint">Add questions so students answer inside LearnIQ and are scored automatically. Each question is worth the same share of the points above. Leave this empty if students will answer somewhere else and turn in a file or link.</div>
      <div class="small mb-2 d-none" id="qLocked" style="color:#7A5600;font-weight:600">Students have already answered, so the questions can't be changed.</div>
      <div class="d-flex flex-column gap-3" id="qList"></div>
      <div class="d-flex flex-wrap gap-2 mt-3" id="qAddBar">
        <button type="button" class="btn btn-outline-pup btn-sm rounded-pill px-3" data-add="mc">+ Multiple choice</button>
        <button type="button" class="btn btn-outline-pup btn-sm rounded-pill px-3" data-add="tf">+ True / False</button>
        <button type="button" class="btn btn-outline-pup btn-sm rounded-pill px-3" data-add="short">+ Short answer</button>
      </div>
      <div class="small mt-2 d-none" id="qErr" style="color:#8A1D17;font-weight:600">Every question needs its text, filled-in options and a marked correct answer.</div>
      <div class="q-ai mt-3" id="qAi">
        <span class="field-label">Generate questions with AI</span>
        <div class="d-flex gap-2 mb-2">
          <input type="text" class="form-control" id="qaTopic" placeholder="Topic, e.g. Photosynthesis" maxlength="200" autocomplete="off" aria-label="Quiz topic">
          <select class="form-select" id="qaCount" style="width:110px" aria-label="Number of questions">
            <option value="5">5</option><option value="8" selected>8</option><option value="10">10</option><option value="15">15</option>
          </select>
        </div>
        <button type="button" class="btn btn-outline-pup" id="qaBtn" disabled>Generate questions</button>
        <div class="small mt-2 d-none" id="qaMsg"></div>
        <div class="small text-body-secondary mt-1">The AI adds questions to the list above. Check each answer before you post, because AI can make mistakes.</div>
      </div>
    </div>

    <div class="mb-3 d-none" id="fileGroup">
      <label class="field-label" for="attachment">Attachments (optional)</label>
      <input type="file" class="form-control mb-2" id="attachment" multiple>
      <div class="d-flex gap-2">
        <input type="text" class="form-control" id="linkInput" placeholder="Paste a link" autocomplete="off" aria-label="Link URL">
        <button type="button" class="btn btn-outline-pup text-nowrap" id="addLinkBtn">Add link</button>
      </div>
      <div class="small mt-1 ms-2 d-none" id="linkErr" style="color:#8A1D17;font-weight:600">Enter a valid link, like https://example.com</div>
      <div class="d-flex flex-column gap-2 mt-2" id="existingList"></div>
      <div class="d-flex flex-column gap-2 mt-2" id="linkList"></div>
    </div>

    <div class="mb-3 d-none pill-group" id="timingGroup">
      <span class="field-label" id="timingLabel">When to post</span>
      <div class="d-flex flex-wrap gap-2" role="radiogroup" aria-labelledby="timingLabel">
        <input type="radio" class="btn-check" name="timing" id="timing-now" value="now" checked>
        <label class="btn btn-outline-pup rounded-pill px-4" for="timing-now">Post now</label>
        <input type="radio" class="btn-check" name="timing" id="timing-upcoming" value="upcoming">
        <label class="btn btn-outline-pup rounded-pill px-4" for="timing-upcoming">Schedule for later</label>
      </div>
      <div class="form-floating mt-3 d-none" id="postAtGroup">
        <input type="datetime-local" class="form-control" id="postAt" placeholder="Post on">
        <label for="postAt">Post on (date and time) *</label>
      </div>
      <div class="small mt-1 ms-2 d-none" id="postAtErr" style="color:#8A1D17;font-weight:600">Pick a date and time in the future.</div>
      <div class="small text-body-secondary mt-1 ms-2" id="timingHint"></div>
    </div>

    <div class="mb-3 d-none pill-group" id="visGroup">
      <span class="field-label" id="visLabel">Who can see it</span>
      <div class="d-flex flex-wrap gap-2" role="radiogroup" aria-labelledby="visLabel">
        <input type="radio" class="btn-check" name="vis" id="vis-public" value="public" checked>
        <label class="btn btn-outline-pup rounded-pill px-4" for="vis-public">Public</label>
        <input type="radio" class="btn-check" name="vis" id="vis-private" value="private">
        <label class="btn btn-outline-pup rounded-pill px-4" for="vis-private">Private</label>
      </div>
      <div class="small text-body-secondary mt-1 ms-2" id="visHint"></div>
    </div>

    <div class="mb-3 d-none" id="reuseGroup">
      <div class="post-list" id="postList" role="radiogroup" aria-label="Posts to reuse"></div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4 actions">
      <button type="button" class="btn btn-outline-pup" id="cancelBtn">Cancel</button>
      <button type="submit" class="btn btn-primary" id="createBtn" disabled>Create</button>
    </div>
  </form>
</div>

<script>
  // AI drafts sometimes fail once (slow or busy model), so try one more time before showing an error.
  function aiFetch(url, options) {
    function again() { return fetch(url, options); }
    return fetch(url, options).then(function (r) {
      return [500, 502, 504].indexOf(r.status) > -1 ? again() : r;
    }, again).catch(function () {
      return new Response("{}", { status: 504 });
    });
  }
</script>
<script>
  (function () {
    var params = new URLSearchParams(location.search);
    // No ?mode= in the URL (opened from "+ Create"): show the Type picker. Otherwise keep the fixed mode.
    // Edit mode: the controller passes the post being edited (null when creating)
    var EDIT = <?php echo json_encode($editPost ?? null, 15, 512) ?>;
    var lockedTiming = !!EDIT && !EDIT.upcoming;   // already posted: timing and visibility stay as they are
    var removedAttachments = [];
    var questions = [];                           // quiz questions being built
    var rubric = (EDIT && EDIT.rubric) ? EDIT.rubric : [];
    var quizLocked = !!(EDIT && EDIT.quizLocked); // students already answered: questions can't change
    var hasPicker = !params.get("mode") && !EDIT;
    var upcoming = false;   // set by the "When to post" choice
    var mode = EDIT ? EDIT.kind : (params.get("mode") || "quiz");
    var topics = [], posts = [];
    try { topics = JSON.parse(params.get("topics") || "[]"); } catch (e) {}
    try { posts = JSON.parse(params.get("posts") || "[]"); } catch (e) {}
    if (EDIT) topics = EDIT.topics || [];

    var CFG = {
      assignment: { h: "Create assignment",      lead: "Add an assignment for your class. You can change these details later.", label: "Title *",      due: true,  file: true },
      quiz:       { h: "Create quiz",            lead: "Add a quiz for your class. You can change these details later.",       label: "Title *",      due: true,  file: false },
      question:   { h: "Create question",        lead: "Ask your class a question. You can change these details later.",       label: "Question *",   due: true,  file: false },
      material:   { h: "Create material",        lead: "Share material with your class. You can change these details later.",  label: "Title *",      due: false, file: true },
      reuse:      { h: "Reuse post",             lead: "Pick a post to copy into this class." },
      topic:      { h: "Create topic",           lead: "Topics group your classwork into sections.",                            label: "Topic name *" }
    };
    var KIND = { assignment: "Assignment", quiz: "Quiz", question: "Question", material: "Material" };
    var cfg, isWork, isReuse, isTopic;

    var titleInput = document.getElementById("title");
    var createBtn = document.getElementById("createBtn");
    var card = document.getElementById("card");
    var inFrame = window.parent !== window;
    if (!inFrame) document.body.classList.add("standalone");

    function show(id, on) { document.getElementById(id).classList.toggle("d-none", !on); }

    function applyMode() {
      cfg = CFG[mode] || CFG.quiz;
      isWork = !!KIND[mode]; isReuse = mode === "reuse"; isTopic = mode === "topic";

      document.getElementById("heading").textContent = hasPicker ? "Create classwork" : cfg.h;
      document.getElementById("lead").textContent = cfg.lead;
      createBtn.textContent = isReuse ? "Reuse" : "Create";
      document.title = (hasPicker ? "Create classwork" : cfg.h) + " \u2013 PUP LearnIQ";

      // Any classwork can be posted now or scheduled for a date and time
      show("timingGroup", isWork && !lockedTiming);
      upcoming = isWork && !lockedTiming && document.getElementById("timing-upcoming").checked;
      show("postAtGroup", upcoming);
      document.getElementById("timingHint").textContent = upcoming
        ? "Students can't see it until this date and time. It shows under Upcoming."
        : "Posts to Classwork right away.";
      document.getElementById("dueLabel").textContent = "Due date (optional)";
      // "Who can see it" only matters when the item is scheduled for later
      show("visGroup", isWork && upcoming);
      if (!(isWork && upcoming)) { document.getElementById("vis-public").checked = true; paintVis(); }
      show("typeGroup", hasPicker && (isWork || isTopic));
      var aiOn = !EDIT && mode === "material";
      show("sourceGroup", aiOn);
      show("aiGroup", aiOn && document.getElementById("src-ai").checked);
      show("titleGroup", !isReuse);
      if (cfg.label) document.getElementById("titleLabel").textContent = cfg.label;
      show("instrGroup", isWork);
      show("duePointsRow", isWork && cfg.due);
      show("weightGroup", isWork && cfg.due);
      show("fileGroup", isWork);
      show("quizGroup", isWork && mode === "quiz");
      show("rubricGroup", isWork && (mode === "assignment" || mode === "question"));
      show("reuseGroup", isReuse);

      if (EDIT) {
        document.getElementById("heading").textContent = "Edit " + KIND[mode].toLowerCase();
        document.getElementById("lead").textContent = "Update the details. Students see the changes right away.";
        createBtn.textContent = "Save";
        document.title = "Edit classwork \u2013 PUP LearnIQ";
      }
    }
    applyMode();
    // Links: add several, remove any
    var links = [];
    var linkInput = document.getElementById("linkInput");
    var linkErr = document.getElementById("linkErr");
    var linkList = document.getElementById("linkList");
    function normalizeUrl(v) {
      v = v.trim();
      if (!v) return null;
      if (!/^[a-z][a-z0-9+.-]*:/i.test(v)) v = "https://" + v;
      try { var u = new URL(v); return (u.protocol === "http:" || u.protocol === "https:") && u.hostname.indexOf(".") !== -1 ? u.href : null; } catch (e) { return null; }
    }
    function renderLinks() {
      linkList.innerHTML = "";
      links.forEach(function (url, i) {
        var row = document.createElement("div"); row.className = "link-item";
        var t = document.createElement("span"); t.textContent = url;
        var rm = document.createElement("button"); rm.type = "button"; rm.textContent = "Remove"; rm.setAttribute("aria-label", "Remove link " + url);
        rm.addEventListener("click", function () { links.splice(i, 1); renderLinks(); });
        row.appendChild(t); row.appendChild(rm); linkList.appendChild(row);
      });
    }
    function addLink() {
      if (!linkInput.value.trim()) return;
      var u = normalizeUrl(linkInput.value);
      if (!u) { linkErr.classList.remove("d-none"); return; }
      if (links.indexOf(u) === -1) links.push(u);
      linkInput.value = ""; linkErr.classList.add("d-none"); renderLinks();
    }
    document.getElementById("addLinkBtn").addEventListener("click", addLink);
    linkInput.addEventListener("input", function () { linkErr.classList.add("d-none"); });
    linkInput.addEventListener("keydown", function (e) { if (e.key === "Enter") { e.preventDefault(); addLink(); } });

    // When to post / Who can see it
    function paintVis() {
      document.getElementById("visHint").textContent = document.getElementById("vis-private").checked
        ? "Only you can see it." : "Students in this class can see it.";
    }
    document.querySelectorAll('input[name="timing"]').forEach(function (r) { r.addEventListener("change", function () { applyMode(); update(); sendHeight(); }); });
    document.querySelectorAll('input[name="vis"]').forEach(function (r) { r.addEventListener("change", paintVis); });
    paintVis();

    // Material source: my own, or drafted by AI (the draft fills the form so it can be edited)
    var aiTopic = document.getElementById("aiTopic"), aiGenBtn = document.getElementById("aiGenBtn"), aiMsg = document.getElementById("aiMsg");
    function aiMessage(text, bad) {
      aiMsg.textContent = text; aiMsg.style.color = bad ? "#8A1D17" : "#1B6B3A"; aiMsg.style.fontWeight = "600";
      aiMsg.classList.toggle("d-none", !text);
    }
    // ---- Build the PowerPoint / PDF in the browser and attach it to the form ----
    var generatedName = null;
    function loadScript(url) {
      return new Promise(function (resolve, reject) {
        var el = document.createElement("script"); el.src = url; el.onload = resolve;
        el.onerror = function () { reject(new Error("Couldn't load the file maker. Check your connection.")); };
        document.head.appendChild(el);
      });
    }
    function slug(t) { return (t || "material").toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "").slice(0, 50) || "material"; }
    // The built-in PDF fonts only cover Latin characters
    function latin(t) {
      return String(t).replace(/[\u2018\u2019]/g, "'").replace(/[\u201C\u201D]/g, '"').replace(/[\u2013\u2014]/g, "-")
        .replace(/\u2022/g, "-").replace(/\u2026/g, "...").replace(/\u2192/g, "->").replace(/[^\x09\x0A\x20-\x7E\xA0-\xFF]/g, "");
    }
    function buildPptx(title, sections) {
      return loadScript("https://cdn.jsdelivr.net/npm/pptxgenjs@3.12.0/dist/pptxgen.bundle.js").then(function () {
        var p = new PptxGenJS(); p.layout = "LAYOUT_16x9";
        var s = p.addSlide(); s.background = { color: "8B1E2D" };
        s.addText(title, { x: 0.6, y: 1.7, w: 8.8, h: 1.6, fontSize: 36, bold: true, color: "FFFFFF", fontFace: "Arial", valign: "middle" });
        s.addText("PUP LearnIQ", { x: 0.6, y: 3.5, w: 8.8, h: 0.5, fontSize: 16, color: "F3D9DC", fontFace: "Arial" });
        sections.forEach(function (sec) {
          var sl = p.addSlide();
          sl.addShape(p.ShapeType.rect, { x: 0, y: 0, w: 10, h: 0.18, fill: { color: "8B1E2D" } });
          sl.addText(sec.heading, { x: 0.5, y: 0.35, w: 9, h: 0.9, fontSize: 28, bold: true, color: "8B1E2D", fontFace: "Arial", valign: "middle" });
          sl.addText(sec.points.map(function (t) { return { text: t, options: { bullet: true, breakLine: true, paraSpaceAfter: 8 } }; }),
            { x: 0.6, y: 1.4, w: 8.8, h: 3.9, fontSize: 18, color: "201A1B", fontFace: "Arial", valign: "top", fit: "shrink" });
        });
        return p.write({ outputType: "blob" });
      }).then(function (blob) {
        return new File([blob], slug(title) + ".pptx", { type: "application/vnd.openxmlformats-officedocument.presentationml.presentation" });
      });
    }
    function buildPdf(title, sections) {
      return loadScript("https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js").then(function () {
        var doc = new window.jspdf.jsPDF({ unit: "mm", format: "a4" });
        var W = 170, left = 20, y = 24, bottom = 280;
        function need(h) { if (y + h > bottom) { doc.addPage(); y = 22; } }
        doc.setFont("helvetica", "bold"); doc.setFontSize(20); doc.setTextColor(139, 30, 45);
        doc.splitTextToSize(latin(title), W).forEach(function (l) { doc.text(l, left, y); y += 9; });
        y += 4;
        sections.forEach(function (sec) {
          need(16);
          doc.setFont("helvetica", "bold"); doc.setFontSize(14); doc.setTextColor(139, 30, 45);
          doc.splitTextToSize(latin(sec.heading), W).forEach(function (l) { need(8); doc.text(l, left, y); y += 7; });
          y += 1;
          doc.setFont("helvetica", "normal"); doc.setFontSize(11); doc.setTextColor(32, 26, 27);
          sec.points.forEach(function (pt) {
            var lines = doc.splitTextToSize(latin(pt), W - 6);
            need(lines.length * 5.5 + 2);
            doc.text("-", left, y);
            lines.forEach(function (l) { doc.text(l, left + 6, y); y += 5.5; });
            y += 1.5;
          });
          y += 5;
        });
        return new File([doc.output("blob")], slug(title) + ".pdf", { type: "application/pdf" });
      });
    }
    // Put the generated file in the Attachments box (replacing the previous generated one)
    function attachGenerated(file) {
      var input = document.getElementById("attachment"), dt = new DataTransfer();
      Array.prototype.forEach.call(input.files, function (f) { if (f.name !== generatedName) dt.items.add(f); });
      dt.items.add(file); input.files = dt.files; generatedName = file.name;
    }

    document.querySelectorAll('input[name="src"]').forEach(function (r) { r.addEventListener("change", function () { applyMode(); sendHeight(); if (document.getElementById("src-ai").checked) aiTopic.focus(); }); });
    aiTopic.addEventListener("input", function () { aiGenBtn.disabled = aiTopic.value.trim() === ""; });
    aiGenBtn.addEventListener("click", function () {
      if (aiTopic.value.trim() === "") return;
      aiGenBtn.disabled = true; aiGenBtn.textContent = "Generating\u2026"; aiMessage("");
      aiFetch("<?php echo e(route('classes.ai.material', $course)); ?>", {
        method: "POST", credentials: "same-origin",
        headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ topic: aiTopic.value.trim(), details: document.getElementById("aiDetails").value.trim(), format: (document.querySelector('input[name="fmt"]:checked') || {}).value || "text" })
      })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }, function () { return { ok: false, data: {} }; }); })
        .then(function (res) {
          if (!res.ok) {
            var e = res.data.errors;
            aiMessage(res.data.message || (e ? e[Object.keys(e)[0]][0] : "Couldn't generate right now. Try again."), true);
            return;
          }
          titleInput.value = res.data.title;
          document.getElementById("instructions").value = res.data.content;
          update();
          if (res.data.format === "pptx" || res.data.format === "pdf") {
            var build = res.data.format === "pptx" ? buildPptx : buildPdf;
            return build(res.data.title, res.data.sections).then(function (file) {
              attachGenerated(file);
              aiMessage("Done. \u201C" + file.name + "\u201D is attached below. Please review the file and the text before posting.", false);
            }, function (err) {
              aiMessage("The text is ready, but the file couldn't be made: " + err.message, true);
            });
          }
          aiMessage("Draft added below. Please review and edit it before posting.", false);
        })
        .catch(function () { aiMessage("Couldn't reach the AI. Check your connection and try again.", true); })
        .then(function () { aiGenBtn.textContent = "Regenerate"; aiGenBtn.disabled = aiTopic.value.trim() === ""; sendHeight(); });
    });

    // Type dropdown (same behaviour as the Classwork filter)
    var typeBtn = document.getElementById("typeBtn");
    var typeMenu = document.getElementById("typeMenu");
    var typeItems = typeMenu.querySelectorAll(".dropdown-item");
    function setMenu(open) {
      typeMenu.classList.toggle("show", open);
      typeBtn.classList.toggle("show", open);
      typeBtn.setAttribute("aria-expanded", String(open));
    }
    typeBtn.addEventListener("click", function (e) { e.stopPropagation(); setMenu(!typeMenu.classList.contains("show")); });
    document.addEventListener("click", function () { setMenu(false); });
    typeItems.forEach(function (item) {
      item.addEventListener("click", function () {
        typeItems.forEach(function (i) { i.classList.toggle("active", i === item); });
        document.getElementById("typeLabelText").textContent = item.textContent;
        mode = item.dataset.type;
        setMenu(false);
        applyMode();
        update();
        sendHeight();
      });
    });

    if (isWork && topics.length) {
      var sel = document.getElementById("topic");
      topics.forEach(function (t) { var o = document.createElement("option"); o.value = t; o.textContent = t; sel.appendChild(o); });
      show("topicGroup", true);
    }

    // Edit mode: fill the form with the existing post
    if (EDIT) {
      titleInput.value = EDIT.title || "";
      document.getElementById("instructions").value = EDIT.instructions || "";
      document.getElementById("due").value = EDIT.due || "";
      if (EDIT.points !== null && EDIT.points !== undefined) document.getElementById("points").value = EDIT.points;
      if (EDIT.weight !== null && EDIT.weight !== undefined) document.getElementById("weight").value = EDIT.weight;
      document.getElementById("topic").value = EDIT.topic || "";
      if (EDIT.upcoming) {
        document.getElementById("timing-upcoming").checked = true;
        document.getElementById("postAt").value = EDIT.postAt || "";
        document.getElementById("vis-" + (EDIT.visibility === "private" ? "private" : "public")).checked = true;
      }
      applyMode(); paintVis();

      var existingList = document.getElementById("existingList");
      if (EDIT.questions && EDIT.questions.length) questions = EDIT.questions.map(fromServer);
      EDIT.attachments.forEach(function (a) {
        var row = document.createElement("div"); row.className = "link-item";
        var t = document.createElement("span"); t.textContent = a.name;
        var rm = document.createElement("button"); rm.type = "button"; rm.textContent = "Remove";
        rm.setAttribute("aria-label", "Remove " + a.name);
        rm.addEventListener("click", function () { removedAttachments.push(a.id); row.remove(); sendHeight(); });
        row.appendChild(t); row.appendChild(rm); existingList.appendChild(row);
      });
      update();
    }

    if (isReuse) {
      var postList = document.getElementById("postList");
      if (!posts.length) {
        var none = document.createElement("div"); none.className = "text-body-secondary"; none.textContent = "No posts to reuse yet."; postList.appendChild(none);
      }
      posts.forEach(function (p, i) {
        var inp = document.createElement("input"); inp.type = "radio"; inp.className = "btn-check"; inp.name = "post"; inp.id = "post-" + i; inp.value = i;
        var lab = document.createElement("label"); lab.className = "btn btn-outline-pup"; lab.htmlFor = inp.id;
        lab.appendChild(document.createTextNode(p.title));
        var sm = document.createElement("small"); sm.textContent = KIND[p.kind] || "Post"; lab.appendChild(sm);
        postList.appendChild(inp); postList.appendChild(lab);
        inp.addEventListener("change", update);
      });
    }

    // Grading rubric: an AI or rule-based draft that the instructor edits before saving
    function hasRubric() { return (mode === "assignment" || mode === "question") && rubric.length > 0; }
    function rubricSum() {
      return Math.round(rubric.reduce(function (s, r) { return s + (Number(r.points) || 0); }, 0) * 100) / 100;
    }
    function rubricOk() {
      if (!hasRubric()) return true;
      var complete = rubric.every(function (r) { return String(r.criterion).trim() !== "" && Number(r.points) > 0; });
      return complete && Math.abs(rubricSum() - Number(document.getElementById("points").value)) < 0.001;
    }
    function paintRubric() {
      var total = document.getElementById("rubricTotal");
      document.getElementById("rubricTable").classList.toggle("d-none", !rubric.length);
      total.classList.toggle("d-none", !rubric.length);
      total.textContent = "Total: " + rubricSum() + " of " + (document.getElementById("points").value || 0)
        + (rubricOk() ? "" : ". Each row needs a name and points, and the total must match.");
      total.style.color = rubricOk() ? "" : "#8A1D17";
    }
    function rubricField(tag, row, key, label) {
      var el = document.createElement(tag);
      el.className = "form-control form-control-sm mb-1";
      el.setAttribute("aria-label", label);
      if (key === "points") { el.type = "number"; el.min = "0"; el.step = "any"; }
      else { el.maxLength = key === "criterion" ? 150 : 500; el.placeholder = label; }
      if (tag === "textarea") el.rows = 3;
      el.value = row[key];
      el.addEventListener("input", function () { row[key] = el.value; update(); });
      return el;
    }
    function renderRubric() {
      var body = document.getElementById("rubricRows");
      body.innerHTML = "";
      rubric.forEach(function (row, i) {
        var tr = document.createElement("tr"), a = document.createElement("td"), b = document.createElement("td"), c = document.createElement("td");
        a.style.minWidth = "180px";
        a.appendChild(rubricField("input", row, "criterion", "Criterion"));
        a.appendChild(rubricField("textarea", row, "description", "What earns full points"));
        b.appendChild(rubricField("input", row, "points", "Points"));
        var rm = document.createElement("button");
        rm.type = "button"; rm.className = "btn btn-sm btn-link text-danger p-0"; rm.textContent = "\u2715";
        rm.setAttribute("aria-label", "Remove criterion " + (i + 1));
        rm.addEventListener("click", function () { rubric.splice(i, 1); renderRubric(); update(); });
        c.appendChild(rm);
        tr.appendChild(a); tr.appendChild(b); tr.appendChild(c);
        body.appendChild(tr);
      });
      paintRubric();
    }
    function rubricMessage(text, isError) {
      var m = document.getElementById("rubricMsg");
      m.textContent = text;
      m.style.color = isError ? "#8A1D17" : "";
      m.classList.toggle("d-none", !text);
    }
    document.getElementById("rubricAdd").addEventListener("click", function () {
      if (rubric.length >= 10) return;
      rubric.push({ criterion: "", description: "", points: "" });
      renderRubric(); update();
    });
    document.getElementById("rubricGen").addEventListener("click", function () {
      var btn = this, title = titleInput.value.trim(), points = Number(document.getElementById("points").value);
      if (!title || !(points >= 1 && points <= 1000)) { rubricMessage("Enter a title and points (1 to 1000) first.", true); return; }
      if (rubric.length && !confirm("Replace the current rubric with a new draft?")) return;
      btn.disabled = true; btn.textContent = "Generating\u2026"; rubricMessage("");
      aiFetch("<?php echo e(route('classes.ai.rubric', $course)); ?>", {
        method: "POST", credentials: "same-origin",
        headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ title: title, instructions: document.getElementById("instructions").value.trim(), points: points })
      })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }, function () { return { ok: false, data: {} }; }); })
        .then(function (res) {
          if (!res.ok) { rubricMessage(res.data.message || "Couldn't generate right now. Try again.", true); return; }
          rubric = res.data.criteria;
          renderRubric(); update();
          rubricMessage(res.data.source === "ai" ? "AI draft. Please check it before saving." : "The AI wasn't available, so this is a basic template. Edit it to fit your task.", false);
        })
        .catch(function () { rubricMessage("Couldn't generate right now. Try again.", true); })
        .then(function () { btn.disabled = false; btn.textContent = "Generate Rubric"; });
    });
    renderRubric();

    // Create/Reuse stays disabled until the form is ready
    function update() {
      if (isReuse) { createBtn.disabled = !document.querySelector('input[name="post"]:checked'); return; }
      paintQuizErr();
      paintRubric();
      createBtn.disabled = titleInput.value.trim() === "" || (upcoming && !postAtOk()) || !pointsOk() || !weightOk() || !quizOk() || !rubricOk();
    }
    // Points: empty is fine, otherwise a number that is 0 or more
    function pointsOk() {
      var v = document.getElementById("points").value;
      return v === "" || (isFinite(Number(v)) && Number(v) >= 0);
    }
    (function () {
      var inp = document.getElementById("points"), err = document.getElementById("pointsErr");
      function check() { err.classList.toggle("d-none", pointsOk()); update(); }
      inp.addEventListener("input", check); inp.addEventListener("change", check);
    })();
    // Weight: empty is fine, otherwise a number from 0 to 100
    function weightOk() {
      var v = document.getElementById("weight").value;
      return v === "" || (isFinite(Number(v)) && Number(v) >= 0 && Number(v) <= 100);
    }
    (function () {
      var inp = document.getElementById("weight"), err = document.getElementById("weightErr");
      function check() { err.classList.toggle("d-none", weightOk()); update(); sendHeight(); }
      inp.addEventListener("input", check); inp.addEventListener("change", check);
    })();
    // Scheduled date and time must be in the future
    function postAtOk() {
      var v = document.getElementById("postAt").value;
      return v !== "" && new Date(v).getTime() > Date.now();
    }
    (function () {
      var inp = document.getElementById("postAt"), err = document.getElementById("postAtErr");
      var d = new Date(); d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
      inp.min = d.toISOString().slice(0, 16);
      function check() { err.classList.toggle("d-none", inp.value === "" || postAtOk()); update(); }
      inp.addEventListener("input", check); inp.addEventListener("change", check);
    })();
    titleInput.addEventListener("input", update);
    document.getElementById("due").addEventListener("input", update);
    document.getElementById("due").addEventListener("change", update);

    // ---- Quiz builder ----
    var TYPE_LABEL = { mc: "Multiple choice", tf: "True / False", short: "Short answer" };
    function el(tag, cls, text) { var e = document.createElement(tag); if (cls) e.className = cls; if (text !== undefined) e.textContent = text; return e; }
    function fromServer(q) {
      return { type: q.type, question: q.question || "", options: (q.options || []).slice(),
               correct: q.type === "short" || q.correct === undefined ? null : q.correct,
               answersText: (q.answers || []).join("; ") };
    }
    function blankQ(type) { return { type: type, question: "", options: type === "mc" ? ["", "", "", ""] : [], correct: null, answersText: "" }; }
    function toPayload(q) {
      var o = { type: q.type, question: q.question.trim() };
      if (q.type === "mc") { o.options = q.options.map(function (x) { return x.trim(); }); o.correct = q.correct; }
      else if (q.type === "tf") { o.correct = q.correct; }
      else { o.answers = q.answersText.split(";").map(function (x) { return x.trim(); }).filter(Boolean); }
      return o;
    }
    function qValid(q) {
      if (!q.question.trim()) return false;
      if (q.type === "mc") return q.options.length >= 2 && q.options.every(function (o) { return o.trim() !== ""; }) && q.correct !== null && q.correct < q.options.length;
      if (q.type === "tf") return q.correct === true || q.correct === false;
      return q.answersText.split(";").some(function (x) { return x.trim() !== ""; });
    }
    function quizOk() { return mode !== "quiz" || quizLocked || questions.every(qValid); }
    function paintQuizErr() {
      var e = document.getElementById("qErr");
      if (e) e.classList.toggle("d-none", quizOk() || mode !== "quiz");
    }
    function renderQuestions() {
      var list = document.getElementById("qList");
      list.innerHTML = "";
      questions.forEach(function (q, qi) {
        var card = el("div", "q-card"), top = el("div", "q-top");
        top.appendChild(el("span", "q-title", (qi + 1) + ". " + TYPE_LABEL[q.type]));
        if (!quizLocked) {
          var rm = el("button", "q-link", "Remove"); rm.type = "button";
          rm.addEventListener("click", function () { questions.splice(qi, 1); renderQuestions(); update(); sendHeight(); });
          top.appendChild(rm);
        }
        card.appendChild(top);

        var ta = el("textarea", "form-control mb-2"); ta.rows = 2; ta.placeholder = "Question"; ta.maxLength = 500; ta.value = q.question; ta.disabled = quizLocked;
        ta.setAttribute("aria-label", "Question " + (qi + 1));
        ta.addEventListener("input", function () { q.question = ta.value; update(); });
        card.appendChild(ta);

        if (q.type === "mc") {
          q.options.forEach(function (opt, oi) {
            var row = el("div", "q-opt");
            var r = el("input", "form-check-input"); r.type = "radio"; r.name = "qc" + qi; r.checked = q.correct === oi; r.disabled = quizLocked;
            r.setAttribute("aria-label", "Mark option " + (oi + 1) + " as the correct answer");
            r.addEventListener("change", function () { q.correct = oi; update(); });
            var t = el("input", "form-control"); t.type = "text"; t.placeholder = "Option " + (oi + 1); t.maxLength = 200; t.value = opt; t.disabled = quizLocked;
            t.addEventListener("input", function () { q.options[oi] = t.value; update(); });
            row.appendChild(r); row.appendChild(t);
            if (!quizLocked && q.options.length > 2) {
              var x = el("button", "q-link", "\u00D7"); x.type = "button"; x.setAttribute("aria-label", "Remove option " + (oi + 1));
              x.addEventListener("click", function () {
                q.options.splice(oi, 1);
                if (q.correct === oi) q.correct = null; else if (q.correct !== null && q.correct > oi) q.correct--;
                renderQuestions(); update(); sendHeight();
              });
              row.appendChild(x);
            }
            card.appendChild(row);
          });
          if (!quizLocked && q.options.length < 6) {
            var addOpt = el("button", "q-link", "+ Add option"); addOpt.type = "button";
            addOpt.addEventListener("click", function () { q.options.push(""); renderQuestions(); update(); sendHeight(); });
            card.appendChild(addOpt);
          }
          card.appendChild(el("div", "small text-body-secondary mt-1", "Select the circle next to the correct answer."));
        } else if (q.type === "tf") {
          [[true, "True"], [false, "False"]].forEach(function (pair) {
            var row = el("div", "q-opt");
            var r = el("input", "form-check-input"); r.type = "radio"; r.name = "qc" + qi; r.id = "qtf-" + qi + "-" + pair[1]; r.checked = q.correct === pair[0]; r.disabled = quizLocked;
            r.addEventListener("change", function () { q.correct = pair[0]; update(); });
            var l = el("label", null, pair[1]); l.htmlFor = r.id;
            row.appendChild(r); row.appendChild(l); card.appendChild(row);
          });
          card.appendChild(el("div", "small text-body-secondary", "Select the correct answer."));
        } else {
          var a = el("input", "form-control"); a.type = "text"; a.placeholder = "Accepted answer(s)"; a.maxLength = 300; a.value = q.answersText; a.disabled = quizLocked;
          a.setAttribute("aria-label", "Accepted answers for question " + (qi + 1));
          a.addEventListener("input", function () { q.answersText = a.value; update(); });
          card.appendChild(a);
          card.appendChild(el("div", "small text-body-secondary mt-1", "Separate several accepted answers with a semicolon (;). Capital letters are ignored."));
        }
        list.appendChild(card);
      });
      document.getElementById("qAddBar").classList.toggle("d-none", quizLocked);
      document.getElementById("qAi").classList.toggle("d-none", quizLocked);
      document.getElementById("qLocked").classList.toggle("d-none", !quizLocked);
    }
    document.querySelectorAll("[data-add]").forEach(function (b) {
      b.addEventListener("click", function () {
        questions.push(blankQ(b.dataset.add)); renderQuestions(); update(); sendHeight();
        var tas = document.querySelectorAll("#qList textarea"); if (tas.length) tas[tas.length - 1].focus();
      });
    });

    // Generate questions with AI (they are added to the list for the instructor to check)
    var qaTopic = document.getElementById("qaTopic"), qaBtn = document.getElementById("qaBtn"), qaMsg = document.getElementById("qaMsg");
    function qaMessage(text, bad) {
      qaMsg.textContent = text; qaMsg.style.color = bad ? "#8A1D17" : "#1B6B3A"; qaMsg.style.fontWeight = "600";
      qaMsg.classList.toggle("d-none", !text);
    }
    qaTopic.addEventListener("input", function () { qaBtn.disabled = qaTopic.value.trim() === ""; });
    qaBtn.addEventListener("click", function () {
      if (qaTopic.value.trim() === "") return;
      qaBtn.disabled = true; qaBtn.textContent = "Generating\u2026"; qaMessage("");
      aiFetch("<?php echo e(route('classes.ai.quiz', $course)); ?>", {
        method: "POST", credentials: "same-origin",
        headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ topic: qaTopic.value.trim(), count: Number(document.getElementById("qaCount").value) })
      })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }, function () { return { ok: false, data: {} }; }); })
        .then(function (res) {
          if (!res.ok) {
            var e = res.data.errors;
            qaMessage(res.data.message || (e ? e[Object.keys(e)[0]][0] : "Couldn't generate right now. Try again."), true);
            return;
          }
          res.data.questions.forEach(function (q) { questions.push(fromServer(q)); });
          renderQuestions(); update();
          qaMessage("Added " + res.data.questions.length + " questions. Please check every answer before posting.", false);
        })
        .catch(function () { qaMessage("Couldn't reach the AI. Check your connection and try again.", true); })
        .then(function () { qaBtn.textContent = "Generate questions"; qaBtn.disabled = qaTopic.value.trim() === ""; sendHeight(); });
    });
    renderQuestions();

    function closeDialog() {
      if (inFrame) window.parent.postMessage("close-work", "*");
      else window.location.href = "<?php echo e(route('classes.classwork', $course)); ?>";
    }
    document.getElementById("cancelBtn").addEventListener("click", closeDialog);
    document.addEventListener("keydown", function (e) {
      if (e.key !== "Escape") return;
      if (typeMenu.classList.contains("show")) { setMenu(false); typeBtn.focus(); } else closeDialog();
    });

    document.getElementById("workForm").addEventListener("submit", function (e) {
      e.preventDefault();
      var payload;
      if (isReuse) {
        var picked = document.querySelector('input[name="post"]:checked');
        if (!picked) return;
        var p = posts[+picked.value];
        payload = { type: "work-done", work: { postId: p.id, kind: p.kind, title: p.title } };
      } else if (isTopic) {
        if (titleInput.value.trim() === "") return;
        payload = { type: "topic-done", name: titleInput.value.trim() };
      } else {
        if (titleInput.value.trim() === "") return;
        if (upcoming && !postAtOk()) return;
        if (!pointsOk() || !weightOk()) return;
        if (linkInput.value.trim()) addLink();   // a link typed but not yet added
        if (!linkErr.classList.contains("d-none")) { linkInput.focus(); return; }
        var attachments = [];
        Array.prototype.forEach.call(document.getElementById("attachment").files, function (f) { attachments.push({ kind: "file", name: f.name }); });
        links.forEach(function (u) { attachments.push({ kind: "link", url: u }); });
        payload = { type: "work-done", work: {
          kind: mode,
          title: titleInput.value.trim(),
          instructions: document.getElementById("instructions").value.trim(),
          due: cfg.due ? document.getElementById("due").value : "",
          attachments: attachments,
          points: (cfg.due && document.getElementById("points").value !== "") ? Number(document.getElementById("points").value) : null,
          weight: (cfg.due && document.getElementById("weight").value !== "") ? Number(document.getElementById("weight").value) : null,
          upcoming: upcoming,
          postAt: upcoming ? document.getElementById("postAt").value : "",
          visibility: (upcoming && document.getElementById("vis-private").checked) ? "private" : "public",
          keepTiming: lockedTiming,
          questions: (mode === "quiz" && !quizLocked) ? questions.map(toPayload) : undefined,
          removedAttachments: removedAttachments,
          rubric: hasRubric() ? rubric : [],
          topic: document.getElementById("topic").value
        } };
      }
var files = isWork ? Array.prototype.slice.call(document.getElementById("attachment").files) : [];
      var url = isTopic ? "<?php echo e(route('classes.topics.store', $course)); ?>"
              : EDIT    ? "<?php echo e(url('/classes/' . $course->id . '/posts')); ?>/" + EDIT.id
              :           "<?php echo e(route('classes.work.store', $course)); ?>";
      var body = isTopic ? { name: payload.name } : { work: payload.work };
      createBtn.disabled = true;
      var fd = new FormData();
      fd.append("payload", JSON.stringify(body));
      files.forEach(function (f) { fd.append("files[]", f); });
      fetch(url, { method: "POST", body: fd, credentials: "same-origin",
        headers: { "Accept": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content } })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
          if (!res.ok) { createBtn.disabled = false; var e = res.data.errors; alert(e ? e[Object.keys(e)[0]][0] : "Couldn't save."); return; }
          if (inFrame) window.parent.postMessage({ type: isTopic ? "topic-done" : "work-done" }, "*");
          else window.location.href = "<?php echo e(route('classes.classwork', $course)); ?>";
        });
    });

    // Tell the pop-up how tall the card is so the frame fits it exactly
    function sendHeight() { if (inFrame) window.parent.postMessage({ type: "work-height", height: card.offsetHeight }, "*"); }
    window.addEventListener("load", function () { sendHeight(); (isReuse ? createBtn : titleInput).focus(); });
    if (window.ResizeObserver) new ResizeObserver(sendHeight).observe(card);
  })();
</script>
</body>
</html><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/dialogs/work.blade.php ENDPATH**/ ?>