@extends('layouts.app')
@section('title', $post->title)
@section('crumb', $course->name)

@push('styles')
<style>
  /* Same look as the Classwork filter menu */
  #postMenu { border-radius: 16px; padding: 6px; min-width: 150px; margin-top: 6px; }
  #postMenu .dropdown-item { border-radius: 10px; padding: 7px 12px; font-weight: 500; font-size: .9rem; }
  #postMenu .dropdown-item:hover,
  #postMenu .dropdown-item:focus { background: #F7F3F1; }
  #postMenu .dropdown-item:active { background: var(--pup-maroon, #8B1E2D); color: #fff; font-weight: 600; }
  #postMenu .dropdown-item.item-delete { color: #8A1D17; }
  #postMenu .dropdown-item.item-delete:hover,
  #postMenu .dropdown-item.item-delete:focus { background: #FBE3E1; color: #8A1D17; }
  #postMenu .dropdown-item.item-delete:active { background: #8A1D17; color: #fff; }

  /* Delete confirmation: same card look as the other pop-ups */
  #deleteModal .modal-content { background: #fff; border: 0; border-radius: 28px; padding: 32px 32px 28px; box-shadow: 0 10px 40px rgba(0,0,0,.18); }
  #deleteModal h2 { font-size: 1.5rem; font-weight: 800; letter-spacing: -0.01em; margin: 0 0 8px; }
  #deleteModal .lead-text { color: #6B6566; font-size: .95rem; margin-bottom: 24px; }
  #deleteModal .btn { border-radius: 8px; font-weight: 700; padding: 10px 24px; }
  #deleteModal #confirmDeleteBtn { background: #8A1D17; border-color: #8A1D17; color: #fff; box-shadow: 0 2px 6px rgba(138, 29, 23, .35); }
  #deleteModal #confirmDeleteBtn:hover:not(:disabled) { background: #6E1712; border-color: #6E1712; }
  #deleteModal #confirmDeleteBtn:disabled { opacity: .5; cursor: not-allowed; box-shadow: none; }
  #deleteModal .delete-err { background: #FBE3E1; color: #8A1D17; border-radius: 14px; padding: 10px 14px; font-weight: 600; font-size: .9rem; margin-bottom: 16px; }
  @media (max-width: 480px) { #deleteModal .modal-content { padding: 28px 20px 22px; border-radius: 22px; } }
</style>
@endpush

@section('tabs')
  @include('partials.tabs', ['active' => 'classwork'])
@endsection

@section('content')
@php
  $mine = $isInstructor ? null : $post->submissionFor($user->id);
  $myPct = $mine?->percent($post->points);
  $hasQuiz = $post->kind === 'quiz' && $post->questions->isNotEmpty();
  $taken = $mine && $mine->turned_in_at;
  $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
  $avg = $post->averagePercent();
  $opensAt = $post->publish_at && $post->publish_at->isFuture() ? $post->publish_at : null;
  $locked = !$isInstructor && $opensAt !== null;
  $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
@endphp
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="row g-4 justify-content-center">
    <div class="col-12 col-lg-8">
      <a class="small fw-bold text-decoration-none d-inline-block mb-3" style="color:var(--pup-maroon)" href="{{ route('classes.classwork', $course) }}">&larr; Back to Classwork</a>
      <div class="card"><div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start gap-3">
          <div>
            <div class="small text-body-secondary mb-1">{{ \Illuminate\Support\Str::headline($post->kind) }}</div>
            <h1 class="fw-bolder fs-3 mb-1">{{ $post->title }}</h1>
            <div class="small text-body-secondary">
              {{ $course->instructor->name }} · Posted {{ $post->postedAt()->format('M j, Y') }}
              @if ($post->points !== null) · {{ $fmt($post->points) }} {{ $post->points == 1 ? 'point' : 'points' }} @endif
              @if ($post->weight !== null) · Weight {{ $fmt($post->weight) }}% @endif
            </div>
          </div>
          @if ($isInstructor)
            <div class="dropdown">
              <button class="btn btn-outline-pup rounded-pill px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More actions">&#8942;</button>
              <ul id="postMenu" class="dropdown-menu dropdown-menu-end border-0 shadow">
                <li><button type="button" class="dropdown-item" id="editBtn">Edit</button></li>
                <li><button type="button" class="dropdown-item item-delete" id="deleteBtn">Delete</button></li>
              </ul>
            </div>
          @endif
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3">
          @if ($post->due_date)<span class="badge rounded-pill badge-watch">Due {{ $post->due_date->format('M j, Y') }}</span>@endif
          @if ($post->topic)<span class="badge rounded-pill badge-neutral">{{ $post->topic->name }}</span>@endif
          @if ($locked)<span class="badge rounded-pill badge-neutral">Available {{ $opensAt->format('M j, Y g:i A') }}</span>@endif
          @if ($isInstructor)
            @if ($post->publish_at && $post->publish_at->isFuture())
              <span class="badge rounded-pill badge-neutral">Posts {{ $post->publish_at->format('M j, g:i A') }}</span>
            @endif
            <span class="badge rounded-pill {{ $post->visibility === 'private' ? 'badge-watch' : 'badge-ok' }}">{{ $post->visibility === 'private' ? 'Private' : 'Public' }}</span>
          @endif
        </div>

        <hr>
        @if ($locked)
          <p class="text-body-secondary mb-0">This will be available on {{ $opensAt->format('M j, Y') }} at {{ $opensAt->format('g:i A') }}. The instructions and attachments will appear then.</p>
        @else
          @if ($post->body)<div class="mb-3">{!! nl2br(e($post->body)) !!}</div>@endif
          @include('partials.attachments', ['post' => $post])
          @if (!empty($post->rubric_json))
            <h2 class="fs-5 fw-bolder mt-4 mb-2">Grading rubric</h2>
            <div class="table-responsive">
              <table class="table table-sm align-top">
                <thead><tr><th>Criterion</th><th class="text-end">Points</th></tr></thead>
                <tbody>
                  @foreach ($post->rubric_json as $row)
                    <tr>
                      <td><div class="fw-bold">{{ $row['criterion'] }}</div><div class="small text-body-secondary">{{ $row['description'] }}</div></td>
                      <td class="text-end">{{ $fmt($row['points']) }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
          @if (!$post->body && $post->attachments->isEmpty() && !$hasQuiz && empty($post->rubric_json))
            <p class="text-body-secondary mb-0">No instructions were added.</p>
          @endif

          @if ($hasQuiz)
            @php $given = $mine?->answers ?? []; @endphp
            <hr>
            @if ($isInstructor)
              <h2 class="fs-5 fw-bolder mb-1">Questions ({{ $post->questions->count() }})</h2>
              <p class="small text-body-secondary mb-3">Students answer these on this page and the quiz is scored automatically. Only you can see the correct answers.</p>
              @foreach ($post->questions as $i => $q)
                <div class="mb-4">
                  <div class="fw-bold mb-2">{{ $i + 1 }}. {{ $q->question }}</div>
                  @if ($q->type === 'mc')
                    @foreach ($q->options as $oi => $opt)
                      <div class="small ms-3 mb-1 {{ $oi === (int) $q->answer ? 'fw-bold' : '' }}" @if ($oi === (int) $q->answer) style="color:#1B6B3A" @endif>
                        {{ $letters[$oi] ?? '' }}. {{ $opt }} @if ($oi === (int) $q->answer)&#10003; <span class="visually-hidden">(correct)</span>@endif
                      </div>
                    @endforeach
                  @elseif ($q->type === 'tf')
                    <div class="small ms-3" style="color:#1B6B3A"><b>Answer:</b> {{ $q->answer ? 'True' : 'False' }}</div>
                  @else
                    <div class="small ms-3" style="color:#1B6B3A"><b>Accepted:</b> {{ implode(' / ', (array) $q->answer) }}</div>
                  @endif
                </div>
              @endforeach
            @elseif (!$taken)
              <h2 class="fs-5 fw-bolder mb-1">Quiz</h2>
              <p class="small text-body-secondary mb-3">{{ $post->questions->count() }} {{ $post->questions->count() === 1 ? 'question' : 'questions' }}. You can only submit once, so check your answers first.</p>
              <form method="post" action="{{ route('classes.posts.quiz.submit', [$post->course_id, $post]) }}"
                    onsubmit="return confirm('Submit your answers? You will not be able to change them afterwards.');">
                @csrf
                @foreach ($post->questions as $i => $q)
                  <fieldset class="mb-4">
                    <legend class="fw-bold fs-6 mb-2">{{ $i + 1 }}. {{ $q->question }}</legend>
                    @if ($q->type === 'mc')
                      @foreach ($q->options as $oi => $opt)
                        <div class="form-check mb-1">
                          <input class="form-check-input" type="radio" name="a[{{ $q->id }}]" id="q{{ $q->id }}-{{ $oi }}" value="{{ $oi }}" required>
                          <label class="form-check-label" for="q{{ $q->id }}-{{ $oi }}">{{ $letters[$oi] ?? '' }}. {{ $opt }}</label>
                        </div>
                      @endforeach
                    @elseif ($q->type === 'tf')
                      @foreach (['true' => 'True', 'false' => 'False'] as $val => $lab)
                        <div class="form-check mb-1">
                          <input class="form-check-input" type="radio" name="a[{{ $q->id }}]" id="q{{ $q->id }}-{{ $val }}" value="{{ $val }}" required>
                          <label class="form-check-label" for="q{{ $q->id }}-{{ $val }}">{{ $lab }}</label>
                        </div>
                      @endforeach
                    @else
                      <input type="text" class="form-control" name="a[{{ $q->id }}]" maxlength="300" autocomplete="off" placeholder="Your answer" required aria-label="Answer to question {{ $i + 1 }}">
                    @endif
                  </fieldset>
                @endforeach
                <button class="btn btn-primary rounded-pill px-4" type="submit">Submit quiz</button>
              </form>
            @else
              <h2 class="fs-5 fw-bolder mb-3">Your answers</h2>
              @foreach ($post->questions as $i => $q)
                @php
                  $g = $given[$q->id] ?? null;
                  $ok = \App\Services\QuizSupport::isCorrect($q, $g);
                  $show = fn ($v) => $v === null || $v === '' ? 'No answer'
                    : ($q->type === 'mc' ? (($letters[(int) $v] ?? '') . '. ' . ($q->options[(int) $v] ?? ''))
                    : ($q->type === 'tf' ? ($v === 'true' ? 'True' : 'False') : $v));
                  $right = $q->type === 'mc' ? (($letters[(int) $q->answer] ?? '') . '. ' . ($q->options[(int) $q->answer] ?? ''))
                    : ($q->type === 'tf' ? ($q->answer ? 'True' : 'False') : implode(' / ', (array) $q->answer));
                @endphp
                <div class="mb-3">
                  <div class="fw-bold mb-1">{{ $i + 1 }}. {{ $q->question }}</div>
                  <div class="small ms-3">
                    <span class="badge rounded-pill {{ $ok ? 'badge-ok' : 'badge-watch' }}">{{ $ok ? 'Correct' : 'Incorrect' }}</span>
                    Your answer: {{ $show($g) }}
                  </div>
                  @unless ($ok)<div class="small ms-3 text-body-secondary">Correct answer: {{ $right }}</div>@endunless
                </div>
              @endforeach
            @endif
          @endif
        @endif
      </div></div>
    </div>

    <aside class="col-12 col-lg-4">
      <div class="card"><div class="card-body p-4">
        @if ($isInstructor)
          @if ($post->isGraded())
            <div class="small text-body-secondary">Turned in</div>
            <div class="fw-bolder fs-3">{{ $post->turnedInCount() }} <span class="fs-6 fw-semibold text-body-secondary">of {{ $total }}</span></div>
            @if ($avg !== null)<span class="badge rounded-pill {{ \App\Services\InsightService::badgeForPercent((float) $avg) }} mt-2">Average {{ $course->grade((float) $avg) }}</span>@endif
            <div class="d-flex flex-wrap gap-2 mt-3">
              <a class="btn btn-primary rounded-pill px-4" href="{{ route('classes.posts.submissions', [$course, $post]) }}">View student work</a>
              <a class="btn btn-outline-pup rounded-pill px-4" href="{{ route('classes.grades', $course) }}">Open Grades</a>
            </div>
          @else
            <div class="text-body-secondary">Materials aren't graded.</div>
          @endif
        @elseif ($post->isGraded())
          <div class="small text-body-secondary">Your work</div>
          @if ($myPct !== null)
            <div class="fw-bolder fs-3">{{ $course->grade($myPct) }}</div>
            @if ($avg !== null)<span class="badge rounded-pill badge-neutral">Class average {{ $course->grade((float) $avg) }}</span>@endif
          @elseif ($mine && $mine->turned_in_at)
            <span class="badge rounded-pill badge-ok mt-1">Turned in</span>
          @else
            <span class="badge rounded-pill badge-neutral mt-1">Not yet turned in</span>
          @endif

          @if ($locked)
            <div class="small text-body-secondary mt-3">Opens {{ $opensAt->format('M j, Y') }} at {{ $opensAt->format('g:i A') }}. You can upload or turn in your work once it's available.</div>
          @elseif ($hasQuiz && !$taken)
            <div class="small text-body-secondary mt-3">Answer the questions on this page, then press <b>Submit quiz</b>. It is scored automatically.</div>
          @elseif ($post->kind !== 'material' && !($mine && $mine->turned_in_at))
            <form method="post" action="{{ route('classes.posts.turnin', [$post->course_id, $post]) }}"
                  enctype="multipart/form-data" class="mt-3 d-flex flex-column gap-3">
              @csrf
              @error('submission')<div class="ai-error small" role="alert">{{ $message }}</div>@enderror
              <div>
                <label for="file" class="form-label fw-semibold small">Attach a file (max 10 MB)</label>
                <input id="file" type="file" name="file" class="form-control @error('file') is-invalid @enderror">
                @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if ($mine && $mine->file_path)<div class="small text-body-secondary mt-1">Current file: {{ $mine->file_name }}. Leave empty to keep it.</div>@endif
              </div>
              <div>
                <label for="link" class="form-label fw-semibold small">Or paste a link</label>
                <input id="link" type="url" name="link" class="form-control @error('link') is-invalid @enderror" value="{{ old('link', $mine?->link) }}" placeholder="https://">
                @error('link')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <button class="btn btn-primary rounded-pill px-4" type="submit">Turn in</button>
            </form>
          @endif

          @if ($mine && $mine->turned_in_at)
            <hr>
            <div class="small text-body-secondary mb-2">Turned in {{ $mine->turned_in_at->format('M j, Y g:i A') }}</div>
            @if ($mine->file_path)
              <div class="small mb-1"><a class="fw-bold" href="{{ route('submissions.download', $mine) }}">{{ $mine->file_name }}</a></div>
            @endif
            @if ($mine->link)
              <div class="small mb-1"><a href="{{ $mine->link }}" target="_blank" rel="noopener noreferrer">{{ $mine->link }}</a></div>
            @endif
            @if ($mine->score === null)
              <form method="post" action="{{ route('classes.posts.unsubmit', [$post->course_id, $post]) }}" class="mt-3"
                    onsubmit="return confirm('Unsubmit this work? You can edit it and turn it in again.');">
                @csrf
                <button class="btn btn-outline-pup rounded-pill px-4" type="submit">Unsubmit</button>
              </form>
            @elseif (!$hasQuiz)
              <div class="small text-body-secondary mt-2">This has been graded, so it can't be unsubmitted.</div>
            @endif
          @endif
        @else
          <div class="text-body-secondary">Nothing to turn in for this material.</div>
        @endif
      </div></div>
    </aside>
  </div>
</main>

@if ($isInstructor)
<div class="modal fade" id="workModal" tabindex="-1" aria-label="Edit classwork" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 720px;">
    <div class="modal-content bg-transparent border-0 shadow-none">
      <iframe id="workFrame" title="Edit classwork" class="w-100 border-0" style="height: 700px; background: transparent;" allowtransparency="true"></iframe>
    </div>
  </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
    <div class="modal-content">
      <h2 id="deleteTitle">Delete this classwork?</h2>
      <p class="lead-text">&ldquo;{{ $post->title }}&rdquo; will be removed from the class, and any scores entered for it will be deleted too. This can&rsquo;t be undone.</p>
      <div class="delete-err d-none" id="deleteErr" role="alert">Couldn&rsquo;t delete this classwork. Please try again.</div>
      <div class="d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-outline-pup" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn" id="confirmDeleteBtn">Delete</button>
      </div>
    </div>
  </div>
</div>
@endif
@endsection

@if ($isInstructor)
@push('scripts')
<script>
  (function () {
    var workModal = document.getElementById('workModal');
    initDialog({ modal: 'workModal', frame: 'workFrame', prefix: 'work',
                 src: "{{ route('classes.work.edit.dialog', [$course, $post]) }}" });

    document.getElementById('editBtn').addEventListener('click', function () {
      bootstrap.Modal.getOrCreateInstance(workModal).show();
    });
    // Linked from the Classwork list with ?edit=1
    if (location.search.indexOf('edit=1') !== -1) bootstrap.Modal.getOrCreateInstance(workModal).show();

    // Delete: confirm in a pop-up instead of the browser's confirm box
    var deleteModal = document.getElementById('deleteModal');
    var confirmBtn = document.getElementById('confirmDeleteBtn');
    var deleteErr = document.getElementById('deleteErr');
    document.getElementById('deleteBtn').addEventListener('click', function () {
      deleteErr.classList.add('d-none');
      confirmBtn.disabled = false;
      bootstrap.Modal.getOrCreateInstance(deleteModal).show();
    });
    confirmBtn.addEventListener('click', function () {
      confirmBtn.disabled = true;
      fetch("{{ route('classes.posts.destroy', [$course, $post]) }}", {
        method: 'DELETE', credentials: 'same-origin',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
      }).then(function (r) { if (!r.ok) throw new Error('failed'); return r.json(); })
        .then(function (d) { window.location.href = d.url; })
        .catch(function () { confirmBtn.disabled = false; deleteErr.classList.remove('d-none'); });
    });
  })();
</script>
@endpush
@endif

@if (!$isInstructor && $post->publish_at && $post->publish_at->isFuture())
@push('scripts')
<script>
  // Reload once the work becomes available so the turn-in form appears
  setTimeout(function () { location.reload(); }, {{ (int) min(max(now()->diffInMilliseconds($post->publish_at, false), 1000), 2000000000) }});
</script>
@endpush
@endif