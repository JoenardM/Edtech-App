@extends('layouts.app')
@section('title', 'Classwork')
@section('crumb', $course->name)

@if (!$isInstructor)
  @section('nav_action')
    <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#joinModal">+ Join class</button>
  @endsection
@endif

@section('tabs')
  @include('partials.tabs', ['active' => 'classwork'])
@endsection

@section('content')
@php $total = $course->students()->count(); @endphp
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9">
      <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <h1 class="fw-bolder fs-4 mb-0">Classwork</h1>
        <div class="d-flex align-items-center gap-2">
          @if ($isInstructor)
            <button class="btn btn-primary rounded-pill px-4 text-nowrap" type="button" data-bs-toggle="modal" data-bs-target="#workModal">+ Create</button>
          @endif
          <div class="dropdown" style="width:150px;">
            <button id="filterBtn" class="btn btn-outline-pup rounded-pill px-4 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span id="filterLabel">All classwork</span>
            </button>
            <ul id="filterMenu" class="dropdown-menu dropdown-menu-end border-0 shadow">
              <li><button type="button" class="dropdown-item active" data-filter="all">All classwork</button></li>
              <li><button type="button" class="dropdown-item" data-filter="upcoming">Upcoming</button></li>
              <li><button type="button" class="dropdown-item" data-filter="assignment">Assignments</button></li>
              <li><button type="button" class="dropdown-item" data-filter="quiz">Quizzes</button></li>
              <li><button type="button" class="dropdown-item" data-filter="material">Materials</button></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="d-flex flex-column gap-3">
        @foreach ([
          ['id' => 'upcoming', 'title' => 'Upcoming', 'type' => 'upcoming quiz assignment', 'items' => $upcoming, 'risk' => true, 'empty' => $isInstructor ? 'Nothing scheduled.' : 'Nothing due soon.'],
          ['id' => 'assignments', 'title' => 'Assignments', 'type' => 'assignment', 'items' => $assignments, 'risk' => false, 'empty' => 'No assignments yet.'],
          ['id' => 'quizzes', 'title' => 'Quizzes', 'type' => 'quiz', 'items' => $quizzes, 'risk' => false, 'empty' => 'No quizzes yet.'],
          ['id' => 'materials', 'title' => 'Materials', 'type' => 'material', 'items' => $materials, 'risk' => false, 'empty' => 'No materials yet.'],
        ] as $sec)
          <section class="card" data-type="{{ $sec['type'] }}" @if($sec['id'] === 'upcoming') id="upcomingSection" @endif>
            <button class="btn w-100 text-start px-4 py-3 d-flex align-items-center justify-content-between"
                    type="button" data-bs-toggle="collapse" data-bs-target="#sec-{{ $sec['id'] }}" aria-expanded="true">
              <span class="fw-bolder fs-5">{{ $sec['title'] }}</span>
              <span class="badge rounded-pill {{ $sec['risk'] && $sec['items']->count() ? 'badge-risk' : 'badge-neutral' }}">{{ $sec['items']->count() }}</span>
            </button>
            <div id="sec-{{ $sec['id'] }}" class="collapse show">
              @forelse ($sec['items'] as $post)
                @include('partials.work-row', ['post' => $post, 'total' => $total])
              @empty
                <div class="card-body border-top px-4 py-3 text-body-secondary">{{ $sec['empty'] }}</div>
              @endforelse
            </div>
          </section>
        @endforeach
      </div>
    </div>
  </div>
</main>

@if ($isInstructor)
<div class="modal fade" id="workModal" tabindex="-1" aria-label="Create classwork" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 720px;">
    <div class="modal-content bg-transparent border-0 shadow-none">
      <iframe id="workFrame" title="Create classwork" class="w-100 border-0" style="height: 700px; background: transparent;" allowtransparency="true"></iframe>
    </div>
  </div>
</div>
@else
  @include('partials.join-modal')
@endif
@endsection

@push('scripts')
<script>
  // Filter sections by type
  (function () {
    var items = document.querySelectorAll('#filterMenu .dropdown-item');
    var label = document.getElementById('filterLabel');
    items.forEach(function (item) {
      item.addEventListener('click', function () {
        var v = item.dataset.filter;
        items.forEach(function (i) { i.classList.toggle('active', i === item); });
        label.textContent = item.textContent;
        document.querySelectorAll('section[data-type]').forEach(function (sec) {
          sec.classList.toggle('d-none', v !== 'all' && sec.dataset.type.split(' ').indexOf(v) === -1);
        });
      });
    });
  })();
</script>
@if ($isInstructor)
<script>
  var CLASS_TOPICS = @json($topics);
  var CLASS_POSTS = @json($reusable);
  initDialog({ modal: 'workModal', frame: 'workFrame', prefix: 'work', src: function () {
    return "{{ route('classes.work.dialog', $course) }}?topics=" + encodeURIComponent(JSON.stringify(CLASS_TOPICS))
         + "&posts=" + encodeURIComponent(JSON.stringify(CLASS_POSTS));
  } });
</script>
@endif
@endpush
