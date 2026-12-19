<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title') – PUP LearnIQ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
  @stack('styles')
</head>
<body>
<nav class="navbar bg-white border-bottom px-3 px-lg-4">
  <div class="container-fluid gap-3">
    <a class="navbar-brand me-0" href="{{ route('classes.index') }}">PUP LearnIQ</a>
    <span class="fw-semibold d-none d-sm-inline">@yield('crumb')</span>
    <div class="ms-auto d-flex align-items-center gap-3">
      @yield('nav_action')
      <div class="dropdown">
        <button class="avatar border-0 p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">{{ auth()->user()->initials() }}</button>
        <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
          <li class="px-3 py-1 small text-body-secondary">{{ auth()->user()->name }}</li>
          @if (auth()->user()->isDean())
            <li><a class="dropdown-item" href="{{ route('dean.professors') }}">Manage professors</a></li>
          @else
            <li><a class="dropdown-item" href="{{ route('classes.index') }}">Your classes</a></li>
          @endif
          <li><a class="dropdown-item" href="{{ route('password.change') }}">Change password</a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form method="post" action="{{ route('logout') }}">
              @csrf
              <button class="dropdown-item" type="submit">Sign out</button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>
@yield('tabs')
@if (session('status'))
  <div class="container-xxl px-3 px-lg-5 pt-3">
    <div class="alert alert-success mb-0" role="status">{{ session('status') }}</div>
  </div>
@endif
@yield('content')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/dialogs.js') }}"></script>
@stack('scripts')
</body>
</html>
