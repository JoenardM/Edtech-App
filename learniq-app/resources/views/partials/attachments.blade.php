@foreach ($post->attachments as $a)
  <div class="attach mb-2">
    @if ($a->href())
      <a href="{{ $a->href() }}" @if($a->kind === 'link') target="_blank" rel="noopener noreferrer" @endif>{{ $a->name ?: $a->url }}</a>
    @else
      {{ $a->name }}
    @endif
  </div>
@endforeach
