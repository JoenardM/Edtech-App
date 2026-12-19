<script>
  // ---- Optional AI suggestions: nothing is requested until the instructor clicks the button ----
  (function () {
    var intro = document.getElementById("aiIntro");
    var loading = document.getElementById("aiLoading");
    var errorBox = document.getElementById("aiError");
    var results = document.getElementById("aiResults");
    var footer = document.getElementById("aiFooter");

    function fetchStrategies() {
      return fetch("<?php echo e(route('classes.ai.suggestions', $course)); ?>", { credentials: "same-origin", headers: { "Accept": "application/json" } })
        .then(function (r) { if (!r.ok) throw new Error("failed"); return r.json(); })
        .then(function (d) { return d.suggestions; });
    }

    function el(tag, cls, text) {
      var e = document.createElement(tag);
      if (cls) e.className = cls;
      if (text) e.textContent = text;
      return e;
    }
    function render(list) {
      results.innerHTML = "";
      list.forEach(function (st) {
        var card = el("article", "strategy");
        card.appendChild(el("span", "tag", st.tag));
        card.appendChild(el("h3", "", st.title));
        card.appendChild(el("p", "why", st.why));
        var ul = el("ul");
        st.tips.forEach(function (t) { ul.appendChild(el("li", "", t)); });
        card.appendChild(ul);
        results.appendChild(card);
      });
    }

    function show(which) {
      intro.classList.toggle("d-none", which !== "intro");
      loading.classList.toggle("d-none", which !== "loading");
      errorBox.classList.toggle("d-none", which !== "error");
      results.classList.toggle("d-none", which !== "results");
      results.classList.toggle("d-flex", which === "results");
      footer.classList.toggle("d-none", which !== "results");
    }

    function request() {
      show("loading");
      fetchStrategies().then(function (list) {
        render(list);
        show("results");
      }).catch(function () { show("error"); });
    }

    document.getElementById("getBtn").addEventListener("click", request);
    document.getElementById("retryBtn").addEventListener("click", request);
    document.getElementById("regenBtn").addEventListener("click", request);
    document.getElementById("hideBtn").addEventListener("click", function () {
      results.innerHTML = "";
      show("intro");
    });
  })();
</script>
<?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/partials/ai-insights-script.blade.php ENDPATH**/ ?>