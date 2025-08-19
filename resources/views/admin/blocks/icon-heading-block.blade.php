{{-- Icon + Heading + Subheading --}}
@php
  $icon      = $data['icon']      ?? null;   // optional raw SVG or icon name
  $title     = $data['title']     ?? '';
  $subtitle  = $data['subtitle']  ?? null;
  $color     = $data['color']     ?? 'blue'; // for accent bg
@endphp

<div class="flex items-center mb-6">
  @if($icon)
    <div class="p-3 rounded-lg mr-6 bg-{{ $color }}-100">
      {{-- If you store SVG source, render it raw; if it’s a class/name, replace this with your icon component --}}
      <div class="w-6 h-6 text-{{ $color }}-600">{!! $icon !!}</div>
    </div>
  @endif

  <div>
    @if($title)
      <h2 class="text-2xl font-bold text-gray-900">{{ $title }}</h2>
    @endif
    @if($subtitle)
      <p class="text-gray-600">{{ $subtitle }}</p>
    @endif
  </div>
</div>
