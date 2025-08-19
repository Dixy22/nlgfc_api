{{-- Grid of cards: icon + title + body (used for “Functions”, “Divisions”, etc.) --}}
@php
  $cards      = $data['cards']      ?? []; // each: ['icon' => svg, 'title' => '', 'body' => '']
  $columnsMd  = $data['columns_md'] ?? 2;
  $borderCol  = $data['border_color'] ?? 'gray';
  $hoverCol   = $data['hover_color']  ?? 'blue';
@endphp

@if(!empty($cards))
  <div class="grid md:grid-cols-{{ $columnsMd }} gap-6">
    @foreach($cards as $card)
      @php
        $icon  = $card['icon']  ?? null;
        $title = $card['title'] ?? '';
        $body  = $card['body']  ?? '';
        $headerBg = $card['header_bg'] ?? null; // e.g. 'bg-gray-700' for dark header variant
        $variant = $card['variant'] ?? 'plain';  // 'plain' | 'header'
      @endphp

      @if($variant === 'header')
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-{{ $borderCol }}-200 hover:shadow-md transition-shadow">
          <div class="{{ $headerBg ?? 'bg-gray-700' }} px-6 py-4">
            <h4 class="font-semibold text-white">{{ $title }}</h4>
          </div>
          <div class="p-6">
            @if($body)<p class="text-gray-700">{{ $body }}</p>@endif
          </div>
        </div>
      @else
        <div class="bg-white p-6 rounded-xl shadow-sm border border-{{ $borderCol }}-200 hover:border-{{ $hoverCol }}-200 transition-colors">
          <div class="flex items-start">
            @if($icon)
              <div class="bg-{{ $hoverCol }}-100 p-2 rounded-full mr-4 flex-shrink-0">
                <div class="w-5 h-5 text-{{ $hoverCol }}-600">{!! $icon !!}</div>
              </div>
            @endif
            <div>
              @if($title)<h4 class="font-medium text-gray-900 mb-2">{{ $title }}</h4>@endif
              @if($body)<p class="text-gray-700">{{ $body }}</p>@endif
            </div>
          </div>
        </div>
      @endif
    @endforeach
  </div>
@endif
