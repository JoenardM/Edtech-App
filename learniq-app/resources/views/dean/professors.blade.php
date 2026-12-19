@extends('layouts.app')
@section('title', 'Professors')
@section('crumb', 'Dean · Professors')

@section('content')
<main class="container-xxl px-3 px-lg-5 py-4 py-lg-5">

  @if (session('credentials'))
    <div class="alert alert-warning" role="alert">
      <div class="fw-bold mb-1">Temporary login — shown once</div>
      <div>Email: <strong>{{ session('credentials')['email'] }}</strong></div>
      <div>Password: <strong class="user-select-all">{{ session('credentials')['password'] }}</strong></div>
      <div class="small mt-1">Give this to the professor. They will be asked to set their own password on first sign-in.</div>
    </div>
  @endif

  @if ($errors->has('delete'))
    <div class="alert alert-danger" role="alert">{{ $errors->first('delete') }}</div>
  @endif

  <div class="row g-4">
    <div class="col-12 col-lg-4">
      <section class="card">
        <div class="card-body p-4">
          <h1 class="h5 fw-bolder mb-3">Add a professor</h1>
          <form method="post" action="{{ route('dean.professors.store') }}" novalidate>
            @csrf
            <div class="mb-3">
              <label class="form-label" for="p-name">Full name</label>
              <input class="form-control form-control-pill @error('name') is-invalid @enderror" id="p-name" name="name" value="{{ old('name') }}" required>
              @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="p-email">Email</label>
              <input class="form-control form-control-pill @error('email') is-invalid @enderror" id="p-email" name="email" type="email" value="{{ old('email') }}" required>
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
              <label class="form-label" for="p-password">Temporary password <span class="text-body-secondary fw-normal">(optional)</span></label>
              <input class="form-control form-control-pill @error('password') is-invalid @enderror" id="p-password" name="password" type="text" autocomplete="off">
              <div class="form-text">Leave blank to generate one. At least 8 characters if you type one.</div>
              @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary rounded-pill w-100" type="submit">Create professor account</button>
          </form>
        </div>
      </section>
    </div>

    <div class="col-12 col-lg-8">
      <section class="card">
        <div class="card-body p-4">
          <h2 class="h5 fw-bolder mb-3">Professors ({{ $professors->count() }})</h2>
          @if ($professors->isEmpty())
            <p class="text-body-secondary mb-0">No professor accounts yet. Add one on the left.</p>
          @else
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr><th>Name</th><th>Email</th><th class="text-center">Classes</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                  @foreach ($professors as $p)
                    <tr>
                      <td class="fw-semibold">{{ $p->name }}</td>
                      <td>{{ $p->email }}</td>
                      <td class="text-center">{{ $p->taught_courses_count }}</td>
                      <td>
                        @if ($p->must_change_password)
                          <span class="badge text-bg-warning">Awaiting first sign-in</span>
                        @else
                          <span class="badge text-bg-success">Active</span>
                        @endif
                      </td>
                      <td class="text-end text-nowrap">
                        <form class="d-inline" method="post" action="{{ route('dean.professors.reset', $p) }}"
                              onsubmit="return confirm('Reset the password for {{ e($p->name) }}?')">
                          @csrf
                          <button class="btn btn-sm btn-outline-pup rounded-pill" type="submit">Reset password</button>
                        </form>
                        <form class="d-inline" method="post" action="{{ route('dean.professors.destroy', $p) }}"
                              onsubmit="return confirm('Remove {{ e($p->name) }}? This cannot be undone.')">
                          @csrf
                          @method('DELETE')
                          <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit" @disabled($p->taught_courses_count > 0) title="{{ $p->taught_courses_count > 0 ? 'Has classes' : 'Remove account' }}">Remove</button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </section>
    </div>
  </div>
</main>
@endsection
