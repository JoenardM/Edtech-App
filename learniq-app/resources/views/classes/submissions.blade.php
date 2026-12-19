@extends('layouts.app')
@section('title', 'Student work')
@section('crumb', $course->name)

@section('tabs')
  @include('partials.tabs', ['active' => 'classwork'])
@endsection

@section('content')
@php
  $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
  $labels = ['turned_in' => 'Turned in', 'late' => 'Late', 'graded' => 'Graded', 'missing' => 'Missing', 'assigned' => 'Assigned'];
  $badges = ['turned_in' => 'badge-ok', 'late' => 'badge-watch', 'graded' => 'badge-ok', 'missing' => 'badge-risk', 'assigned' => 'badge-neutral'];
  $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
  $sel = $selected;
  $selSub = $sel['sub'] ?? null;
  $quizQs = $post->kind === 'quiz' ? $post->questions()->get() : collect();
@endphp
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="row g-4 justify-content-center">
    <div class="col-12 col-xl-10">
      <a class="small fw-bold text-decoration-none d-inline-block mb-3" style="color:var(--pup-maroon)" href="{{ route('classes.posts.show', [$course, $post]) }}">&larr; Back to {{ $post->title }}</a>
      <h1 class="fw-bolder fs-3 mb-1">{{ $post->heading() }}</h1>
      <div class="small text-body-secondary mb-4">
        {{ $counts['turned_in'] }} turned in · {{ $counts['assigned'] }} assigned · {{ $counts['missing'] }} missing
        @if ($post->points !== null) · {{ $fmt($post->points) }} points @endif
      </div>

      <div class="row g-4">
        <div class="col-12 col-lg-4">
          <div class="card"><div class="list-group list-group-flush rounded-4">
            @forelse ($rows as $r)
              <a href="{{ route('classes.posts.submissions', [$course, $post, 'student' => $r['user']->id]) }}"
                 class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-2 {{ $sel && $sel['user']->id === $r['user']->id ? 'active-row' : '' }}"
                 @if ($sel && $sel['user']->id === $r['user']->id) style="background:#F9EEEF" aria-current="true" @endif>
                <span class="fw-semibold text-truncate">{{ $r['user']->name }}</span>
                <span class="badge rounded-pill {{ $badges[$r['state']] }}">{{ $labels[$r['state']] }}</span>
              </a>
            @empty
              <div class="list-group-item text-body-secondary">No students have joined this class yet.</div>
            @endforelse
          </div></div>
        </div>

        <div class="col-12 col-lg-8">
          <div class="card"><div class="card-body p-4">
            @if (!$sel)
              <p class="text-body-secondary mb-0">Select a student to see their work.</p>
            @else
              <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                <div>
                  <h2 class="fs-5 fw-bolder mb-1">{{ $sel['user']->name }}</h2>
                  <div class="small text-body-secondary">
                    @if ($selSub && $selSub->turned_in_at) Turned in {{ $selSub->turned_in_at->format('M j, Y g:i A') }} @else Not turned in @endif
                  </div>
                </div>
                <span class="badge rounded-pill {{ $badges[$sel['state']] }}">{{ $labels[$sel['state']] }}</span>
              </div>
              <hr>

              @if ($selSub && $selSub->file_path)
                <div class="mb-2"><span class="small text-body-secondary d-block">File</span>
                  <a class="fw-bold" href="{{ route('submissions.download', $selSub) }}">{{ $selSub->file_name }}</a></div>
              @endif
              @if ($selSub && $selSub->link)
                <div class="mb-2"><span class="small text-body-secondary d-block">Link</span>
                  <a href="{{ $selSub->link }}" target="_blank" rel="noopener noreferrer">{{ $selSub->link }}</a></div>
              @endif

              @if ($quizQs->isNotEmpty() && $selSub && $selSub->turned_in_at)
                @php $given = $selSub->answers ?? []; @endphp
                <h3 class="fs-6 fw-bolder mb-3">Quiz answers</h3>
                @foreach ($quizQs as $i => $q)
                  @php
                    $g = $given[$q->id] ?? null;
                    $ok = \App\Services\QuizSupport::isCorrect($q, $g);
                    $shown = $g === null || $g === '' ? 'No answer'
                      : ($q->type === 'mc' ? (($letters[(int) $g] ?? '') . '. ' . ($q->options[(int) $g] ?? ''))
                      : ($q->type === 'tf' ? ($g === 'true' ? 'True' : 'False') : $g));
                    $right = $q->type === 'mc' ? (($letters[(int) $q->answer] ?? '') . '. ' . ($q->options[(int) $q->answer] ?? ''))
                      : ($q->type === 'tf' ? ($q->answer ? 'True' : 'False') : implode(' / ', (array) $q->answer));
                  @endphp
                  <div class="mb-3">
                    <div class="fw-bold mb-1">{{ $i + 1 }}. {{ $q->question }}</div>
                    <div class="small ms-3"><span class="badge rounded-pill {{ $ok ? 'badge-ok' : 'badge-watch' }}">{{ $ok ? 'Correct' : 'Incorrect' }}</span> Answer: {{ $shown }}</div>
                    @unless ($ok)<div class="small ms-3 text-body-secondary">Correct answer: {{ $right }}</div>@endunless
                  </div>
                @endforeach
                <hr>
              @elseif (!$selSub || !$selSub->turned_in_at)
                <p class="text-body-secondary">Nothing turned in yet.</p>
              @endif

              <form id="scoreForm" class="d-flex align-items-end gap-2 flex-wrap" data-user="{{ $sel['user']->id }}">
                <div>
                  <label for="score" class="form-label fw-semibold small mb-1">Score @if ($post->points !== null)(out of {{ $fmt($post->points) }})@endif</label>
                  <input id="score" type="number" min="0" step="any" class="form-control" style="width:140px"
                         value="{{ $selSub && $selSub->score !== null ? $fmt($selSub->score) : '' }}">
                </div>
                <button class="btn btn-primary rounded-pill px-4" type="submit" id="saveScore">Save score</button>
                <span class="small" id="scoreMsg" role="status"></span>
              </form>
              @if ($quizQs->isNotEmpty())
                <div class="small text-body-secondary mt-2">Quizzes are scored automatically. You can still change the score here.</div>
              @endif
            @endif
          </div></div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script>
  (function () {
    var form = document.getElementById('scoreForm');
    if (!form) return;
    var msg = document.getElementById('scoreMsg'), btn = document.getElementById('saveScore');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var v = document.getElementById('score').value;
      btn.disabled = true; msg.textContent = ''; msg.style.color = '';
      fetch("{{ route('classes.posts.score', [$course, $post]) }}", {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ user_id: Number(form.dataset.user), score: v === '' ? null : Number(v) })
      }).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }, function () { return { ok: r.ok, d: {} }; }); })
        .then(function (res) {
          if (res.ok) { msg.style.color = '#1B6B3A'; msg.textContent = 'Saved.'; setTimeout(function () { location.reload(); }, 600); return; }
          var e = res.d.errors; msg.style.color = '#8A1D17';
          msg.textContent = e ? e[Object.keys(e)[0]][0] : "Couldn't save the score.";
        })
        .catch(function () { msg.style.color = '#8A1D17'; msg.textContent = "Couldn't save the score."; })
        .then(function () { btn.disabled = false; });
    });
  })();
</script>
@endpush
