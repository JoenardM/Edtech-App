@extends('layouts.app')
@section('title', 'Grades')
@section('crumb', $course->name)

@if (!$isInstructor)
  @section('nav_action')
    <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#joinModal">+ Join class</button>
  @endsection
@endif

@section('tabs')
  @include('partials.tabs', ['active' => 'grades'])
@endsection

@section('content')
@php
  $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, '.', ''), '0'), '.');
  $status = fn ($p) => \App\Services\InsightService::status($p === null ? null : (float) $p);
@endphp
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
@if ($isInstructor)
  @php
    $rows = $stats['students'];
    $posts = $stats['posts'];
    $selected = $rows->first(fn ($r) => $r['status']['key'] === 'risk') ?? $rows->first();
  @endphp
  <div class="row g-4">
    <div class="col-12 col-lg-8">
      <div class="card mb-3">
        <div class="card-body p-3 p-lg-4">
          <form method="POST" action="{{ route('classes.grading.update', $course) }}" class="d-flex flex-wrap align-items-end gap-3">
            @csrf
            <div class="flex-grow-1" style="min-width:240px">
              <label for="gradingSystem" class="fw-bold small mb-1">Grading system</label>
              <select id="gradingSystem" name="grading_system" class="form-select">
                @foreach (\App\Services\GradingSystem::all() as $key => $gs)
                  <option value="{{ $key }}" @selected(\App\Services\GradingSystem::normalize($course->grading_system) === $key)>{{ $gs['label'] }} ({{ $gs['note'] }})</option>
                @endforeach
              </select>
            </div>
            <button type="submit" class="btn btn-primary rounded-pill px-4">Save</button>

            <div class="w-100 d-none" id="customScale">
              <div class="small text-body-secondary mb-2">A score gets the highest grade whose starting percentage it reaches. The lowest grade must start at 0.</div>
              <table class="table table-sm mb-2" style="max-width:420px">
                <thead><tr><th>Grade</th><th>From %</th><th><span class="visually-hidden">Remove</span></th></tr></thead>
                <tbody id="scaleRows">
                  @foreach (old('custom_grades', $course->custom_grades ?: \App\Services\GradingSystem::CUSTOM_DEFAULT) as $i => $row)
                    <tr>
                      <td><input class="form-control form-control-sm" name="custom_grades[{{ $i }}][label]" value="{{ $row['label'] ?? '' }}" maxlength="10" required aria-label="Grade"></td>
                      <td><input class="form-control form-control-sm" type="number" name="custom_grades[{{ $i }}][min]" value="{{ $row['min'] ?? '' }}" min="0" max="100" step="any" required aria-label="From percent"></td>
                      <td><button type="button" class="btn btn-sm btn-link text-danger" data-remove aria-label="Remove row">&#10005;</button></td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
              <button type="button" class="btn btn-outline-pup btn-sm rounded-pill px-3" id="scaleAdd">+ Add grade</button>
            </div>
            @if ($errors->any())<div class="w-100 small fw-semibold" style="color:#8A1D17" role="alert">{{ $errors->first() }}</div>@endif
          </form>
          <script>
            (function () {
              var select = document.getElementById('gradingSystem'), box = document.getElementById('customScale');
              var rows = document.getElementById('scaleRows'), next = 100;
              function toggle() {
                var on = select.value === 'custom';
                box.classList.toggle('d-none', !on);
                // Hidden fields are disabled so they never block saving another system
                box.querySelectorAll('input').forEach(function (i) { i.disabled = !on; });
              }
              select.addEventListener('change', toggle);
              rows.addEventListener('click', function (e) {
                if (e.target.closest('[data-remove]') && rows.children.length > 2) e.target.closest('tr').remove();
              });
              document.getElementById('scaleAdd').addEventListener('click', function () {
                if (rows.children.length >= 20) return;
                var tr = rows.lastElementChild.cloneNode(true), n = next++;
                tr.querySelectorAll('input').forEach(function (i) { i.value = ''; i.name = i.name.replace(/\[\d+\]/, '[' + n + ']'); });
                rows.appendChild(tr);
              });
              toggle();
            })();
          </script>
          <div class="small text-body-secondary mt-2">
            Scores are still entered in points; grades and averages are shown in this system.
            {{ $stats['weighted'] ? 'Averages are weighted by each item’s weight.' : 'No weights set, so averages are the regular average (sum of grades ÷ number of grades). Add a weight when you create or edit classwork to use a weighted average.' }}
          </div>
        </div>
      </div>
      <div class="card overflow-hidden">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th scope="col">Student</th>
                @foreach ($posts as $post)
                  <th scope="col" title="{{ $post->heading() }}">{{ \Illuminate\Support\Str::limit($post->title, 16) }}
                    <div class="small fw-normal text-body-secondary">{{ $post->points ? '/ ' . $fmt($post->points) : 'no points' }}@if ($post->weight !== null) · {{ $fmt($post->weight) }}%@endif</div></th>
                @endforeach
                <th scope="col">Average</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($rows as $row)
                <tr class="student-select" style="cursor:pointer"
                    data-name="{{ $row['user']->name }}" data-note="{{ $row['suggestion'] }}"
                    data-status="{{ $row['status']['label'] }}" data-avg="{{ $course->grade($row['avg']) }}">
                  <th scope="row" class="fw-semibold">{{ $row['user']->name }}</th>
                  @foreach ($posts as $post)
                    @php $sub = $post->submissionFor($row['user']->id); $pct = $sub?->percent($post->points); @endphp
                    <td>
                      <input type="number" min="0" step="any" @if($post->points) max="{{ $post->points }}" @endif
                             class="form-control form-control-sm score-input" style="width:84px"
                             value="{{ $sub && $sub->score !== null ? $fmt($sub->score) : '' }}"
                             data-post="{{ $post->id }}" data-user="{{ $row['user']->id }}"
                             aria-label="Score for {{ $row['user']->name }} on {{ $post->title }}">
                      @if ($pct !== null)<div class="small text-body-secondary">{{ $course->grade($pct) }}</div>@endif
                    </td>
                  @endforeach
                  <td class="fw-bolder">{{ $course->grade($row['avg']) }}</td>
                  <td><span class="badge rounded-pill {{ $row['status']['badge'] }}">{{ $row['status']['label'] }}</span></td>
                </tr>
              @empty
                <tr><td colspan="{{ $posts->count() + 3 }}" class="text-body-secondary px-4 py-4">No students have joined yet. Share the class code <strong>{{ $course->code }}</strong>.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      @if ($posts->isEmpty())
        <p class="small text-body-secondary mt-3 mb-0">No graded work yet. Create a quiz or assignment under Classwork, then enter scores here.</p>
      @else
        <p class="small text-body-secondary mt-3 mb-0">Type a score (in points) and press Tab or Enter to save it.</p>
      @endif
    </div>
    <aside class="col-12 col-lg-4">
      <div class="card">
        <div class="card-body p-4">
          <div class="small text-body-secondary">Selected student</div>
          <div class="fw-bolder fs-4 mt-1 mb-3" id="selName">{{ $selected['user']->name ?? '–' }}</div>
          <div class="ai-box"><strong>Suggestion:</strong> <span id="selNote">{{ $selected['suggestion'] ?? 'No students yet.' }}</span></div>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <a class="btn btn-outline-pup rounded-pill px-4" href="{{ route('classes.insights', $course) }}">View AI Insights</a>
          </div>
        </div>
      </div>
    </aside>
  </div>
