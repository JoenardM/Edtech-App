@php
  $colors = ['#8B1E2D', '#1F6F6B', '#3B4A9E', '#B07A12'];
  $mine = $isInstructor ? null : $post->submissionFor($user->id);
  $myPct = $mine?->percent($post->points);
  $avg = $post->averagePercent();
  // Scheduled for later: students see the date but can't open the work or turn in until then
  $opensAt = $post->publish_at && $post->publish_at->isFuture() ? $post->publish_at : null;
  $locked = !$isInstructor && $opensAt !== null;
@endphp
<div class="card-body border-top px-4 py-3 d-flex gap-3">
  <span class="avatar" @if($post->isGraded()) style="background:{{ $colors[$post->id % 4] }}" @endif></span>
  <div class="flex-grow-1">
    <div class="d-flex justify-content-between align-items-start gap-2">
    <a class="fw-bold text-decoration-none text-reset" href="{{ route('classes.posts.show', [$post->course_id, $post]) }}">{{ $post->heading() }}</a>
    @if ($isInstructor)
    <a class="small fw-bold text-decoration-none" style="color:var(--pup-maroon)" href="{{ route('classes.posts.show', [$post->course_id, $post]) }}?edit=1">Edit</a>
    @endif
    </div>
    <div class="small text-body-secondary mb-2">
      @if ($post->kind === 'material')
        Posted {{ $post->postedAt()->format('M j, Y') }}
      @else
        {{ $post->due_date ? 'Due ' . $post->due_date->format('M j, Y') : 'No due date' }}
      @endif
    </div>
    @if ($post->body && !$locked)
      <div class="small mb-2">{!! nl2br(e($post->body)) !!}</div>
    @endif
    <div class="d-flex flex-wrap gap-2 mb-2">
      @if ($locked)
        <span class="badge rounded-pill badge-neutral">Available {{ $opensAt->format('M j, Y g:i A') }}</span>
      @endif
      @if ($isInstructor)
        @if ($post->isGraded())
          <span class="badge rounded-pill badge-neutral">{{ $post->turnedInCount() }} of {{ $total }} turned in</span>
          @if ($avg !== null)
            <span class="badge rounded-pill {{ \App\Services\InsightService::badgeForPercent((float) $avg) }}">Average {{ $post->course->grade((float) $avg) }}</span>
          @endif
        @endif
        @if ($post->publish_at && $post->publish_at->isFuture())
          <span class="badge rounded-pill badge-neutral">Posts {{ $post->publish_at->format('M j, g:i A') }}</span>
        @endif
        <span class="badge rounded-pill {{ $post->visibility === 'private' ? 'badge-watch' : 'badge-ok' }}">{{ $post->visibility === 'private' ? 'Private' : 'Public' }}</span>
      @elseif ($post->isGraded() && !$locked)
        @if ($myPct !== null)
          <span class="badge rounded-pill {{ \App\Services\InsightService::badgeForPercent($myPct) }}">Your score {{ $post->course->grade($myPct) }}</span>
          @if ($avg !== null)<span class="badge rounded-pill badge-neutral">Class average {{ $post->course->grade((float) $avg) }}</span>@endif
        @elseif ($mine && $mine->turned_in_at)
          <span class="badge rounded-pill badge-ok">Turned in</span>
        @else
          <span class="badge rounded-pill badge-neutral">Not yet turned in</span>
        @endif
      @endif
      @if ($post->points !== null)
        <span class="badge rounded-pill badge-neutral">{{ rtrim(rtrim(number_format($post->points, 2, '.', ''), '0'), '.') }} {{ $post->points == 1 ? 'point' : 'points' }}</span>
      @endif
      @if ($post->weight !== null)
        <span class="badge rounded-pill badge-neutral">Weight {{ rtrim(rtrim(number_format($post->weight, 2, '.', ''), '0'), '.') }}%</span>
      @endif
      @if ($post->topic)
        <span class="badge rounded-pill badge-neutral">{{ $post->topic->name }}</span>
      @endif
    </div>
    @unless ($locked)
      @include('partials.attachments', ['post' => $post])
    @endunless
  </div>
</div>