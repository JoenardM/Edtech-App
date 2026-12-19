<div class="modal fade" id="joinModal" tabindex="-1" aria-label="Join class" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
    <div class="modal-content bg-transparent border-0 shadow-none">
      <iframe id="joinFrame" title="Join class" class="w-100 border-0" style="height: 360px; background: transparent;" allowtransparency="true"></iframe>
    </div>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    initDialog({ modal: 'joinModal', frame: 'joinFrame', prefix: 'join', src: "<?php echo e(route('classes.join.dialog')); ?>" });
  });
</script>
<?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/partials/join-modal.blade.php ENDPATH**/ ?>