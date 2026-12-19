/* Pop-up dialogs are the original standalone pages loaded in an iframe.
   They talk to the parent with postMessage: close-X, X-height, X-done. */
function initDialog(o) {
  var modalEl = document.getElementById(o.modal);
  var frame = document.getElementById(o.frame);
  modalEl.addEventListener('show.bs.modal', function () {
    frame.src = typeof o.src === 'function' ? o.src() : o.src;
  });
  modalEl.addEventListener('hidden.bs.modal', function () {
    frame.src = 'about:blank';
    if (o.after) o.after();
  });
  window.addEventListener('message', function (e) {
    if (e.source !== frame.contentWindow) return;
    var d = e.data;
    if (d === 'close-' + o.prefix) {
      bootstrap.Modal.getOrCreateInstance(modalEl).hide();
    } else if (d && d.type === o.prefix + '-height') {
      frame.style.height = Math.min(d.height, window.innerHeight - 32) + 'px';
    } else if (d && (d.type === o.prefix + '-done' || d.type === 'topic-done')) {
      if (d.url && /^\/[\w\/-]*$/.test(new URL(d.url, location.origin).pathname) && new URL(d.url, location.origin).origin === location.origin) {
        window.location.href = d.url;
      } else {
        window.location.reload();
      }
    }
  });
}
