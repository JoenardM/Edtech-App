@extends('layouts.app')
@section('title', 'Study tips')
@section('crumb', $course->name)

@section('nav_action')
  <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#joinModal">+ Join class</button>
@endsection

@section('tabs')
  @include('partials.tabs', ['active' => 'studytips'])
@endsection

@section('content')
@php
  $bar = fn ($p) => $p < 60 ? '#8A1D17' : ($p < 75 ? '#B07A12' : '#1E5C40');
  $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, '.', ''), '0'), '.');
  $recent = $mine['rows']->filter(fn ($r) => $r['percent'] !== null)->take(-5);
@endphp
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="mb-4">
    <h1 class="fw-bolder fs-4 mb-1">Study tips</h1>
    <p class="muted mb-0">Your results from quizzes and other work. Study tips are optional and only appear when you ask for them.</p>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-12 col-md-4">
      <div class="card h-100"><div class="card-body p-4">
        <div class="stat-label">Your average</div>
        <div class="stat-value mt-2">{{ $mine['avg'] !== null ? $mine['avg'] . '%' : '–' }}</div>
        <div class="mt-2"><span class="badge rounded-pill {{ $mine['status']['badge'] }}">{{ $mine['status']['label'] }}</span></div>
      </div></div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card h-100"><div class="card-body p-4">
        <div class="stat-label">Lowest topic</div>
        <div class="stat-value mt-2">{{ $mine['lowest']['name'] ?? '–' }}</div>
        <div class="mt-2">
          @if ($mine['lowest'])
            <span class="badge rounded-pill {{ \App\Services\InsightService::badgeForPercent((float) $mine['lowest']['mine']) }}">Your score {{ $mine['lowest']['mine'] }}%</span>
            <span class="badge rounded-pill badge-neutral">Class {{ $mine['lowest']['class'] }}%</span>
          @else
            <span class="badge rounded-pill badge-neutral">No topic scores yet</span>
          @endif
        </div>
      </div></div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card h-100"><div class="card-body p-4">
        <div class="stat-label">Coming up</div>
        <div class="stat-value mt-2 fs-4">{{ $mine['next'] ? $mine['next']->heading() : 'Nothing due' }}</div>
        <div class="mt-2">@if ($mine['next'])<span class="badge rounded-pill badge-neutral">Due {{ $mine['next']->due_date->format('M j, Y') }}</span>@endif</div>
      </div></div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-12 col-lg-7 d-flex flex-column gap-4">
      <section class="card" aria-labelledby="topicsTitle">
        <div class="card-body p-4">
          <h2 class="fw-bolder fs-5 mb-1" id="topicsTitle">Your topics</h2>
          <p class="small muted mb-4">Your score compared with the class average. Lowest first.</p>
          @forelse ($mine['topics'] as $t)
            <div class="topic-row">
              <div class="d-flex justify-content-between mb-1"><span class="fw-semibold">{{ $t['name'] }}</span><span class="fw-bold">{{ $t['mine'] }}%</span></div>
              <div class="progress" role="progressbar" aria-label="{{ $t['name'] }} score" aria-valuenow="{{ $t['mine'] }}" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar" style="width:{{ $t['mine'] }}%;background:{{ $bar($t['mine']) }}"></div>
              </div>
              <div class="small muted mt-1">{{ $t['detail'] }} · Class average {{ $t['class'] }}%</div>
            </div>
          @empty
            <p class="muted mb-0">No topic scores yet.</p>
          @endforelse
        </div>
      </section>

      <section class="card" aria-labelledby="scoresTitle">
        <div class="card-body p-4">
          <h2 class="fw-bolder fs-5 mb-4" id="scoresTitle">Recent scores</h2>
          @forelse ($recent as $r)
            @php $st = \App\Services\InsightService::status((float) $r['percent']); @endphp
            <div class="score-row"><div class="flex-grow-1 fw-semibold">{{ $r['post']->heading() }}</div><span class="fw-bolder">{{ $fmt($r['percent']) }}%</span><span class="badge rounded-pill {{ $st['badge'] }}">{{ $st['label'] }}</span></div>
          @empty
            <p class="muted mb-0">Scores will show here once your instructor enters them.</p>
          @endforelse
          <a class="d-inline-block mt-3 fw-bold small" style="color:var(--pup-maroon)" href="{{ route('classes.grades', $course) }}">View all in Grades</a>
        </div>
      </section>
    </div>

    <aside class="col-12 col-lg-5" aria-labelledby="tipsTitle">
      <div class="card">
        <div class="card-body p-4 d-flex flex-column gap-3">
          <div>
            <h2 class="fw-bolder fs-5 mb-1" id="tipsTitle">Study tips</h2>
            <p class="small muted mb-0">Optional ideas to help you keep up with your topics and coursework.</p>
          </div>
          <div id="aiIntro" class="ai-optin">
            <p class="mb-3">Want ideas on what to study next? Tips are built from your results. It's up to you whether to use them.</p>
            <button type="button" class="btn btn-solid" id="getBtn">Get study tips</button>
            <p class="small muted mt-3 mb-0">Only your scores are used to make the tips.</p>
          </div>
          <div id="aiLoading" class="d-none d-flex align-items-center gap-3 py-2" role="status">
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            <span class="fw-semibold">Generating tips…</span>
          </div>
          <div id="aiError" class="d-none ai-error" role="alert">
            Couldn't get tips right now.
            <button type="button" class="btn btn-outline-pup btn-plain ms-2" id="retryBtn" style="min-height:36px; padding:4px 14px;">Try again</button>
          </div>
          <div id="aiResults" class="d-none flex-column gap-3" aria-live="polite"></div>
          <div id="aiFooter" class="d-none">
            <p class="small muted">Ideas based on your results. You decide what to do.</p>
            <div class="d-flex flex-wrap justify-content-end gap-2">
              <button type="button" class="btn btn-outline-pup btn-plain" id="hideBtn">Hide tips</button>
              <button type="button" class="btn btn-solid" id="regenBtn">Regenerate</button>
            </div>
          </div>
        </div>
      </div>
    </aside>
  </div>
</main>
@include('partials.join-modal')
@endsection

@push('scripts')
@include('partials.ai-tips-script')
@endpush
