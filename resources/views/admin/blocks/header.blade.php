@php
  // Depending on how the package passes data, check $data or $block['data']
  $text = $data['text'] ?? ($block['data']['text'] ?? '');
@endphp

<div class="prose max-w-none">
  {!! $text !!}
</div>
