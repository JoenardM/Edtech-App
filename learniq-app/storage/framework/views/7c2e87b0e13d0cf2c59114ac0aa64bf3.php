<?php
  $colors = ['#8B1E2D', '#1F6F6B', '#3B4A9E', '#B07A12'];
  $mine = $isInstructor ? null : $post->submissionFor($user->id);
  $myPct = $mine?->percent($post->points);
  $avg = $post->averagePercent();
  // Scheduled for later: students see the date but can't open the work or turn in until then
  $opensAt = $post->publish_at && $post->publish_at->isFuture() ? $post->publish_at : null;
  $locked = !$isInstructor && $opensAt !== null;
?>
<div class="card-body border-top px-4 py-3 d-flex gap-3">
  <span class="avatar" <?php if($post->isGraded()): ?> style="background:<?php echo e($colors[$post->id % 4]); ?>" <?php endif; ?>></span>
  <div class="flex-grow-1">
    <div class="d-flex justify-content-between align-items-start gap-2">
    <a class="fw-bold text-decoration-none text-reset" href="<?php echo e(route('classes.posts.show', [$post->course_id, $post])); ?>"><?php echo e($post->heading()); ?></a>
    <?php if($isInstructor): ?>
    <a class="small fw-bold text-decoration-none" style="color:var(--pup-maroon)" href="<?php echo e(route('classes.posts.show', [$post->course_id, $post])); ?>?edit=1">Edit</a>
    <?php endif; ?>
    </div>
    <div class="small text-body-secondary mb-2">
      <?php if($post->kind === 'material'): ?>
        Posted <?php echo e($post->postedAt()->format('M j, Y')); ?>

      <?php else: ?>
        <?php echo e($post->due_date ? 'Due ' . $post->due_date->format('M j, Y') : 'No due date'); ?>

      <?php endif; ?>
    </div>
    <?php if($post->body && !$locked): ?>
      <div class="small mb-2"><?php echo nl2br(e($post->body)); ?></div>
    <?php endif; ?>
    <div class="d-flex flex-wrap gap-2 mb-2">
      <?php if($locked): ?>
        <span class="badge rounded-pill badge-neutral">Available <?php echo e($opensAt->format('M j, Y g:i A')); ?></span>
      <?php endif; ?>
      <?php if($isInstructor): ?>
        <?php if($post->isGraded()): ?>
          <span class="badge rounded-pill badge-neutral"><?php echo e($post->turnedInCount()); ?> of <?php echo e($total); ?> turned in</span>
          <?php if($avg !== null): ?>
            <span class="badge rounded-pill <?php echo e(\App\Services\InsightService::badgeForPercent((float) $avg)); ?>">Average <?php echo e($post->course->grade((float) $avg)); ?></span>
          <?php endif; ?>
        <?php endif; ?>
        <?php if($post->publish_at && $post->publish_at->isFuture()): ?>
          <span class="badge rounded-pill badge-neutral">Posts <?php echo e($post->publish_at->format('M j, g:i A')); ?></span>
        <?php endif; ?>
        <span class="badge rounded-pill <?php echo e($post->visibility === 'private' ? 'badge-watch' : 'badge-ok'); ?>"><?php echo e($post->visibility === 'private' ? 'Private' : 'Public'); ?></span>
      <?php elseif($post->isGraded() && !$locked): ?>
        <?php if($myPct !== null): ?>
          <span class="badge rounded-pill <?php echo e(\App\Services\InsightService::badgeForPercent($myPct)); ?>">Your score <?php echo e($post->course->grade($myPct)); ?></span>
          <?php if($avg !== null): ?><span class="badge rounded-pill badge-neutral">Class average <?php echo e($post->course->grade((float) $avg)); ?></span><?php endif; ?>
        <?php elseif($mine && $mine->turned_in_at): ?>
          <span class="badge rounded-pill badge-ok">Turned in</span>
        <?php else: ?>
          <span class="badge rounded-pill badge-neutral">Not yet turned in</span>
        <?php endif; ?>
      <?php endif; ?>
      <?php if($post->points !== null): ?>
        <span class="badge rounded-pill badge-neutral"><?php echo e(rtrim(rtrim(number_format($post->points, 2, '.', ''), '0'), '.')); ?> <?php echo e($post->points == 1 ? 'point' : 'points'); ?></span>
      <?php endif; ?>
      <?php if($post->weight !== null): ?>
        <span class="badge rounded-pill badge-neutral">Weight <?php echo e(rtrim(rtrim(number_format($post->weight, 2, '.', ''), '0'), '.')); ?>%</span>
      <?php endif; ?>
      <?php if($post->topic): ?>
        <span class="badge rounded-pill badge-neutral"><?php echo e($post->topic->name); ?></span>
      <?php endif; ?>
    </div>
    <?php if (! ($locked)): ?>
      <?php echo $__env->make('partials.attachments', ['post' => $post], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
  </div>
</div><?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/partials/work-row.blade.php ENDPATH**/ ?>