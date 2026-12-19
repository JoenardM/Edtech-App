@extends('layouts.app')
@section('title', 'Classes')
@section('crumb', 'Classes')

@section('nav_action')
  <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#joinModal">+ Join class</button>
@endsection

@section('content')
<main class="container-xxl px-3 px-lg-5 py-4 py-lg-5">
  @if ($courses->isNotEmpty())
  <section class="card card-accent mb-4 mb-lg-5">
    <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center gap-3">
      <div class="flex-grow-1">
        <h2 class="h5 fw-bolder mb-1">Study tips</h2>
        <p class="mb-0 text-body-secondary">
          @if ($lowest)
            {{ $lowest['name'] }} is your weakest topic ({{ $lowest['mine'] }}%) in {{ $lowest['course'] }}. A short practice set could help. Suggestions only; you decide what to apply.
          @else
            Your study tips appear here once some of your work has been scored. Suggestions only; you decide what to apply.
          @endif
        </p>
      </div>
      <a class="btn btn-outline-pup rounded-pill px-4" href="{{ route('classes.grades', $courses->first()) }}">View my grades</a>
    </div>
  </section>
  @endif

  <h1 class="h3 fw-bolder mb-3">Your classes</h1>

  @if ($courses->isEmpty())
    <div class="card card-body p-4 text-body-secondary">
      You haven't joined a class yet. Ask your instructor for the 7-digit class code, then use <strong>+ Join class</strong>.
    </div>
  @else
    <div class="row g-4">
      @foreach ($courses as $c)
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
          <a class="card-link-wrap" href="{{ route('classes.stream', $c) }}">
            <div class="card h-100 overflow-hidden">
              <div class="course-head course-{{ $c->color }} p-4">
                <div class="fw-bolder fs-5">{{ $c->name }}</div>
                <div class="small opacity-75 mt-1">@if ($c->section) Section {{ $c->section }} @endif</div>
                @if (filled($c->room))
                  <div class="small opacity-75">Room {{ $c->room }}</div>
                @endif
              </div>
              <div class="card-body px-4 py-3">
                <div class="small text-body-secondary">{{ $c->instructor->name }}</div>
                @if ($c->nextDue)
                  <span class="badge rounded-pill badge-watch mt-3">{{ $c->nextDue->heading() }} due {{ $c->nextDue->due_date->format('M j') }}</span>
                @else
                  <span class="badge rounded-pill badge-ok mt-3">Nothing due</span>
                @endif
              </div>
            </div>
          </a>
        </div>
      @endforeach
    </div>
  @endif
</main>
@include('partials.join-modal')
@endsection
