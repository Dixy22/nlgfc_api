{{-- Section heading + optional intro + bullet list --}}
@php
  $heading = $data['heading'] ?? null;
  $intro   = $data['intro']   ?? null;
  $items   = $data['items']   ?? []; // each: ['text' => '...']
  $color   = $data['color']   ?? 'blue';
@endphp

@if($heading)
  <div class="flex items-center mb-6">
    <div class="bg-{{ $color }}-100 p-3 rounded-lg mr-5">
      <svg class="w-6 h-6 text-{{ $color }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
      </svg>
    </div>
    <h3 class="text-2xl font-semibold text-gray-800">{{ $heading }}</h3>
  </div>
@endif

@if($intro)
  <p class="text-gray-700 mb-6 pl-16">{{ $intro }}</p>
@endif

@if(!empty($items))
  <div class="bg-{{ $color }}-50/50 p-6 rounded-xl border border-{{ $color }}-100">
    <ul class="space-y-4">
      @foreach($items as $item)
        @php $text = is_array($item) ? ($item['text'] ?? '') : $item; @endphp
        @continue(!$text)
        <li class="flex items-start text-gray-700">
          <span class="flex-shrink-0 mt-1 mr-3 text-{{ $color }}-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
          </span>
          <span>{{ $text }}</span>
        </li>
      @endforeach
    </ul>
  </div>
@endif
