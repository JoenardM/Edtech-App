<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title>New announcement – PUP LearnIQ</title>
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

    .create-card { background: #fff; border-radius: 28px; padding: 32px 32px 28px; width: 100%; max-width: 560px; position: relative; overflow: hidden; }
    .create-card h1 { font-size: 1.5rem; font-weight: 800; margin: 6px 0 4px; letter-spacing: -0.01em; }
    .create-card .lead-text { color: var(--cc-muted); font-size: .95rem; }
    .create-card .field-label { font-weight: 700; font-size: .875rem; margin-bottom: 8px; display: block; }

    /* Audience summary */
    .audience { display: flex; align-items: center; gap: 10px; background: #F7F3F1; border-radius: 14px; padding: 10px 14px; font-size: .9rem; }
    .audience .dot { width: 10px; height: 10px; border-radius: 50%; background: var(--cc-maroon); flex: none; }
    .audience strong { font-weight: 700; }

    /* Message editor: tools sit on top, message area below */
    .composer { border: 1.5px solid var(--cc-line); border-radius: 14px; background: #fff; }
    .composer:hover { border-color: #CFC5C1; }
    .composer:focus-within { border-color: var(--cc-maroon); box-shadow: 0 0 0 .2rem rgba(139, 30, 45, .15); }
    .tools { display: flex; flex-wrap: wrap; align-items: center; gap: 4px; padding: 6px 8px; background: #FBF8F6; border-bottom: 1px solid var(--cc-line); border-radius: 12px 12px 0 0; }
    .tools .sep { width: 1px; height: 20px; background: var(--cc-line); margin: 0 4px; }
    .split { position: relative; display: flex; }
    .split .tool svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; display: block; }
    .split .tool svg text { fill: currentColor; stroke: none; font-size: 7px; font-weight: 700; font-family: inherit; }
    .split .tool.main { border-radius: 8px 0 0 8px; padding: 0 8px; min-width: 36px; }
    .split .tool.caret { border-radius: 0 8px 8px 0; min-width: 24px; padding: 0 4px; font-size: .7rem; }
    .list-menu { display: none; position: absolute; top: 100%; left: 0; z-index: 5; margin-top: 4px; min-width: 200px; background: #fff; border-radius: 14px; padding: 6px; box-shadow: 0 6px 24px rgba(60,30,30,.18); list-style: none; }
    .split.open .list-menu { display: block; }
    .list-menu button { display: flex; align-items: center; gap: 12px; width: 100%; border: 0; background: transparent; border-radius: 10px; padding: 8px 12px; text-align: left; font-size: .875rem; font-weight: 600; color: #201A1B; min-height: 40px; }
    .list-menu button:hover { background: #F7F3F1; }
    .list-menu button:focus-visible { outline: 2px solid var(--cc-maroon); outline-offset: -2px; }
    .list-menu .sample { min-width: 58px; color: var(--cc-muted); font-weight: 500; letter-spacing: .04em; }
    .list-menu button[aria-checked="true"] { background: #F3DDE0; color: var(--cc-maroon); }
    .tool { min-height: 34px; min-width: 38px; border: 0; background: transparent; border-radius: 8px; font-weight: 700; font-size: .85rem; color: #201A1B; padding: 0 10px; }
    .tool:hover { background: #F1ECEA; }
    .tool[aria-pressed="true"] { background: #F3DDE0; color: var(--cc-maroon); }
    .tool:focus-visible { outline: 2px solid var(--cc-maroon); outline-offset: 1px; }
    .editor { min-height: 140px; max-height: 260px; overflow-y: auto; padding: 14px 16px; outline: none; line-height: 1.55; }
    .editor:empty::before { content: attr(data-placeholder); color: #8C8486; pointer-events: none; }
    .editor ul, .editor ol { margin: 0; padding-left: 1.6rem; }
    .count { font-size: .75rem; color: var(--cc-muted); text-align: right; margin-top: 6px; }

    /* Attachments */
    .add-row { display: flex; flex-wrap: wrap; gap: 8px; }
    .add-row .btn { border-radius: 999px; font-size: .8rem; min-height: 38px; padding: 6px 16px; }
    .chip-list { display: flex; flex-direction: column; gap: 8px; }
    .chip { display: flex; align-items: center; gap: 10px; background: #fff; border: 1.5px solid #C9BDB8; border-radius: 12px; padding: .5rem .5rem .5rem 1rem; font-size: .85rem; font-weight: 600; }
    .chip .name { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .chip .kind { font-size: .7rem; letter-spacing: .04em; text-transform: uppercase; color: var(--cc-muted); }
    .chip button { border: 0; background: transparent; border-radius: 8px; min-height: 32px; min-width: 32px; font-size: 1.1rem; line-height: 1; color: var(--cc-muted); }
    .chip button:hover { background: #F1ECEA; color: #201A1B; }
    .create-card .form-control { border: 1.5px solid var(--cc-line); border-radius: 14px; box-shadow: none; }
    .create-card .form-control:focus { border-color: var(--cc-maroon); box-shadow: 0 0 0 .2rem rgba(139, 30, 45, .15); }
    .create-card .form-control.is-invalid { border-color: #B3261E; background-image: none; }
    .create-card .invalid-feedback { color: #8A1D17; font-weight: 600; font-size: .8125rem; }

    /* Buttons: solid maroon, softly rounded square corners */
    .create-card .actions .btn { border-radius: 8px; font-weight: 700; padding: 10px 24px; transition: opacity .15s, filter .15s, background-color .15s; }
    .create-card #postBtn { background: var(--cc-maroon); border-color: var(--cc-maroon); color: #fff; box-shadow: 0 2px 6px rgba(139, 30, 45, .35); }
    .create-card #postBtn:hover:not(:disabled) { background: #741524; border-color: #741524; }
    /* Not ready yet (empty message): faded and slightly blurred */
    .create-card #postBtn:disabled { background: var(--cc-maroon); border-color: var(--cc-maroon); color: #fff; opacity: .35; filter: blur(.6px); box-shadow: none; cursor: not-allowed; }

    @media(max-width: 480px) { .create-card { padding: 28px 20px 22px; border-radius: 22px; } }
  </style>
</head>
<body>
<div class="create-card" id="card">
  <form id="announceForm" novalidate>
    <h1>New announcement</h1>
    <p class="lead-text mb-4">Share an update with your class.</p>

    <div class="audience mb-3" aria-label="Audience">
      <span class="dot" aria-hidden="true"></span>
      <span>Posting to <strong><?php echo e($course->name); ?></strong> · All students</span>
    </div>

    <div class="mb-1">
      <span class="field-label" id="msgLabel">Message *</span>
      <div class="composer">
        <div class="tools" role="toolbar" aria-label="Text formatting">
          <button type="button" class="tool" data-cmd="bold" aria-pressed="false" aria-label="Bold"><b>B</b></button>
          <button type="button" class="tool" data-cmd="italic" aria-pressed="false" aria-label="Italic"><i>I</i></button>
          <button type="button" class="tool" data-cmd="underline" aria-pressed="false" aria-label="Underline"><u>U</u></button>
          <span class="sep" aria-hidden="true"></span>
          <div class="split" id="listSplit">
            <button type="button" class="tool main" id="listMain" aria-pressed="false" aria-label="Bulleted list"></button>
            <button type="button" class="tool caret" id="listCaret" aria-haspopup="menu" aria-expanded="false" aria-label="Choose list type">&#9662;</button>
            <ul class="list-menu" role="menu" aria-label="List type">
              <li role="none"><button type="button" role="menuitemradio" aria-checked="true" data-kind="ul"><span class="sample">&#9679; &#9679; &#9679;</span>Bullets</button></li>
              <li role="none"><button type="button" role="menuitemradio" aria-checked="false" data-kind="ol"><span class="sample">1. 2. 3.</span>Numbers</button></li>
            </ul>
          </div>
        </div>
        <div class="editor" id="editor" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="msgLabel" data-placeholder="Write your announcement here"></div>
      </div>
      <div class="count"><span id="count">0</span> / 1000</div>
    </div>

    <div class="mb-3">
      <span class="field-label">Attachments (optional)</span>
      <div class="add-row">
        <button type="button" class="btn btn-outline-pup" id="fileBtn">Attach file</button>
        <button type="button" class="btn btn-outline-pup" id="linkBtn" aria-expanded="false" aria-controls="linkRow">Add link</button>
        <input type="file" id="fileInput" class="d-none" multiple>
      </div>

      <div class="d-none mt-2" id="linkRow">
        <div class="d-flex gap-2">
          <input type="url" class="form-control" id="linkInput" placeholder="https://" aria-label="Link address" aria-describedby="linkErr" autocomplete="off">
          <button type="button" class="btn btn-primary rounded-pill px-4" id="linkAdd">Add</button>
        </div>
        <div class="invalid-feedback" id="linkErr">Enter a full web address that starts with http:// or https://</div>
      </div>

      <div class="chip-list mt-2" id="chips"></div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4 actions">
      <button type="button" class="btn btn-outline-pup" id="cancelBtn">Cancel</button>
      <button type="submit" class="btn btn-primary" id="postBtn" disabled>Post</button>
    </div>
  </form>
</div>

<script>
  (function () {
    var MAX = 1000;
    var editor = document.getElementById("editor");
    var postBtn = document.getElementById("postBtn");
    var countEl = document.getElementById("count");
    var card = document.getElementById("card");
    var chips = document.getElementById("chips");
    var attachments = [];
    var inFrame = window.parent !== window;
    if (!inFrame) document.body.classList.add("standalone");

    /* ----- Editor ----- */
    function text() { return editor.textContent; }
    function refresh() {
      // An emptied editor can leave a stray <br>; clear it so the placeholder shows again
      if (text().trim() === "" && !editor.querySelector("li")) editor.innerHTML = "";
      countEl.textContent = text().length;
      postBtn.disabled = text().trim() === "" || text().length > MAX;
      countEl.parentNode.style.color = text().length > MAX ? "#8A1D17" : "";
    }
    editor.addEventListener("input", refresh);
    // Paste as plain text so no outside styling comes in
    editor.addEventListener("paste", function (e) {
      e.preventDefault();
      var t = (e.clipboardData || window.clipboardData).getData("text/plain");
      document.execCommand("insertText", false, t);
    });

    var fmtTools = document.querySelectorAll(".tool[data-cmd]");
    fmtTools.forEach(function (b) {
      b.addEventListener("mousedown", function (e) { e.preventDefault(); });   // keep the text selection
      b.addEventListener("click", function () { editor.focus(); document.execCommand(b.dataset.cmd); syncTools(); refresh(); });
    });

    /* ----- List: choose bullets or numbers ----- */
    var LISTS = { ul: { cmd: "insertUnorderedList", tag: "UL", label: "Bulleted list" }, ol: { cmd: "insertOrderedList", tag: "OL", label: "Numbered list" } };
    var ICONS = {
      ul: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="4.5" cy="6" r="1.2"/><circle cx="4.5" cy="12" r="1.2"/><circle cx="4.5" cy="18" r="1.2"/><path d="M9 6h12M9 12h12M9 18h12"/></svg>',
      ol: '<svg viewBox="0 0 24 24" aria-hidden="true"><text x="1" y="8">1</text><text x="1" y="14">2</text><text x="1" y="20">3</text><path d="M9 6h12M9 12h12M9 18h12"/></svg>'
    };
    var split = document.getElementById("listSplit");
    var listMain = document.getElementById("listMain");
    var listCaret = document.getElementById("listCaret");
    var menuBtns = split.querySelectorAll(".list-menu button");
    var kind = "ul";

    function setKind(k) {
      kind = k;
      listMain.innerHTML = ICONS[k];
      listMain.setAttribute("aria-label", LISTS[k].label);
      menuBtns.forEach(function (b) { b.setAttribute("aria-checked", String(b.dataset.kind === k)); });
    }
    function currentList() {
      var sel = window.getSelection();
      if (!sel.rangeCount) return null;
      var n = sel.anchorNode;
      while (n && n !== editor) {
        if (n.nodeType === 1 && (n.tagName === "UL" || n.tagName === "OL")) return n;
        n = n.parentNode;
      }
      return null;
    }
    function closeMenus() { split.classList.remove("open"); listCaret.setAttribute("aria-expanded", "false"); }
    function anyMenuOpen() { return split.classList.contains("open"); }

    [listMain, listCaret].concat(Array.prototype.slice.call(menuBtns)).forEach(function (b) {
      b.addEventListener("mousedown", function (e) { e.preventDefault(); });   // keep the text selection
    });
    // Main button: start or stop the chosen kind of list
    listMain.addEventListener("click", function () {
      closeMenus(); editor.focus();
      document.execCommand(LISTS[kind].cmd);
      syncTools(); refresh();
    });
    // Arrow: open the choice of bullets or numbers
    listCaret.addEventListener("click", function () {
      var wasOpen = anyMenuOpen();
      closeMenus();
      if (!wasOpen) { split.classList.add("open"); listCaret.setAttribute("aria-expanded", "true"); }
    });
    // Choosing a kind switches the button and applies it to the current line
    menuBtns.forEach(function (b) {
      b.addEventListener("click", function () {
        var k = b.dataset.kind;
        setKind(k); editor.focus();
        var cur = currentList();
        if (!cur || cur.tagName !== LISTS[k].tag) document.execCommand(LISTS[k].cmd);
        closeMenus(); syncTools(); refresh();
      });
    });
    document.addEventListener("click", function (e) { if (!e.target.closest(".split")) closeMenus(); });

    function syncTools() {
      fmtTools.forEach(function (b) { b.setAttribute("aria-pressed", String(document.queryCommandState(b.dataset.cmd))); });
      var cur = currentList();
      if (cur) setKind(cur.tagName === "OL" ? "ol" : "ul");
      listMain.setAttribute("aria-pressed", String(!!cur));
    }
    document.addEventListener("selectionchange", function () { if (document.activeElement === editor) syncTools(); });
    setKind("ul");

    /* ----- Attachments ----- */
    function renderChips() {
      chips.innerHTML = "";
      attachments.forEach(function (a, i) {
        var row = document.createElement("div"); row.className = "chip";
        var kind = document.createElement("span"); kind.className = "kind"; kind.textContent = a.kind;
        var name = document.createElement("span"); name.className = "name"; name.textContent = a.kind === "link" ? a.url : a.name;
        var x = document.createElement("button"); x.type = "button"; x.textContent = "\u00D7"; x.setAttribute("aria-label", "Remove " + (a.name || a.url));
        x.addEventListener("click", function () { attachments.splice(i, 1); renderChips(); });
        row.appendChild(kind); row.appendChild(name); row.appendChild(x);
        chips.appendChild(row);
      });
    }
    var fileInput = document.getElementById("fileInput");
    document.getElementById("fileBtn").addEventListener("click", function () { fileInput.click(); });
    fileInput.addEventListener("change", function () {
      Array.prototype.forEach.call(fileInput.files, function (f) { attachments.push({ kind: "file", name: f.name, file: f }); });
      fileInput.value = "";
      renderChips();
    });

    var linkRow = document.getElementById("linkRow");
    var linkInput = document.getElementById("linkInput");
    var linkBtn = document.getElementById("linkBtn");
    linkBtn.addEventListener("click", function () {
      var open = linkRow.classList.toggle("d-none") === false;
      linkBtn.setAttribute("aria-expanded", String(open));
      if (open) linkInput.focus();
    });
    function addLink() {
      var v = linkInput.value.trim(), ok = false;
      try { var u = new URL(v); ok = u.protocol === "http:" || u.protocol === "https:"; } catch (e) {}
      linkInput.classList.toggle("is-invalid", !ok);
      document.getElementById("linkErr").classList.toggle("d-block", !ok);
      if (!ok) return;
      attachments.push({ kind: "link", url: v });
      linkInput.value = ""; renderChips();
    }
    document.getElementById("linkAdd").addEventListener("click", addLink);
    linkInput.addEventListener("keydown", function (e) { if (e.key === "Enter") { e.preventDefault(); addLink(); } });
    linkInput.addEventListener("input", function () { linkInput.classList.remove("is-invalid"); document.getElementById("linkErr").classList.remove("d-block"); });

    /* ----- Close / post ----- */
    function closeDialog() {
      if (inFrame) window.parent.postMessage("close-announce", "*");
      else window.location.href = "<?php echo e(route('classes.stream', $course)); ?>";
    }
    document.getElementById("cancelBtn").addEventListener("click", closeDialog);
    document.addEventListener("keydown", function (e) {
      if (e.key !== "Escape") return;
      if (anyMenuOpen()) { closeMenus(); return; }
      closeDialog();
    });

    document.getElementById("announceForm").addEventListener("submit", function (e) {
      e.preventDefault();
      if (postBtn.disabled) return;
postBtn.disabled = true;
      var files = attachments.filter(function (a) { return a.kind === "file"; }).map(function (a) { return a.file; });
      var items = attachments.map(function (a) { return a.kind === "link" ? { kind: "link", url: a.url } : { kind: "file", name: a.name }; });
      var fd = new FormData();
      fd.append("payload", JSON.stringify({ html: editor.innerHTML, attachments: items }));
      files.forEach(function (f) { fd.append("files[]", f); });
      fetch("<?php echo e(route('classes.announce.store', $course)); ?>", { method: "POST", body: fd, credentials: "same-origin",
        headers: { "Accept": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content } })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
          if (!res.ok) { postBtn.disabled = false; var e = res.data.errors; alert(e ? e[Object.keys(e)[0]][0] : "Couldn't post."); return; }
          if (inFrame) window.parent.postMessage({ type: "announce-done" }, "*");
          else window.location.href = "<?php echo e(route('classes.stream', $course)); ?>";
        });
    });

    // Tell the pop-up how tall the card is so the frame fits it exactly
    function sendHeight() { if (inFrame) window.parent.postMessage({ type: "announce-height", height: card.offsetHeight }, "*"); }
    window.addEventListener("load", function () { sendHeight(); editor.focus(); });
    if (window.ResizeObserver) new ResizeObserver(sendHeight).observe(card);
  })();
</script>
</body>
</html>
<?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/dialogs/announce.blade.php ENDPATH**/ ?>