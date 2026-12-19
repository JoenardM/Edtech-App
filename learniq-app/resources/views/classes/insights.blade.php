@extends('layouts.app')
@section('title', 'AI Insights')
@section('crumb', $course->name)

@section('tabs')
  @include('partials.tabs', ['active' => 'insights'])
@endsection

@section('content')
@php
  $bar = fn ($p) => $p < 60 ? '#8A1D17' : ($p < 75 ? '#B07A12' : '#1E5C40');
  $weak = $stats['topics']->first();
  $flagged = $stats['students']->filter(fn ($r) => in_array($r['status']['key'], ['risk', 'watch']))->sortBy(fn ($r) => $r['avg'] ?? -1)->values()->take(8);
@endphp
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="mb-4">
    <h1 class="fw-bolder fs-4 mb-1">AI Insights</h1>
    <p class="muted mb-0">Class statistics from quizzes, activities, and other graded work. AI suggestions are optional and only appear when you ask for them.</p>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-12 col-md-4">
      <div class="card h-100"><div class="card-body p-4">
        <div class="stat-label">Weakest topic</div>
        <div class="stat-value mt-2">{{ $weak['name'] ?? '–' }}</div>
        <div class="mt-2">
          @if ($weak)<span class="badge rounded-pill {{ \App\Services\InsightService::badgeForPercent((float) $weak['avg']) }}">{{ $weak['avg'] }}% across graded work</span>
          @else<span class="badge rounded-pill badge-neutral">Tag classwork with a topic to see this</span>@endif
        </div>
      </div></div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card h-100"><div class="card-body p-4">
        <div class="stat-label">Students who may need support</div>
        <div class="stat-value mt-2">{{ $stats['support']->count() }} <span class="fs-6 fw-semibold muted">of {{ $stats['total'] }}</span></div>
        <div class="mt-2"><span class="badge rounded-pill badge-risk">Low scores or missing work</span></div>
      </div></div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card h-100"><div class="card-body p-4">
        <div class="stat-label">Turn-in rate</div>
        <div class="stat-value mt-2">{{ $stats['turnInRate'] !== null ? $stats['turnInRate'] . '%' : '–' }}</div>
        <div class="mt-2"><span class="badge rounded-pill badge-neutral">Graded quizzes and assignments</span></div>
      </div></div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-12 col-lg-7 d-flex flex-column gap-4">
      <section class="card" aria-labelledby="topicsTitle">
        <div class="card-body p-4">
          <h2 class="fw-bolder fs-5 mb-1" id="topicsTitle">Topic performance</h2>
          <p class="small muted mb-4">Class average per topic across graded work. Lowest first.</p>
          @forelse ($stats['topics'] as $t)
            <div class="topic-row">
              <div class="d-flex justify-content-between mb-1"><span class="fw-semibold">{{ $t['name'] }}</span><span class="fw-bold">{{ $t['avg'] }}%</span></div>
              <div class="progress" role="progressbar" aria-label="{{ $t['name'] }} average" aria-valuenow="{{ $t['avg'] }}" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar" style="width:{{ $t['avg'] }}%;background:{{ $bar($t['avg']) }}"></div>
              </div>
              <div class="small muted mt-1">{{ $t['detail'] }}</div>
            </div>
          @empty
            <p class="muted mb-0">No topic scores yet. Give classwork a topic and enter scores in Grades.</p>
          @endforelse
        </div>
      </section>

      <section class="card" aria-labelledby="studentsTitle">
        <div class="card-body p-4">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <h2 class="fw-bolder fs-5 mb-0" id="studentsTitle">Students who may need support</h2>
            <span class="badge rounded-pill badge-risk">{{ $stats['support']->count() }}</span>
          </div>
          <p class="small muted mb-4">Based on low scores and missing or late work.</p>
          @forelse ($flagged as $row)
            <div class="student-row">
              <span class="avatar" style="background:{{ $row['user']->avatarColor() }}">{{ mb_substr($row['user']->name, 0, 1) }}</span>
              <div class="flex-grow-1">
                <div class="fw-bold">{{ $row['user']->name }}</div>
                <div class="small muted">
                  {{ collect($row['items'])->map(function ($i) {
                      $t = \Illuminate\Support\Str::limit($i['post']->title, 22);
                      return match (true) {
                          $i['state'] === 'missing' => $t . ': Missing',
                          $i['percent'] !== null => $t . ': ' . round($i['percent']) . '%' . ($i['late'] ? ' (late)' : ''),
                          default => null,
                      };
                  })->filter()->take(-3)->implode(' · ') ?: 'No scores yet' }}
                </div>
              </div>
              <div class="d-flex flex-wrap justify-content-end gap-2">
                @if ($row['missing'] > 0)<span class="badge rounded-pill badge-neutral">{{ $row['missing'] }} missing</span>@endif
                <span class="badge rounded-pill {{ $row['status']['badge'] }}">{{ $row['status']['label'] }}</span>
              </div>
            </div>
          @empty
            <p class="muted mb-0">No one is flagged right now.</p>
          @endforelse
          <a class="feature-link d-inline-block mt-3" href="{{ route('classes.grades', $course) }}">View all in Grades</a>
        </div>
      </section>
    </div>

    <aside class="col-12 col-lg-5" aria-labelledby="suggestTitle">
      <div class="card">
        <div class="card-body p-4 d-flex flex-column gap-3">
          <div>
            <h2 class="fw-bolder fs-5 mb-1" id="suggestTitle">Strategies to try</h2>
            <p class="small muted mb-0">Optional ideas to help students keep up with their topics and coursework.</p>
          </div>
          <div id="aiIntro" class="ai-optin">
            <p class="mb-3">Want ideas on how to help students who are falling behind? Suggestions are built from this class's statistics. It's up to you whether to use them.</p>
            <button type="button" class="btn btn-solid" id="getBtn">Get AI suggestions</button>
            <p class="small muted mt-3 mb-0">Only class statistics are used. Student names are not shared.</p>
          </div>
          <div id="aiLoading" class="d-none d-flex align-items-center gap-3 py-2" role="status">
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            <span class="fw-semibold">Generating ideas…</span>
          </div>
          <div id="aiError" class="d-none ai-error" role="alert">
            Couldn't get suggestions right now.
            <button type="button" class="btn btn-outline-pup btn-plain ms-2" id="retryBtn" style="min-height:36px; padding:4px 14px;">Try again</button>
          </div>
          <div id="aiResults" class="d-none flex-column gap-3" aria-live="polite"></div>
          <div id="aiFooter" class="d-none">
            <p class="small muted">Ideas based on class results. You know your class best.</p>
            <div class="d-flex flex-wrap justify-content-end gap-2">
              <button type="button" class="btn btn-outline-pup btn-plain" id="hideBtn">Hide suggestions</button>
              <button type="button" class="btn btn-solid" id="regenBtn">Regenerate</button>
            </div>
          </div>
        </div>
      </div>
    </aside>
  </div>
</main>
@endsection

@push('scripts')
@include('partials.ai-insights-script')
@endpush
