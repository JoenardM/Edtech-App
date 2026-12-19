@extends('layouts.app')
@section('title', 'Change password')
@section('crumb', 'Change password')

@section('content')
<main class="container-xxl px-3 px-lg-5 py-4 py-lg-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
      <section class="card">
        <div class="card-body p-4">
          <h1 class="h4 fw-bolder mb-2">Change password</h1>
          @if (auth()->user()->must_change_password)
            <p class="text-body-secondary">You're signed in with a temporary password. Please choose your own before continuing.</p>
          @endif
          <form method="post" action="{{ route('password.update') }}" novalidate>
            @csrf
            <div class="mb-3">
              <label class="form-label" for="cp-current">Current password</label>
              <input class="form-control form-control-pill @error('current_password') is-invalid @enderror" id="cp-current" name="current_password" type="password" autocomplete="current-password" required>
              @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="cp-new">New password</label>
              <input class="form-control form-control-pill @error('password') is-invalid @enderror" id="cp-new" name="password" type="password" autocomplete="new-password" required>
              <div class="form-text">Use at least 8 characters.</div>
              @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
              <label class="form-label" for="cp-confirm">Confirm new password</label>
              <input class="form-control form-control-pill" id="cp-confirm" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>
            <button class="btn btn-primary rounded-pill w-100" type="submit">Update password</button>
          </form>
        </div>
      </section>
    </div>
  </div>
</main>
@endsection