@else
  <div class="row g-4">
    <div class="col-12 col-lg-8">
      <div class="card overflow-hidden">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr><th scope="col">Quiz</th><th scope="col">Your score</th><th scope="col">Class average</th><th scope="col">Status</th></tr>
            </thead>
            <tbody>
              @forelse ($mine['rows'] as $r)
                @php $st = $status($r['percent']); @endphp
                <tr>
                  <th scope="row" class="fw-semibold">{{ $r['post']->heading() }}@if ($r['post']->weight !== null)<div class="small fw-normal text-body-secondary">Weight {{ $fmt($r['post']->weight) }}%</div>@endif</th>
                  @if ($r['percent'] !== null)
                    <td class="fw-bolder">{{ $course->grade($r['percent']) }}</td>
                    <td>{{ $course->grade($r['classAvg'] !== null ? (float) $r['classAvg'] : null) }}</td>
                    <td><span class="badge rounded-pill {{ $st['badge'] }}">{{ $st['label'] }}</span></td>
                  @else
                    <td class="text-body-secondary">{{ $r['complete'] ? 'Turned in' : 'Not taken yet' }}</td>
                    <td class="text-body-secondary">–</td>
                    <td><span class="badge rounded-pill badge-neutral">{{ $r['complete'] ? 'Waiting for score' : ($r['post']->due_date ? 'Due ' . $r['post']->due_date->format('M j') : 'Not yet') }}</span></td>
                  @endif
                </tr>
              @empty
                <tr><td colspan="4" class="text-body-secondary px-4 py-4">No graded work has been posted yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <aside class="col-12 col-lg-4">
      <div class="card">
        <div class="card-body p-4">
          <div class="small text-body-secondary">Your average</div>
          <div class="fw-bolder fs-4 mt-1">{{ $course->grade($mine['avg'] !== null ? (float) $mine['avg'] : null) }}</div>
          <div class="small text-body-secondary mb-3">{{ $course->gradingLabel() }} · {{ $mine['weighted'] ? 'weighted average' : 'regular average' }}</div>
          @if ($tip)
            <div class="ai-box"><strong>Study tip:</strong> {{ $tip['why'] }} {{ $tip['tips'][0] ?? '' }}</div>
          @endif
          <div class="d-flex flex-wrap gap-2 mt-3">
            <a class="btn btn-outline-pup rounded-pill px-4" href="{{ route('classes.studytips', $course) }}">More study tips</a>
          </div>
        </div>
      </div>
    </aside>
  </div>
  @include('partials.join-modal')
@endif
</main>
@endsection

@if ($isInstructor)
@push('scripts')
<script>
  (function () {
    document.querySelectorAll('tr.student-select').forEach(function (tr) {
      tr.addEventListener('click', function () {
        document.getElementById('selName').textContent = tr.dataset.name;
        document.getElementById('selNote').textContent = tr.dataset.note;
      });
    });
    document.querySelectorAll('.score-input').forEach(function (inp) {
      inp.dataset.orig = inp.value;
      inp.addEventListener('change', function () {
        var fd = new FormData();
        fd.append('user_id', inp.dataset.user);
        fd.append('score', inp.value);
        inp.disabled = true;
        fetch("{{ url('/classes/' . $course->id . '/posts') }}/" + inp.dataset.post + "/scores", {
          method: 'POST', body: fd, credentials: 'same-origin',
          headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        }).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
          .then(function (res) {
            if (res.ok) { window.location.reload(); return; }
            inp.disabled = false; inp.value = inp.dataset.orig;
            var e = res.data.errors; alert(e ? e[Object.keys(e)[0]][0] : 'Couldn’t save that score.');
          })
          .catch(function () { inp.disabled = false; inp.value = inp.dataset.orig; alert('Network error.'); });
      });
    });
  })();
</script>
@endpush
@endif
