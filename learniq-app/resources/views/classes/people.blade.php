@extends('layouts.app')
@section('title', 'People')
@section('crumb', $course->name)

@if (!$isInstructor)
  @section('nav_action')
    <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#joinModal">+ Join class</button>
  @endsection
@endif

@section('tabs')
  @include('partials.tabs', ['active' => 'people'])
@endsection

@section('content')
<main class="container-fluid px-3 px-lg-5 py-4 py-lg-5">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9">
      <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <h1 class="fw-bolder fs-4 mb-0">People</h1>
        <div>
          <label for="search" class="visually-hidden">Search people</label>
          <input id="search" type="text" class="form-control form-control-pill" placeholder="Search people">
        </div>
      </div>
      <div class="d-flex flex-column gap-3">
        <section class="card">
          <div class="px-4 py-3 d-flex align-items-center justify-content-between">
            <h2 class="fw-bolder fs-5 mb-0">Teachers</h2>
            <span class="badge rounded-pill badge-risk">1</span>
          </div>
          <ul class="list-unstyled mb-0">
            <li class="card-body border-top px-4 py-3 d-flex gap-3" data-person>
              <span class="avatar" style="background:{{ $teacher->avatarColor() }}">{{ $teacher->initials() }}</span>
              <div>
                <div class="fw-bold">{{ $teacher->name }}</div>
                <div class="small text-body-secondary mb-2">Instructor</div>
                <span class="badge rounded-pill badge-neutral">Teacher</span>
              </div>
            </li>
          </ul>
        </section>
        <section class="card">
          <div class="px-4 py-3 d-flex align-items-center justify-content-between">
            <h2 class="fw-bolder fs-5 mb-0">{{ $isInstructor ? 'Students' : 'Classmates' }}</h2>
            <span class="badge rounded-pill badge-neutral">{{ $students->count() }}</span>
          </div>
          <ul class="list-unstyled mb-0">
            @forelse ($students as $s)
              <li class="card-body border-top px-4 py-3 d-flex align-items-center gap-3" data-person>
                <span class="avatar" style="background:{{ $s->avatarColor() }}">{{ $s->initials() }}</span>
                <div>
                  <div class="fw-bold">{{ $s->name }}</div>
                  @if ($isInstructor)<div class="small text-body-secondary">{{ $s->email }}</div>@endif
                </div>
              </li>
            @empty
              <li class="card-body border-top px-4 py-3 text-body-secondary">No students have joined yet.@if ($isInstructor) Share the class code <strong>{{ $course->code }}</strong>.@endif</li>
            @endforelse
          </ul>
        </section>
        <div id="none" class="card card-body px-4 py-3 text-body-secondary d-none">No one found.</div>
      </div>
    </div>
  </div>
</main>
@if (!$isInstructor) @include('partials.join-modal') @endif
@endsection

@push('scripts')
<script>
  (function () {
    var input = document.getElementById('search');
    var none = document.getElementById('none');
    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase(), shown = 0;
      document.querySelectorAll('[data-person]').forEach(function (li) {
        var hit = li.textContent.toLowerCase().indexOf(q) !== -1;
        li.classList.toggle('d-none', !hit);
        if (hit) shown++;
      });
      none.classList.toggle('d-none', shown > 0);
    });
  })();
</script>
@endpush
