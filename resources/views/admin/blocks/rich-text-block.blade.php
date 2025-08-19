{{-- Rich text (trusted HTML) + optional narrow prose container --}}
@php
  $content   = $data['content']   ?? '';
  $useProse  = $data['use_prose'] ?? true;
@endphp

<div class="{{ $useProse ? 'prose max-w-none' : '' }}">
  {!! $content !!}
</div>
