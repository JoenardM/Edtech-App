<div class="bg-white border-bottom px-3 px-lg-4">
  <ul class="nav nav-underline overflow-auto flex-nowrap">
    <li class="nav-item"><a class="nav-link text-nowrap <?php echo e($active === 'stream' ? 'active' : ''); ?>" <?php if($active === 'stream'): ?> aria-current="page" <?php endif; ?> href="<?php echo e(route('classes.stream', $course)); ?>">Stream</a></li>
    <li class="nav-item"><a class="nav-link text-nowrap <?php echo e($active === 'classwork' ? 'active' : ''); ?>" <?php if($active === 'classwork'): ?> aria-current="page" <?php endif; ?> href="<?php echo e(route('classes.classwork', $course)); ?>">Classwork</a></li>
    <li class="nav-item"><a class="nav-link text-nowrap <?php echo e($active === 'people' ? 'active' : ''); ?>" <?php if($active === 'people'): ?> aria-current="page" <?php endif; ?> href="<?php echo e(route('classes.people', $course)); ?>">People</a></li>
    <li class="nav-item"><a class="nav-link text-nowrap <?php echo e($active === 'grades' ? 'active' : ''); ?>" <?php if($active === 'grades'): ?> aria-current="page" <?php endif; ?> href="<?php echo e(route('classes.grades', $course)); ?>">Grades</a></li>
    <?php if($isInstructor): ?>
      <li class="nav-item"><a class="nav-link text-nowrap <?php echo e($active === 'insights' ? 'active' : ''); ?>" <?php if($active === 'insights'): ?> aria-current="page" <?php endif; ?> href="<?php echo e(route('classes.insights', $course)); ?>">AI Insights</a></li>
    <?php else: ?>
      <li class="nav-item"><a class="nav-link text-nowrap <?php echo e($active === 'studytips' ? 'active' : ''); ?>" <?php if($active === 'studytips'): ?> aria-current="page" <?php endif; ?> href="<?php echo e(route('classes.studytips', $course)); ?>">Study tips</a></li>
    <?php endif; ?>
  </ul>
</div>
<?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/partials/tabs.blade.php ENDPATH**/ ?>