<div class="bg-white border-bottom px-3 px-lg-4">
  <ul class="nav nav-underline overflow-auto flex-nowrap">
    <li class="nav-item"><a class="nav-link text-nowrap {{ $active === 'stream' ? 'active' : '' }}" @if($active === 'stream') aria-current="page" @endif href="{{ route('classes.stream', $course) }}">Stream</a></li>
    <li class="nav-item"><a class="nav-link text-nowrap {{ $active === 'classwork' ? 'active' : '' }}" @if($active === 'classwork') aria-current="page" @endif href="{{ route('classes.classwork', $course) }}">Classwork</a></li>
    <li class="nav-item"><a class="nav-link text-nowrap {{ $active === 'people' ? 'active' : '' }}" @if($active === 'people') aria-current="page" @endif href="{{ route('classes.people', $course) }}">People</a></li>
    <li class="nav-item"><a class="nav-link text-nowrap {{ $active === 'grades' ? 'active' : '' }}" @if($active === 'grades') aria-current="page" @endif href="{{ route('classes.grades', $course) }}">Grades</a></li>
    @if ($isInstructor)
      <li class="nav-item"><a class="nav-link text-nowrap {{ $active === 'insights' ? 'active' : '' }}" @if($active === 'insights') aria-current="page" @endif href="{{ route('classes.insights', $course) }}">AI Insights</a></li>
    @else
      <li class="nav-item"><a class="nav-link text-nowrap {{ $active === 'studytips' ? 'active' : '' }}" @if($active === 'studytips') aria-current="page" @endif href="{{ route('classes.studytips', $course) }}">Study tips</a></li>
    @endif
  </ul>
</div>
