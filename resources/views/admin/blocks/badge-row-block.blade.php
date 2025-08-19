{{-- Row of badges/pills (e.g., Acts / tags) --}}
@php
  $items = $data['items'] ?? []; // each: ['label' => 'Public Finance Management Act 2022']
  $color = $data['color'] ?? 'blue';
@endphp

@if(!empty($items))
  <div class="mt-3 flex flex-wrap gap-2">
    @foreach($items as $item)
      @php $label = is_array($item) ? ($item['label'] ?? '') : $item; @endphp
      @continue(!$label)
      <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-{{ $color }}-100 text-{{ $color }}-800">
        {{ $label }}
      </span>
    @endforeach
  </div>
@endif
