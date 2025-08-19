{{-- “Core Values” two-column grid: icon + small title + small blurb --}}
@php
  $items     = $data['items'] ?? []; // each: ['icon' => svg, 'title' => '', 'text' => '']
  $columnsMd = $data['columns_md'] ?? 2;
  $color     = $data['color'] ?? 'blue';
@endphp

@if(!empty($items))
  <div class="grid md:grid-cols-{{ $columnsMd }} gap-6">
    @foreach($items as $item)
      @php
        $icon  = $item['icon']  ?? null;
        $title = $item['title'] ?? '';
        $text  = $item['text']  ?? '';
      @endphp
      <div class="bg-gray-50 p-5 rounded-lg border border-gray-200 hover:border-{{ $color }}-200 transition-colors">
        <div class="flex items-start">
          @if($icon)
            <div class="bg-{{ $color }}-100 p-2 rounded-full mr-4 flex-shrink-0">
              <div class="w-5 h-5 text-{{ $color }}-600">{!! $icon !!}</div>
            </div>
          @endif
          <div>
            @if($title)<h3 class="font-semibold text-gray-900 mb-1">{{ $title }}</h3>@endif
            @if($text)<p class="text-gray-700 text-sm">{{ $text }}</p>@endif
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endif
