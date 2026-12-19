<?php $__currentLoopData = $post->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="attach mb-2">
    <?php if($a->href()): ?>
      <a href="<?php echo e($a->href()); ?>" <?php if($a->kind === 'link'): ?> target="_blank" rel="noopener noreferrer" <?php endif; ?>><?php echo e($a->name ?: $a->url); ?></a>
    <?php else: ?>
      <?php echo e($a->name); ?>

    <?php endif; ?>
  </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/partials/attachments.blade.php ENDPATH**/ ?>